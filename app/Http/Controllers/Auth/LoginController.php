<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    protected function authenticated(Request $request, $user)
    {
        $portal = $request->input('login_portal', 'owner');

        if ($portal === 'owner' && $user->role !== 'owner') {
            $this->logoutAndThrowGeneralError($request, 'owner');
        }

        if ($portal === 'staff' && $user->role !== 'staff') {
            $this->logoutAndThrowGeneralError($request, 'staff');
        }

        return redirect()->intended($this->redirectPath());
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        $portal = $request->input('login_portal', 'owner');

        throw ValidationException::withMessages([
            $this->username() => [$this->generalLoginErrorMessage($portal)],
        ]);
    }

    private function logoutAndThrowGeneralError(Request $request, string $portal): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        throw ValidationException::withMessages([
            $this->username() => [$this->generalLoginErrorMessage($portal)],
        ]);
    }

    private function generalLoginErrorMessage(string $portal): string
    {
        if ($portal === 'staff') {
            return 'Email / password salah atau role tidak sesuai, bisa aja itu akun owner.';
        }

        return 'Email / password salah atau role tidak sesuai, bisa aja itu akun staff.';
    }
}