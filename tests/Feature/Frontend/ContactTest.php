<?php

use App\Mail\InquiryReceived;
use App\Models\BusinessArea;
use App\Models\Inquiry;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Mail\PendingMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;

function contactSubmission(array $overrides = []): array
{
    return $overrides + [
        'name' => 'Synthetic visitor',
        'email' => 'visitor@example.test',
        'subject' => 'Synthetic inquiry',
        'message' => 'Private test content <script>alert(1)</script>',
    ];
}

function contactAdministrator(array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    $user->forceFill(['is_admin' => true])->save();

    return $user;
}

test('localized contact pages keep the form while the homepage links to contact', function ($locale, $dir) {
    Setting::current()->update([
        'contact_heading_'.$locale => 'Heading '.$locale,
        'contact_intro_'.$locale => 'Introduction '.$locale,
        'business_hours_'.$locale => 'Hours '.$locale,
        'address_'.$locale => 'Shared address',
        'phone_primary' => '+12025550101',
        'whatsapp' => '+12025550102',
        'email' => 'company@example.test',
        'map_url' => 'https://www.openstreetmap.org/node/123',
        'contact_map_verified' => true,
    ]);

    $this->get('/'.$locale)->assertOk()->assertSee('/'.$locale.'/contact')
        ->assertSee('action="'.route('frontend.contact.email', ['locale' => $locale]).'"', false)
        ->assertDontSee('class="contact-form"', false)->assertDontSee('Introduction '.$locale);

    $this->get('/'.$locale.'/contact')->assertOk()->assertSee('dir="'.$dir.'"', false)
        ->assertSee('Heading '.$locale)->assertSee('Introduction '.$locale)->assertDontSee('Hours '.$locale)
        ->assertSee('Shared address')->assertSee('tel:+12025550101')->assertSee('mailto:company@example.test')
        ->assertSee('https://wa.me/12025550102')->assertSee('https://www.openstreetmap.org/node/123')
        ->assertSee('name="_token"', false)->assertSee('/ps/contact')->assertSee('/en/contact')->assertSee('/fa/contact')
        ->assertDontSee('id="footer-contact"', false);
})->with([['fa', 'rtl'], ['ps', 'rtl'], ['en', 'ltr']]);

test('homepage updates use recent published homepage records and link to their details', function () {
    BusinessArea::query()->create([
        'title_en' => 'Existing business area', 'slug_en' => 'existing-business-area',
        'show_on_homepage' => true, 'is_published' => true,
    ])->forceFill(['updated_at' => now()->subDay()])->save();
    Service::query()->create([
        'title_en' => 'Newest company service', 'slug_en' => 'newest-company-service',
        'show_on_homepage' => true, 'is_published' => true,
    ]);
    Service::query()->create([
        'title_en' => 'Draft company service', 'slug_en' => 'draft-company-service', 'show_on_homepage' => true,
    ]);
    BusinessArea::query()->create([
        'title_en' => 'Off-home business area', 'slug_en' => 'off-home-business-area', 'is_published' => true,
    ]);

    $this->get('/en')->assertOk()->assertSee('News and updates')->assertSee('class="home-updates__card"', false)
        ->assertViewHas('updates', fn (array $updates) => array_column($updates, 'href') === [
            route('frontend.services.show', ['locale' => 'en', 'slug' => 'newest-company-service']),
            route('frontend.business-areas.show', ['locale' => 'en', 'slug' => 'existing-business-area']),
        ]);
});

