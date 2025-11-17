<?php

use Illuminate\Support\Facades\Route;
use App\http\controllers\packagecontroller;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RouteController;

Route::get('/', function () {
    return "welcome";
});
Route::get("/packages",[PackageController::class,"index"])-> name("packages.index");

Route::get("/packages/create",[PackageController::class,"create"])-> name("packages.create");
Route::post("/packages",[PackageController::class,"store"])-> name("packages.store");

Route::get("/packages/{package}/edit",[PackageController::class,"edit"])-> name("packages.edit");
route::put("/packages/{package}",[packagecontroller::class,"update"])-> name("packages.update");

route::delete("/packages/{package}",[packagecontroller::class,"destroy"])-> name("packages.destroy");


Route::get("/vehicles", [VehicleController::class, "index"])->name("vehicles.index");

Route::get("/vehicles/create", [VehicleController::class, "create"])->name("vehicles.create");
Route::post("/vehicles", [VehicleController::class, "store"])->name("vehicles.store");

Route::get("/vehicles/{vehicle}/edit", [VehicleController::class, "edit"])->name("vehicles.edit");
Route::put("/vehicles/{vehicle}", [VehicleController::class, "update"])->name("vehicles.update");

Route::delete("/vehicles/{vehicle}", [VehicleController::class, "destroy"])->name("vehicles.destroy");


Route::get("/routes", [RouteController::class, "index"])->name("routes.index");

Route::get("/routes/create", [RouteController::class, "create"])->name("routes.create");
Route::post("/routes", [RouteController::class, "store"])->name("routes.store");

Route::get("/routes/{route}/edit", [RouteController::class, "edit"])->name("routes.edit");
Route::put("/routes/{route}", [RouteController::class, "update"])->name("routes.update");

Route::delete("/routes/{route}", [RouteController::class, "destroy"])->name("routes.destroy");
