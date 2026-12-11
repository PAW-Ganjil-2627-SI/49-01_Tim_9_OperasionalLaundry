<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $allowedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', $role) as $item) {
                $trimmed = trim($item);
                if ($trimmed !== '') {
                    $allowedRoles[] = $trimmed;
                }
            }
        }

        if (!in_array(Auth::user()->role, $allowedRoles, true)) {
            $label = implode(', ', array_map(fn($r) => ucfirst(str_replace('_', ' ', $r)), $allowedRoles));
            abort(403, 'Akses ditolak. Halaman ini khusus ' . $label . '.');
        }

        return $next($request);
    }
}