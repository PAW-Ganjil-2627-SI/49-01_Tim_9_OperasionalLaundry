<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        $adminRoles = ['owner', 'modul_a', 'modul_b', 'modul_c', 'modul_d'];

        if (in_array($user->role, $adminRoles, true)) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('laundry.asrama');
    }
}