<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PunchController;
use App\Http\Controllers\Api\V1\PunchStatusHistoryController;
use App\Http\Controllers\Api\V1\PunchProcessHistoryController;
use App\Http\Controllers\Api\V1\PunchScopeController;
use App\Http\Controllers\Api\V1\JsaController;
use App\Http\Controllers\Api\V1\MaterialController;
use App\Http\Controllers\Api\V1\MaterialStatusController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\ImageController;
use App\Http\Controllers\Api\V1\FileController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\StatisticsController;
use App\Http\Controllers\Api\V1\Admin\UserController;
use App\Http\Controllers\Api\V1\Admin\ClientController;
use App\Http\Controllers\Api\V1\Admin\ProjectController;
use App\Http\Controllers\Api\V1\Admin\SubProjectController;
use App\Http\Controllers\Api\V1\Admin\DisciplineController;
use App\Http\Controllers\Api\V1\Admin\PositionController;
use App\Http\Controllers\Api\V1\Admin\RoleController;
use App\Http\Controllers\Api\V1\Admin\PermissionController;
use App\Http\Controllers\Api\V1\Admin\ExcelController;
use App\Http\Controllers\Api\V1\Admin\CompanyInfoController;

// Public routes
Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/punches/{punch}/report', [PunchController::class, 'generateReport']);
});

// Protected routes
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/check-auth', [AuthController::class, 'checkAuth']);
    Route::get('/default-data', [AuthController::class, 'defaultData']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Statistics
    Route::get('/statistics', [StatisticsController::class, 'index']);

    // User profile
    Route::get('/users/{user}', [UserController::class, 'show']);
    Route::post('/users/{user}/avatar', [UserController::class, 'updateAvatar']);
    Route::put('/users/{user}/profile', [UserController::class, 'updateProfile']);
    Route::put('/users/{user}/password', [UserController::class, 'updatePassword']);

    // Punches (RESTful - use GET with query params for filtering)
    Route::apiResource('punches', PunchController::class);
    Route::patch('/punches/{punch}/ptw-status', [PunchController::class, 'updatePtwStatus']);
    Route::get('/punches/{punch}/technicians', [PunchController::class, 'getAssignedTechnicians']);
    Route::put('/punches/{punch}/technicians', [PunchController::class, 'updateAssignedTechnicians']);
    Route::get('/technicians', [PunchController::class, 'getTechnicians']);

    // Punch status & process
    Route::post('/punches/{punch}/status-histories', [PunchStatusHistoryController::class, 'store']);
    Route::post('/punches/{punch}/process-histories', [PunchProcessHistoryController::class, 'store']);

    // Punch scopes
    Route::get('/punches/{punch}/scopes', [PunchScopeController::class, 'index']);
    Route::post('/punches/{punch}/scopes', [PunchScopeController::class, 'store']);

    // JSA
    Route::get('/punches/{punch}/jsa', [JsaController::class, 'show']);
    Route::put('/punches/{punch}/jsa', [JsaController::class, 'update']);

    // Materials
    Route::get('/punches/{punch}/materials', [MaterialController::class, 'index']);
    Route::post('/punches/{punch}/materials', [MaterialController::class, 'store']);
    Route::put('/materials/{material}', [MaterialController::class, 'update']);
    Route::delete('/materials/{material}', [MaterialController::class, 'destroy']);
    Route::put('/materials/{material}/status', [MaterialStatusController::class, 'update']);
    Route::get('/materials/{material}/status', [MaterialStatusController::class, 'show']);

    // Comments (nested under punches)
    Route::get('/punches/{punch}/comments', [CommentController::class, 'index']);
    Route::post('/punches/{punch}/comments', [CommentController::class, 'store']);
    Route::put('/comments/{comment}', [CommentController::class, 'update']);
    Route::post('/comments/{comment}/replies', [CommentController::class, 'reply']);
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

    // Images (nested under punches)
    Route::get('/punches/{punch}/images', [ImageController::class, 'index']);
    Route::post('/punches/{punch}/images', [ImageController::class, 'store']);
    Route::put('/images/{image}', [ImageController::class, 'update']);
    Route::delete('/images/{image}', [ImageController::class, 'destroy']);

    // Files (nested under punches)
    Route::get('/punches/{punch}/files', [FileController::class, 'index']);
    Route::post('/punches/{punch}/files', [FileController::class, 'store']);
    Route::get('/files/{file}/download', [FileController::class, 'download']);
    Route::delete('/files/{file}', [FileController::class, 'destroy']);

    // Admin routes
    Route::prefix('admin')->group(function () {
        // Company Info
        Route::get('/company-info', [CompanyInfoController::class, 'show']);
        Route::put('/company-info', [CompanyInfoController::class, 'update']);
        Route::post('/company-info/logo', [CompanyInfoController::class, 'uploadLogo']);
        Route::delete('/company-info/logo', [CompanyInfoController::class, 'deleteLogo']);

        // Users
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'storeUser']);
        Route::put('/users/{user}', [UserController::class, 'updateUser']);
        Route::put('/users/{user}/permissions', [UserController::class, 'syncPermissions']);

        // Clients
        Route::apiResource('clients', ClientController::class)->except(['destroy']);

        // Projects
        Route::apiResource('projects', ProjectController::class)->except(['destroy']);

        // Sub Projects
        Route::get('/projects/{project}/sub-projects', [SubProjectController::class, 'index']);
        Route::post('/projects/{project}/sub-projects', [SubProjectController::class, 'store']);
        Route::put('/projects/{project}/sub-projects/{subProject}', [SubProjectController::class, 'update']);
        Route::get('/sub-projects', [SubProjectController::class, 'getByCompanyAndProject']);

        // Disciplines & Positions
        Route::apiResource('disciplines', DisciplineController::class)->except(['destroy']);
        Route::apiResource('positions', PositionController::class)->only(['index', 'store', 'update']);

        // Roles & Permissions
        Route::apiResource('roles', RoleController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::apiResource('permissions', PermissionController::class)->only(['index', 'store', 'update']);

        // Excel import/export
        Route::post('/import-excel', [ExcelController::class, 'import']);
        Route::get('/export-excel', [ExcelController::class, 'export']);
    });
});
