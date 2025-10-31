<?php

use Illuminate\Support\Facades\Route;
use App\http\controllers\packagecontroller;

Route::get('/', function () {
    return view('welcome');
});
Route::get("/packages",[PackageController::class,"index"])-> name("packages.index");

Route::get("/packages/create",[PackageController::class,"create"])-> name("packages.create");
Route::post("/packages",[PackageController::class,"store"])-> name("packages.store");

Route::get("/packages/{package}/edit",[PackageController::class,"edit"])-> name("packages.edit");
route::put("/packages/{package}",[packagecontroller::class,"update"])-> name("packages.update");

route::delete("/packages/{package}",[packagecontroller::class,"destroy"])-> name("packages.destroy");
