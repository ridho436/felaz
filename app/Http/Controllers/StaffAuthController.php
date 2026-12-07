<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StaffAuthController extends Controller
{
    public function showLogin()
    {
        if (session('staff_id')) {
            return redirect()->route('staff.dashboard');
        }

        return view('staff.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ]);

        $staff = DB::table('staff')
            ->where('username', $data['username'])
            ->first();

        if (! $staff || ! Hash::check($data['password'], $staff->password_hash)) {
            return back()
                ->withErrors(['login' => 'Username atau password salah.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();

        session([
            'staff_id' => $staff->id,
            'staff_username' => $staff->username,
        ]);

        return redirect()->route('staff.dashboard');
    }

    public function logout(Request $request)
    {
        $request->session()->forget([
            'staff_id',
            'staff_username',
        ]);

        $request->session()->regenerateToken();
        $request->session()->regenerate();

        return redirect()->route('staff.login');
    }
}
