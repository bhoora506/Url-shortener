<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = ShortUrl::with(['user', 'company']);

        if ($user->isSuperAdmin()) {
            // Can see all short URLs
            $urls = $query->get();
        } elseif ($user->isAdmin()) {
            // Can only see short URLs within their OWN company
            $urls = $query->where('company_id', $user->company_id)->get();
        } else {
            // Member: Can ONLY see short URLs created by THEMSELVES
            $urls = $query->where('user_id', $user->id)->get();
        }

        return view('dashboard', compact('urls'));
    }
}
