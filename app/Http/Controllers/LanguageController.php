<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LanguageController extends Controller
{
    /**
     * Switch the application language.
     */
    public function switch(Request $request, string $locale)
    {
        // Validate locale
        if (! in_array($locale, ['en', 'tl'])) {
            return redirect()->back()->with('error', 'Invalid language selection.');
        }

        // Store in session
        Session::put('locale', $locale);

        // If user is logged in, save to database
        if ($request->user()) {
            $request->user()->update(['locale' => $locale]);
        }

        return redirect()->back()->with('success', 'Language changed successfully.');
    }
}

