<?php

namespace App\Http\Controllers;

use App\Http\Requests\EnquiryRequest;
use App\Services\EnquiryService;

class EnquiryController extends Controller
{
    public function store(EnquiryRequest $request, EnquiryService $service)
    {
        $enquiry = $service->create($request);

        // Flash the form name so the Thank You page can fire the right conversion event.
        session()->flash('enquiry_form', $enquiry->form_name);

        return $request->expectsJson()
            ? response()->json(['ok' => true, 'redirect' => route('thank-you')])
            : redirect()->route('thank-you');
    }

    public function thanks()
    {
        return view('thank-you', ['seo' => ['title' => 'Thank you | Go Iceland Tours', 'noindex' => true]]);
    }
}
