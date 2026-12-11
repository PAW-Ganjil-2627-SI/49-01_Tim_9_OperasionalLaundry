<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckModul
{
    public function handle(Request $request, Closure $next, string ...$moduls)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Owner & founder bebas mengakses semua modul
        if (in_array($user->role, ['owner', 'founder'], true)) {
            return $next($request);
        }

        // Selain owner/founder, harus memiliki role staff
        if ($user->role !== 'staff') {
            abort(403, 'Akses ditolak.');
        }

        $allowedModuls = [];
        foreach ($moduls as $modul) {
            foreach (explode(',', $modul) as $item) {
                $trimmed = trim($item);
                if ($trimmed !== '') {
                    $allowedModuls[] = $trimmed;
                }
            }
        }

        if (!$user->modul || !in_array($user->modul, $allowedModuls, true)) {
            abort(403, 'Akses ditolak. Modul ini bukan tugas Anda.');
        }

        return $next($request);
    }
}