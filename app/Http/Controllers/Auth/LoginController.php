<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Support\PortalAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        $this->middleware("guest")->except("logout");
    }

    public function showLoginForm()
    {
        return view("auth.login");
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            "email" => ["required", "email"],
            "password" => ["required", "string"],
        ]);

        $credentials["status"] = true;

        if (!Auth::attempt($credentials, $request->boolean("remember"))) {
            return back()
                ->withErrors([
                    "email" => "These credentials do not match our records.",
                ])
                ->onlyInput("email");
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $user->forceFill(["last_login_at" => now()])->save();

        ActivityLog::create([
            "user_id" => $user->id,
            "event_type" => "login",
            "description" => "User logged into the platform.",
            "ip_address" => $request->ip(),
            "user_agent" => (string) $request->userAgent(),
            "meta" => ["role" => $user->role],
        ]);

        return redirect()->to(PortalAccess::redirectPath($user));
    }
}
