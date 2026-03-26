<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
use App\Services\Matching\EmbeddingService;

Route::get('/test-ai', function (EmbeddingService $service) {
    return $service->generateEmbedding("Hello Nour");
});
