<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        //
        '/card/post_table',
        '/card/post_img',
        '/card/post_prev',
        '/x/store',
        '/favorites/store_js',
        '/tutorial/status_js',
        '/subscription/naiefncweyyaanaer89genrgcu34854tn/ic_manage.cgi',
    ];
}
