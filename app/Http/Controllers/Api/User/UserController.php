<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Api\BaseApiController;
use App\Http\Resources\Api\User\UserResource;
use Illuminate\Http\JsonResponse;

/**
 * A class defines the user controller
 */
class UserController extends BaseApiController
{
    /**
     * Get User Information
     *
     * @return JsonResponse
     */
    public function profile(): JsonResponse
    {
        $user = request()->user();

        return  $this->jsonSuccess($user->getAllPermissions()->pluck('name'));
//        return $this->jsonSuccess(UserResource::make($user));
    }
}
