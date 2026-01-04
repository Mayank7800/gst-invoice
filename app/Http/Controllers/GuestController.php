<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\GuestSession; // optional if using DB storage

class GuestController extends Controller
{
    // Show guest access form (optional)
    public function create()
    {
        return view('guest-access'); // Blade view with guest modal or separate page
    }

    // Store guest session
    public function store(Request $request)
    {
        $request->validate([
            'guest_name' => 'required|string|max:50',
            'guest_email' => 'required|email|max:100',
        ]);

        $token = hash('sha256', Str::random(40));
        $expiry = Carbon::now()->addMinutes(2);

        // ✅ Save in DB
        GuestSession::create([
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_number' => $request->guest_number,
            'guest_token' => $token,
            'expires_at' => $expiry,
        ]);

        // ✅ Save in session
        session([
            'guest_token' => $token,
            'guest_name' => $request->guest_name,
            'guest_email' => $request->guest_email,
            'guest_number' => $request->guest_number,
            'guest_expires_at' => $expiry->timestamp,
        ]);

        return redirect()->back()->with('success', 'Guest access granted for 10 minutes.');
    }

    // Logout guest (clear session)
    public function logout()
    {
        session()->forget(['guest_token', 'guest_name', 'guest_email', 'guest_expires_at']);
        return response()->json(['status' => 'logged_out']);
    }
}
