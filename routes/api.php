<?php

use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
*/


Route::get("/welcome", [WelcomeController::class, 'welcome']);

//Route::get("/user", [UserController::class, 'index']);



Route::get("/user/{id}", [UserController::class, 'CheckUser']);



//Route::get("/tasks", [TaskController::class, 'index']);
//Route::get("/tasks/{id}", [TaskController::class, 'show']);
//Route::post("/tasks", [TaskController::class, 'store']);
//Route::put("/tasks/{id}", [TaskController::class, 'update']);
//Route::delete("/tasks/{id}", [TaskController::class, 'destroy']);


Route::post('/register', [UserController::class, 'register']);
Route::post('/login', [UserController::class, 'login']);
Route::post('/logout',[UserController::class, 'logout'])->middleware('auth:sanctum');



Route::middleware('auth:sanctum')->group(function() {


Route::apiResource('tasks', TaskController::class);
Route::get('task/all', [TaskController::class, 'getAllTasks'])->middleware('checkUser');
Route::get('task/ordered', [TaskController::class, 'getTaskByPriority']);

Route::post('task/{id}/favorite', [TaskController::class, 'addToFavorites']);
Route::delete('task/{id}/favorite', [TaskController::class, 'removeFromFavorites']);
Route::get('task/favorites', [TaskController::class, 'getFavoriteTasks']);


Route::post('profile',[ProfileController::class, 'store']);
Route::get('profile/{id}',[ProfileController::class, 'show']);
Route::put('profile/{id}', [ProfileController::class, 'update']);

Route::get('user/{id}/profile', [UserController::class, 'getProfile']);
Route::get('user', [UserController::class, 'getUser']);
Route::get('users', [UserController::class, 'getUsers']);

Route::get('user/{id}/tasks', [UserController::class, 'getTasks']);
Route::get('task/{id}/user', [TaskController::class, 'getUser']);

Route::post('tasks/{taskId}/categories', [TaskController::class, 'addCategoriesToTask']);
Route::get('tasks/{taskId}/categories', [TaskController::class, 'getTaskCategories']);

Route::get('categories/{categoryId}/tasks',[CategoryController::class, 'getCategoryTasks']);


});
