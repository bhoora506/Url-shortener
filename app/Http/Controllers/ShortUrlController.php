<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return back()->with('error', 'SuperAdmin cannot create short URLs.');
        }

        $request->validate([
            'original_url' => 'required|url'
        ]);

        $shortCode = Str::random(6);
        // Ensure unique short code
        while (ShortUrl::where('short_code', $shortCode)->exists()) {
            $shortCode = Str::random(6);
        }

        ShortUrl::create([
            'user_id' => $user->id,
            'company_id' => $user->company_id,
            'original_url' => $request->original_url,
            'short_code' => $shortCode,
        ]);

        return back()->with('success', 'Short URL created successfully.');
    }

    public function redirect($short_code)
    {
        $shortUrl = ShortUrl::where('short_code', $short_code)->firstOrFail();
        return redirect()->away($shortUrl->original_url);
    }
}
