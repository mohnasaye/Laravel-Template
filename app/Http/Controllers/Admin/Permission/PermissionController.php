<?php

namespace App\Http\Controllers\Admin\Permission;

use App\Http\Controllers\Admin\BaseAdminController;
use App\Http\Requests\Admin\Permission\AddPermissionRequest;
use App\Http\Requests\Admin\Permission\EditPermissionRequest;
use App\Http\Resources\Admin\Permission\PermissionResource;
use App\Models\Setting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

/**
 * A class defines the permissions actions
 */
class PermissionController extends BaseAdminController
{
    /**
     * List of the system permissions
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $permissions = Permission::query()->orderByDesc('created_at')
            ->paginate($request->input('limit', Setting::PAGE_RESULT_LIMIT));

        return $this->jsonSuccess($permissions->getCollection()->transform(function ($permission) {
            return PermissionResource::make($permission);
        }));
    }

    /**
     * Store new permission
     *
     * @param AddPermissionRequest $request
     *
     * @return JsonResponse
     */
    public function store(AddPermissionRequest $request): JsonResponse
    {
        $permission = Permission::create([
            'name' => $request->input('name'),
        ]);

        return $this->jsonSuccess(PermissionResource::make($permission));
    }

    /**
     * Edit permission
     *
     * @param Permission $permission
     * @param EditPermissionRequest $request
     *
     * @return JsonResponse
     */
    public function update(Permission $permission, EditPermissionRequest $request): JsonResponse
    {
        $permission->update([
            'name' => $request->input('name'),
        ]);

        return $this->jsonSuccess(PermissionResource::make($permission));
    }

    /**
     * Delete permission
     *
     * @param Permission $permission
     *
     * @return JsonResponse
     */
    public function delete(Permission $permission): JsonResponse
    {
        $permission->delete();

        return $this->jsonSuccess([], __('Permission deleted successfully.'));
    }

    /**
     * Show permission details
     *
     * @param Permission $permission
     *
     * @return JsonResponse
     */
    public function show(Permission $permission): JsonResponse
    {
        return $this->jsonSuccess(PermissionResource::make($permission));
    }
}