test('only administrator-confirmed map links from supported providers are displayed', function () {
    $settings = Setting::current();
    $settings->update(['map_url' => 'https://www.google.com/maps/place/Test']);
    $this->get('/en/contact')->assertDontSee($settings->map_url);
    $this->actingAs(contactAdministrator())->put('/admin/settings', [
        'brand_preset' => 'navy-gold',
        'map_url' => 'https://www.google.com.evil.test/maps/place/Test',
        'contact_map_verified' => '1',
    ])->assertSessionHasErrors('map_url');

    $this->put('/admin/settings', [
        'brand_preset' => 'navy-gold',
        'map_url' => $settings->map_url,
        'contact_map_verified' => '1',
    ])->assertSessionHasNoErrors();
    $this->get('/en/contact')->assertSee($settings->map_url);
    $this->put('/admin/settings', [
        'brand_preset' => 'navy-gold',
        'map_url' => 'https://www.google.com/maps/place/Different',
        'contact_map_verified' => '1',
    ])->assertSessionHasNoErrors();
    expect($settings->refresh()->contact_map_verified)->toBeFalse();
});

test('a guest can submit an inquiry privately without email delivery enabled', function () {
    Mail::fake();

    $this->post('/ps/contact', contactSubmission(['return_to' => 'home', 'read_at' => now(), 'locale' => 'en']))
        ->assertRedirect(route('frontend.contact', ['locale' => 'ps']).'#contact')->assertSessionHas('inquiry_received');

    $inquiry = Inquiry::sole();
    expect($inquiry->locale)->toBe('ps')->and($inquiry->read_at)->toBeNull();
    Mail::assertNothingSent();
    $this->get('/ps')->assertDontSee($inquiry->message);
    $this->get('/ps/contact')->assertDontSee($inquiry->email);
    $this->get('/ps/inquiries/'.$inquiry->id)->assertNotFound();
});

test('invalid inputs honeypot and any attached files are rejected without flashing private data', function () {
    Mail::fake();
    $this->post('/en/contact', contactSubmission([
        'return_to' => 'home',
        'email' => "user@example.test\r\nBcc: other@example.test",
        'phone' => 'invalid',
        'subject' => str_repeat('a', 161),
        'message' => str_repeat('a', 5001),
        'website' => 'bot',
        'file' => UploadedFile::fake()->create('unexpected.txt'),
    ]))->assertRedirect(route('frontend.contact', ['locale' => 'en']).'#contact')
        ->assertSessionHasErrors(['email', 'phone', 'subject', 'message', 'website', 'attachments'])
        ->assertSessionMissing('_old_input');

    $this->assertDatabaseCount('inquiries', 0);
    Mail::assertNothingSent();
});

test('the footer accepts an email alone and saves an unread follow-up in the private inbox', function () {
    Mail::fake();

    $this->post('/fa/contact/email', ['email' => 'follow-up@example.test'])
        ->assertRedirect(route('frontend.home', ['locale' => 'fa']).'#footer-contact')
        ->assertSessionHas('footer_contact_received');

    $inquiry = Inquiry::sole();
    expect($inquiry->email)->toBe('follow-up@example.test')
        ->and($inquiry->locale)->toBe('fa')
        ->and($inquiry->name)->toBe('')
        ->and($inquiry->subject)->toBe(__('footer.follow_up_subject', [], 'fa'))
        ->and($inquiry->read_at)->toBeNull();
    Mail::assertNothingSent();

    $this->get('/fa')->assertSee(__('footer.cta_received', [], 'fa'))->assertDontSee($inquiry->email);
    $this->get(route('backend.inquiries.show', $inquiry))->assertRedirect(route('login'));
    Inquiry::create(contactSubmission() + ['locale' => 'en']);
    $this->actingAs(contactAdministrator());
    $this->get(route('backend.email-form.edit'))->assertOk()->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee($inquiry->email)->assertSee(route('backend.inquiries.show', $inquiry))
        ->assertDontSee('visitor@example.test');
    $this->get(route('backend.inquiries.show', $inquiry))->assertOk()->assertSee($inquiry->email);
});

test('the footer request rejects invalid email and spam in its own error bag', function () {
    $this->post('/ps/contact/email', [
        'email' => 'invalid-email',
        'website' => 'bot',
        'file' => UploadedFile::fake()->create('unexpected.txt'),
    ])->assertRedirect(route('frontend.home', ['locale' => 'ps']).'#footer-contact')
        ->assertSessionHasErrors(['email', 'website', 'attachments'], errorBag: 'footerContact')
        ->assertSessionMissing('_old_input');

    $this->assertDatabaseCount('inquiries', 0);
});

