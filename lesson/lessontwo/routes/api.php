<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AnnouncementsController;
use App\Http\Controllers\Api\CategoriesController;
use App\Http\Controllers\Api\CitiesController;
use App\Http\Controllers\Api\ContactsController;
use App\Http\Controllers\Api\CountriesController;
use App\Http\Controllers\Api\DaysController;
use App\Http\Controllers\Api\GendersController;
use App\Http\Controllers\Api\LeadsController;
use App\Http\Controllers\Api\LeavesController;
use App\Http\Controllers\Api\PaymentTypesController;
use App\Http\Controllers\Api\PostsController;
use App\Http\Controllers\Api\RegionsController;
use App\Http\Controllers\Api\RelativesController;
use App\Http\Controllers\Api\ReligionsController;
use App\Http\Controllers\Api\RolesController;
use App\Http\Controllers\Api\StagesController;
use App\Http\Controllers\Api\StatusesController;
use App\Http\Controllers\Api\StudentsController;
use App\Http\Controllers\Api\TagsController;
use App\Http\Controllers\Api\TownshipsController;
use App\Http\Controllers\Api\TypesController;
use App\Http\Controllers\Api\WarehousesController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum'); 

Route::apiResource('/announcements',AnnouncementsController::class);
Route::apiResource('/categories',CategoriesController::class);

Route::apiResource('/cities',CitiesController::class);
Route::get('/filter/cities/{filter}',[CitiesController::class,'filterbyregionid']); // dynamic select option by region_id

Route::apiResource('/contacts',ContactsController::class);
Route::apiResource('/countries',CountriesController::class);
Route::apiResource('/days',DaysController::class);
Route::apiResource('/genders',GendersController::class);
// Route::apiResource('/leads',LeadsController::class);
Route::apiResource('/leaves',LeavesController::class);
Route::apiResource('/paymenttypes',PaymentTypesController::class);
Route::apiResource('/posts',PostsController::class);

Route::apiResource('/regions',RegionsController::class);
Route::get('/filter/regions/{filter}',[RegionsController::class,'filterbycountryid']); // dynamic select option by country_id


Route::apiResource('/relatives',RelativesController::class);
Route::apiResource('/religions',ReligionsController::class);
Route::apiResource('/roles',RolesController::class);
Route::apiResource('/stages',StagesController::class);
Route::apiResource('/statuses',StatusesController::class);
// Route::apiResource('/students',StudentsController::class);
Route::apiResource('/tags',TagsController::class);
// Route::apiResource('/townships',TownshipsController::class);
Route::apiResource('/types',TypesController::class);
Route::apiResource('/warehouses',WarehousesController::class);

