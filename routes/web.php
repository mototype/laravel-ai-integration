<?php

use Illuminate\Support\Facades\Route;
use App\Jobs\TriggerN8nWebhook;
use App\Models\AdScriptTask;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-job', function () {
    $task = AdScriptTask::find(1); // Replace 1 with the actual task ID
    TriggerN8nWebhook::dispatch($task);

    return response()->json(['message' => 'Job dispatched successfully']);
});
