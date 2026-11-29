<?php
namespace App\Http\Middleware;

use Closure;

class Role
{
    function handle($r, Closure $next, $role = null) {
        if (!session('id')) return redirect('/');
        if ($role && session('role') != $role) return redirect('/home');
        return $next($r);
    }
}
