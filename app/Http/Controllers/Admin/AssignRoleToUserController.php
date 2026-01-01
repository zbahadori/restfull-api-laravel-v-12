<?php

namespace App\Http\Controllers\Admin;

use App\Http\ApiRequests\Admin\Accesslevel\AssignRolesToUsersApiRequest;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\RestFullApi\Facads\ApiResponse;
use App\Services\AccessLevelService;

class AssignRoleToUserController extends Controller
{
    public function __construct(public AccessLevelService $service)
    {
    }
    /**
     * Handle the incoming request.
     */
    public function __invoke(AssignRolesToUsersApiRequest $request, User $user)
    {
        $result = $this->service->assignRolesToUser($user, $request->validated()['roles']);
        if(!$result->ok)
            return ApiResponse::withMessage('something is wrong. please try again later')->withStatus(500)->build()->response();

        return ApiResponse::build()->response();
    }
}
