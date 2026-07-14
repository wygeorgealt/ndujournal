<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginViewResponse as LoginViewResponseContract;
use Illuminate\Contracts\View\View;

class LoginResponse implements LoginViewResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     */
    public function toResponse($request): View
    {
        return view('auth.login');
    }
}
