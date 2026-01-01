<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\RestFullApi\Facads\ApiResponse;
use Illuminate\Http\Request;

class GetCurrentUserController extends Controller
{
    public function __invoke()
    {
        return ApiResponse::withAppends([
            'tokens' => auth()->user()->currentAccessToken(),//tokens,
            'name' => auth()->user()->full_name,
        ])->build()->response();
    }
}
