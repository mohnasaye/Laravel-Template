<?php

namespace App\Http\Controllers\Admin\Users;

use App\Http\Controllers\Admin\BaseAdminController;
use App\Http\Resources\Admin\Users\UsersResource;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * A class defines the user controller's actions
 */
class UsersController extends BaseAdminController
{
    /**
     * List of the system users
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $search = $request->input('search');
        $query = User::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $users = $query->paginate($request->input('limit', Setting::PAGE_RESULT_LIMIT));
        $users->getCollection()->transform(function ($user) {
            return UsersResource::make($user);
        });

        return $this->jsonSuccess($users);
    }

    /**
     * Show user
     *
     * @param User $user
     *
     * @return JsonResponse
     */
    public function show(User $user): JsonResponse
    {
        $user->load(['country']);

        return $this->jsonSuccess(UsersResource::make($user));
    }
}
