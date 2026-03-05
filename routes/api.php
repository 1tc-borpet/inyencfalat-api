<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MealController;


//GET /api/meals – Listázza az összes ételt összetevőikkel együtt.
Route::get('/meals', [\App\Http\Controllers\MealController::class, 'index']);
//POST /api/meals – Új étel létrehozása és hozzárendelése összetevőkhöz.
Route::post('/meals', [\App\Http\Controllers\MealController::class, 'store']);
//PUT /api/meals/{id} – Étel módosítása
Route::put('/meals/{id}', [\App\Http\Controllers\MealController::class, 'update']);
//GET /api/ingredients – Listázza az összes összetevőt.
Route::get('/ingredients', [\App\Http\Controllers\IngredientController::class, 'index']);
//GET /api/meals/search/{ingredient} – Kilistázza azokat az ételeket, amelyek tartalmazzák a megadott összetevőt.
Route::get('/meals/search/{ingredient}', [\App\Http\Controllers\MealController::class, 'search']);