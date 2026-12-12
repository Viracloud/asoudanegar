<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\StoreInquiryRequest;
use App\Mail\InquiryReceived;
use App\Models\Inquiry;
use App\Models\Setting;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function store(StoreInquiryRequest $request, string $locale): RedirectResponse
    {
        $this->saveInquiry($request->safe()->only([
            'name', 'company', 'email', 'phone', 'subject', 'message',
        ]), $locale);

        return redirect(route('frontend.contact', ['locale' => $locale]).'#contact')
            ->with('inquiry_received', true);
    }

    public function storeEmail(StoreInquiryRequest $request, string $locale): RedirectResponse
    {
        $this->saveInquiry([
            'email' => $request->validated('email'),
            'name' => Inquiry::EMAIL_ONLY_NAME,
            'subject' => __('footer.follow_up_subject'),
            'message' => __('footer.follow_up_message'),
        ], $locale);

        return redirect(route('frontend.home', ['locale' => $locale]).'#footer-contact')
            ->with('footer_contact_received', true);
    }

    private function saveInquiry(array $fields, string $locale): void
    {
        $settings = Setting::current();

        try {
            Inquiry::query()->create($fields + ['locale' => $locale]);
        } catch (QueryException) {
            Log::error('Contact inquiry storage failed.');
            abort(503, __('contact.unavailable'));
        }

        if ($settings->inquiry_notifications && filter_var($settings->email, FILTER_VALIDATE_EMAIL)) {
            try {
                Mail::to($settings->email)->send(new InquiryReceived);
            } catch (Throwable) {
                Log::warning('Contact inquiry notification delivery failed.');
            }
        }
    }
}
