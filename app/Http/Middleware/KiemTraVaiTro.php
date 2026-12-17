<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class KiemTraVaiTro
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, int ...$vaitro): Response
    {
        if(! in_array((int) $request->user()->nd_vaitro, $vaitro, true)){
            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}
