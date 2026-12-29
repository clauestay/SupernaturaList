<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CharacterController;
use App\Http\Controllers\Admin\SeasonController;
use App\Http\Controllers\Web\PageController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Public encyclopedia routes
Route::get('/', [PageController::class, 'index'])->name('home');
Route::redirect('/index', '/', 301);
Route::get('/criaturas/{character:slug}', [PageController::class, 'character'])->name('character.show');
Route::get('/categorias/{category:slug}', [PageController::class, 'category'])->name('category.show');
Route::get('/temporadas/{season:slug}', [PageController::class, 'season'])->name('season.show');

// Authenticated admin & contributor area
Route::middleware(['auth'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function (): void {
        Route::resource('characters', CharacterController::class);

        Route::post('/markdown-preview', function (Request $request): JsonResponse {
            $markdown = (string) $request->input('markdown', '');

            return response()->json([
                'html' => Str::markdown($markdown, [
                    'html_input' => 'strip',
                    'allow_unsafe_links' => false,
                ]),
            ]);
        })->name('markdown.preview');

        Route::middleware(['admin'])->group(function (): void {
            Route::resource('categories', CategoryController::class);
            Route::resource('seasons', SeasonController::class);
        });
    });
