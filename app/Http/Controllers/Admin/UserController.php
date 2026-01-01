<?php

namespace App\Http\Controllers\Admin;

use App\Http\ApiRequests\Admin\User\UserDeleteApiReqest;
use App\Http\ApiRequests\Admin\User\UserIndexApiReqest;
use App\Http\ApiRequests\Admin\User\UserShowApiReqest;
use App\Http\ApiRequests\Admin\User\UserStoreApiRequest;
use App\Http\ApiRequests\Admin\User\UserUpdateApiRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\User\UserDetailsApiResource;
use App\Http\Resources\Admin\User\UsersListApiResource;
use App\Http\Resources\UsersListApiResourceCollection;
use App\Models\User;
use App\RestFullApi\Facads\ApiResponse;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class UserController extends Controller
{
    public function __construct(private UserService $userService)
    {
        
    }

    /**
 * @OA\Get(
 *     path="/user",
 *     summary="Get list of users",
 *     tags={"Users"},
 *     security={{"sanctum":{}}},
 *     @OA\Parameter(
 *       name="email",
 *       in="query",
 *       description="param for search",
 *       required=false,
 *     ),
 *     @OA\Parameter(
 *       name="is_active",
 *       in="query",
 *       description="param for search",
 *       required=false,
 *       @OA\Schema(
 *          ref="#/components/schemas/isActiveFilterSchema"
 *       )
 *     ),
 *     @OA\Response(
 *       response=403,
 *       description="Unauthorized",
 *       @OA\JsonContent(ref="#/components/schemas/403ResponseSchema")
 *     ),
 *     @OA\Response(
 *         response=200,
 *         description="List of users",
 *         @OA\JsonContent(
 *           type="object",
 *           @OA\Property(  
 *              property="data",
 *              type="object",
 *              @OA\Property(
 *                property="data",
 *                type="array",
 *                @OA\Items(
 *                  ref="#/components/schemas/UserItemSchema"
 *                )
 *              )
 *            )
 *         )
 *     )
 * )
 */

    public function index(UserIndexApiReqest $request)
    {
        // $usersQuery = User::query();

        // if($request->has('email'))
        //     $usersQuery = $usersQuery->whereEmail($request->email);

        // $user = $usersQuery->latest()->paginate();

        // return response()->json([
        //     'data' => $user
        // ]);

        $result = $this->userService->getAllUsers($request->all());
        if(!$result->ok)
            return ApiResponse::withMessage('something is wrong. please try again later')->withStatus(500)->build()->response();

        return ApiResponse::withData(UsersListApiResource::collection($result->data)->resource)->build()->response();
        // return ApiResponse::withData(new UsersListApiResourceCollection($result->data))->build()->response();

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UserStoreApiRequest $request)
    {
        $result = $this->userService->registerUser($request->validated());
        if(!$result->ok)
            return ApiResponse::withMessage('something is wrong. please try again later')->withStatus(500)->build()->response();

        return ApiResponse::withMessage('user created successfully')->withData($result->data)->build()->response();
    }

    /**
     * @OA\Get (
     *     path="/user/{id}",
     *     description="Get user info",
     *     summary="Get user info",
     *     tags={"Users"},
     *     security={{"sanctum":{}}},
     *     @OA\Parameter(
     *          name="id",
     *          in="path",
     *          required=true,
     *          example="1"
     *      ),
     *     @OA\Response(
     *         response=200,
     *         description="OK",
     *          )
     *     ),
     * )
     */
    public function show(UserShowApiReqest $request, User $user)
    {
        // return response()->json([
        //     'data' => $user
        // ]);
      
        // return new UserDetailsApiResource($user);

        $result = $this->userService->getUserInfo($user);
        if(!$result->ok)
            return ApiResponse::withMessage('something is wrong. please try again later')->withStatus(500)->build()->response();

        return ApiResponse::withData(new UserDetailsApiResource($result->data))->build()->response();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserUpdateApiRequest $request, User $user)
    {
        $result = $this->userService->updateUser($request->validated(), $user);
        if(!$result->ok)
            return ApiResponse::withMessage('something is wrong. please try again later')->withStatus(500)->build()->response();

        return ApiResponse::withMessage('user updated successfully')->withData($result->data)->build()->response();

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UserDeleteApiReqest $request, User $user)
    {
        $result = $this->userService->deletetUser($user);
        if(!$result->ok)
            return ApiResponse::withMessage('something is wrong. please try again later')->withStatus(500)->build()->response();
        return ApiResponse::withMessage('user deleted successfully')->build()->response();

    }

    private function apiResponse($message = null, $data = null, $status = 200){
        $body = [];
        !is_null($message) && $body['message'] = $message;
        !is_null($data) && $body['data'] = $data;
        return response()->json($body, $status);
    }
}
