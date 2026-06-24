<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Company;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class InviteController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            $request->validate([
                'company_name' => 'required|string|max:255',
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $company = Company::create([
                'name' => $request->company_name
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'Admin',
                'company_id' => $company->id,
            ]);

            return back()->with('success', 'Admin and Company created successfully.');
        }

        if ($user->isAdmin()) {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|in:Admin,Member',
            ]);

            User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'company_id' => $user->company_id,
            ]);

            return back()->with('success', $request->role . ' invited successfully.');
        }

        return back()->with('error', 'Unauthorized action.');
    }
}
