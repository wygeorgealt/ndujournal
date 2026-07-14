<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterViewResponse as RegisterViewResponseContract;
use Illuminate\Contracts\View\View;

class RegisterResponse implements RegisterViewResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     */
    public function toResponse($request): View
    {
        return view('auth.register');
    }
}
