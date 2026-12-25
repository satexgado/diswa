<?php

namespace App\Http\Middleware;

use Closure;

class AuthorizeRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next, $role = null, $permission = null)
    {
        $roles = array_slice(func_get_args(), 2); // [default, admin, manager]


            $request->user()->authorizeRoles(explode("|", $role));


        return $next($request);
    }
}
