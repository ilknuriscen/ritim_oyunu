<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{

    public function handle(Request $request, Closure $next): Response
    {
        $uid = Auth::id();
        if ($uid == null) return redirect("/login");
        $user = User::find($uid);
        if ($user == null) return redirect("/login");
        if ($user->role != "admin") return redirect("/songs");
        return $next($request);
    }
}
