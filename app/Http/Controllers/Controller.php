<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    protected function currentOutletId(): ?int
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        if ($user->role === 'staff') {
            return $user->outlet_id ? (int) $user->outlet_id : null;
        }

        if ($user->role === 'owner') {
            $outlets = Outlet::where('user_id', $user->id)->orderBy('id')->get();
            $activeId = session('active_outlet_id');

            if (!$activeId || !$outlets->contains('id', (int) $activeId)) {
                $activeId = $outlets->first()?->id;
                if ($activeId) {
                    session(['active_outlet_id' => $activeId]);
                }
            }

            return $activeId ? (int) $activeId : null;
        }

        return null;
    }
}