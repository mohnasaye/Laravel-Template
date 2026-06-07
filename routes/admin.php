<?php

use Illuminate\Support\Facades\Route;




Route::prefix('v1')->middleware('administrator')->group(function () {
    /**
     * Users Routes
     */
    require_once('Api/Admin/users_routes.php');
    require_once('Api/Admin/permission_routes.php');
    require_once('Api/Admin/roles_routes.php');
});
