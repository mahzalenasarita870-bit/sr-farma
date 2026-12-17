<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApotekOwner
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('apotek_user');
        if (!$user || ($user['peran'] ?? '') !== 'Pemilik / Apoteker') {
            return redirect()->route('dashboard')->with('error', 'Menu khusus Pemilik / Apoteker.');
        }
        return $next($request);
    }
}
