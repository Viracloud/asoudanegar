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
        $settings = Setting::current();

        try {
            Inquiry::query()->create($request->safe()->only([
                'name', 'company', 'email', 'phone', 'subject', 'message',
            ]) + ['locale' => $locale]);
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

        $route = $request->input('return_to') === 'home' ? 'frontend.home' : 'frontend.contact';

        return redirect(route($route, ['locale' => $locale]).'#contact')
            ->with('inquiry_received', true);
    }
}