test('inquiry submissions are rate limited across locale URLs', function () {
    Mail::fake();
    foreach (['en', 'ps', 'fa', 'en'] as $locale) {
        $this->post('/'.$locale.'/contact', contactSubmission())->assertRedirect();
    }
    $this->post('/fa/contact/email', ['email' => 'follow-up@example.test'])->assertRedirect();
    $this->post('/ps/contact', contactSubmission())->assertTooManyRequests();
    $this->post('/ps/contact/email', ['email' => 'follow-up@example.test'])->assertTooManyRequests();
    $this->assertDatabaseCount('inquiries', 5);
});

test('configured notification uses the company address and a generic email', function () {
    Mail::fake();
    Setting::current()->update(['email' => 'company@example.test', 'inquiry_notifications' => true]);

    $this->post('/en/contact', contactSubmission())->assertSessionHas('inquiry_received');

    Mail::assertSent(InquiryReceived::class, function (InquiryReceived $mail) {
        return $mail->hasTo('company@example.test')
            && ! str_contains($mail->render(), 'Private test content');
    });
});

test('mail transport failure preserves an inquiry and only logs a generic event', function () {
    Setting::current()->update(['email' => 'company@example.test', 'inquiry_notifications' => true]);
    Mail::fake();
    $pending = Mockery::mock(PendingMail::class);
    $pending->shouldReceive('send')->once()->with(Mockery::type(InquiryReceived::class))
        ->andThrow(new TransportException('Synthetic transport failure'));
    Mail::shouldReceive('to')->once()->with('company@example.test')->andReturn($pending);
    Log::shouldReceive('warning')->once()->with('Contact inquiry notification delivery failed.');

    $this->post('/en/contact', contactSubmission())->assertSessionHas('inquiry_received');
    $this->assertDatabaseHas('inquiries', ['email' => 'visitor@example.test']);
});

test('inbox requires verified administrators and supports private search details status and deletion', function () {
    $inquiry = Inquiry::create(contactSubmission() + ['locale' => 'en']);
    foreach (range(1, 20) as $index) {
        Inquiry::create(contactSubmission(['subject' => 'Other '.$index]) + ['locale' => 'en']);
    }
    $path = '/admin/inquiries/'.$inquiry->id;

    $this->get($path)->assertRedirect(route('login'));
    $this->actingAs(User::factory()->create())->get('/admin/inquiries')->assertForbidden();
    $this->get($path)->assertForbidden();
    $this->patch($path, ['read' => 1])->assertForbidden();
    $this->delete($path)->assertForbidden();
    $this->post('/admin/inquiries/search')->assertForbidden();
    $this->actingAs(contactAdministrator(['email_verified_at' => null]))
        ->get($path)->assertRedirect(route('verification.notice'));

    $this->actingAs(contactAdministrator())->get('/admin/inquiries')->assertOk()->assertDontSee($inquiry->subject);
    $this->get('/admin/inquiries?page=2')->assertOk()->assertSee($inquiry->subject)->assertDontSee($inquiry->message);
    $this->post('/admin/inquiries/search', ['search' => 'Synthetic inquiry'])->assertRedirect('/admin/inquiries');
    $this->get('/admin/inquiries')->assertSee($inquiry->subject)->assertDontSee('Other 20');
    $this->get($path)->assertOk()->assertHeader('Cache-Control', 'no-store, private')
        ->assertSee($inquiry->message)->assertDontSee($inquiry->message, false);

    $this->patch($path, ['read' => 1])->assertRedirect($path);
    expect($inquiry->refresh()->read_at)->not->toBeNull();
    $this->patch($path, ['read' => 0])->assertRedirect($path);
    expect($inquiry->refresh()->read_at)->toBeNull();
    $this->delete($path)->assertRedirect('/admin/inquiries');
    $this->get($path)->assertNotFound();
});
