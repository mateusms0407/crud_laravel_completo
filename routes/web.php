<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\http\controllers\packagecontroller;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\ClientController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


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


Route::get("/drivers", [DriverController::class, "index"])->name("drivers.index");

Route::get("/drivers/create", [DriverController::class, "create"])->name("drivers.create");
Route::post("/drivers", [DriverController::class, "store"])->name("drivers.store");

Route::get("/drivers/{driver}/edit", [DriverController::class, "edit"])->name("drivers.edit");
Route::put("/drivers/{driver}", [DriverController::class, "update"])->name("drivers.update");

Route::delete("/drivers/{driver}", [DriverController::class, "destroy"])->name("drivers.destroy");


Route::get("/clients", [ClientController::class, "index"])->name("clients.index");

Route::get("/clients/create", [ClientController::class, "create"])->name("clients.create");
Route::post("/clients", [ClientController::class, "store"])->name("clients.store");

Route::get("/clients/{client}/edit", [ClientController::class, "edit"])->name("clients.edit");
Route::put("/clients/{client}", [ClientController::class, "update"])->name("clients.update");

Route::delete("/clients/{client}", [ClientController::class, "destroy"])->name("clients.destroy");



