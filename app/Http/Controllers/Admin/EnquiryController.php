<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EstimateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(): View
    {
        return view('screens.admin.enquiries.index', [
            'enquiries' => EstimateRequest::query()
                ->orderByDesc('created_at')
                ->get(),
        ]);
    }

    public function show(EstimateRequest $enquiry): View
    {
        return view('screens.admin.enquiries.show', [
            'enquiry' => $enquiry,
        ]);
    }

    public function destroy(EstimateRequest $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('success', 'Enquiry deleted.');
    }
}
