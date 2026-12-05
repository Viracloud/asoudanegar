<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SearchInquiriesRequest;
use App\Http\Requests\Backend\UpdateInquiryRequest;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class InquiryController extends Controller
{
    public function index(Request $request): Response
    {
        $search = $request->session()->get('inquiry_search', '');
        $pattern = '%'.addcslashes($search, '\\%_').'%';
        $inquiries = Inquiry::query()
            ->select(['id', 'name', 'subject', 'read_at', 'created_at'])
            ->when($search !== '', fn ($query) => $query->whereAny(['name', 'email', 'subject'], 'like', $pattern))
            ->orderByDesc('id')->paginate(20);

        return response()->view('backend.inquiries.index', compact('search', 'inquiries'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function search(SearchInquiriesRequest $request): RedirectResponse
    {
        $request->session()->put('inquiry_search', $request->boolean('clear') ? '' : ($request->validated('search') ?? ''));

        return to_route('backend.inquiries.index');
    }

    public function show(Inquiry $inquiry): Response
    {
        return response()->view('backend.inquiries.show', compact('inquiry'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function update(UpdateInquiryRequest $request, Inquiry $inquiry): RedirectResponse
    {
        $inquiry->read_at = $request->boolean('read') ? ($inquiry->read_at ?? now()) : null;
        $inquiry->save();

        return to_route('backend.inquiries.show', $inquiry);
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return to_route('backend.inquiries.index')->with('status', __('contact.deleted'));
    }
}
