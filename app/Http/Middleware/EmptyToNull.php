<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EmptyToNull
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->isMethod('post')) {
            $data = array_map(function ($value) {
                return $value === '' ? null : $value;
            }, $request->all());

            $request->merge($data);
        }

        return $next($request);
    }
}
