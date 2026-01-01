<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\RestFullApi\Facads\ApiResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {
        // auth()->user()->tokens()->delete(); //delete all tokens
        auth()->user()->currentAccessToken()->delete(); //delete current token

        return ApiResponse::withMessage('logout successfully')->build()->response();
    }
}
