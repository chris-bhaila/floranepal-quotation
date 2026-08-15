<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $inquiries = $request->user()
            ->quoteInquiries()
            ->with('nursery', 'items.plant')
            ->latest()
            ->get();

        return view('inquiries.index', ['inquiries' => $inquiries]);
    }
}
