<?php

namespace App\Http\Controllers\Admin\Role;

use App\Events\LogExceptionEvent;
use App\Http\Controllers\Admin\BaseAdminController;
use App\Http\Requests\Admin\Role\AddRoleRequest;
use App\Http\Requests\Admin\Role\EditRoleRequest;
use App\Http\Resources\Admin\Permission\PermissionResource;
use App\Http\Resources\Admin\Role\RoleResource;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;

/**
 * A class defines the role actions
 */
class RoleController extends BaseAdminController
{
    /**
     * List of the system roles
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function index(Request $request): JsonResponse
    {
        $roles = Role::query()->orderByDesc('created_at')
            ->paginate($request->input('limit', Setting::PAGE_RESULT_LIMIT));

        return $this->jsonSuccess($roles->getCollection()->transform(function ($role) {
            return RoleResource::make($role);
        }));
    }

    /**
     * Store new role
     *
     * @param AddRoleRequest $request
     *
     * @return JsonResponse
     */
    public function store(AddRoleRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $role = Role::create([
                'name' => $request->input('name'),
                'allowed_user' => $request->input('allowed_user'),
            ]);
            $role->givePermissionTo($request->input('permissions'));
            DB::commit();

            return $this->jsonSuccess(RoleResource::make($role));

        } catch (Exception $exception) {
            event(new LogExceptionEvent($exception));
            DB::rollBack();

            return $this->jsonError(__('Error while registration, please try again later'));
        }
    }

    /**
     * Edit role
     *
     * @param Role $role
     * @param EditRoleRequest $request
     *
     * @return JsonResponse
     */
    public function update(Role $role, EditRoleRequest $request): JsonResponse
    {
        $role->update([
            'name' => $request->input('name'),
            'allowed_user' => $request->input('allowed_user'),
        ]);

        return $this->jsonSuccess(RoleResource::make($role));
    }

    /**
     * Delete role
     * To delete role its shouldn't have any user
     *
     * @param Role $role
     *
     * @return JsonResponse
     */
    public function delete(Role $role): JsonResponse
    {
        if ($role->users()->count() > 0) {
            return $this->jsonError(__("Role cant be delete its refer some users"));
        }
        $role->delete();

        return $this->jsonSuccess([], __('Role deleted successfully.'));
    }

    /**
     * Show role
     *
     * @param Role $role
     *
     * @return JsonResponse
     */
    public function show(Role $role): JsonResponse
    {
        return $this->jsonSuccess(RoleResource::make($role));
    }

    /**
     * Add role permission
     *
     * @param Role $role
     * @param Permission $permission
     *
     * @return JsonResponse
     */
    public function addPermission(Role $role, Permission $permission): JsonResponse
    {
        $role->givePermissionTo($permission->name);

        return $this->jsonSuccess([], __('Permission added successfully.'));
    }

    /**
     * Add role permission
     *
     * @param Role $role
     * @param Permission $permission
     *
     * @return JsonResponse
     */
    public function deletePermission(Role $role, Permission $permission): JsonResponse
    {
        $role->revokePermissionTo($permission->name);

        return $this->jsonSuccess([], __('Permission removed from role successfully.'));
    }
}
