<?php

namespace App\Http\Controllers\Admin;

use App\Http\ApiRequests\Admin\Auth\LoginApiRequest;
use App\Http\Controllers\Controller;
use App\RestFullApi\Facads\ApiResponse;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * @OA\Post(
     *     path="/login",
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *              mediaType="multipart/form-data",
     *              @OA\Schema(
     *                  @OA\Property(
     *                      property="email",
     *                      type="string",
     *                      format="email",
     *                      example="admin@gmail.com",
     *                  ),
     *                  @OA\Property(
     *                      property="password",
     *                      type="string",
     *                      format="password",
     *                      example="12345678",
     *                  ),
     *              )
     *          )
     *      ),
     *     @OA\Response(
     *          response="200",
     *          description="OK"
     *     )
     * )
     */
    public function __invoke(LoginApiRequest $request)
    {
        if(!auth()->attempt($request->validated()))
        // if(!Auth::attempt($request->validated()))
            return ApiResponse::withMessage(__('auth.failed'))->withStatus(401)->build()->response();

        // $user = Auth::user();
        $user = auth()->user();
        // $token = $user->createToken('API TOKEN')->plainTextToken;
        $token = $user->createToken($request->header('User-Agent'))->plainTextToken;

        return ApiResponse::withAppends([
            'name' => $user->full_name,
            'token' => $token
        ])->build()->response();
    }
}
