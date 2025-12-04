<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdScriptController;
use App\Models\AdScriptTask;
use Illuminate\Support\Facades\Validator; // Add this at the top for validation
use Illuminate\Support\Facades\DB; // Add this at the top for database operations
use Illuminate\Support\Facades\Http; // Add this at the top for HTTP requests
use App\Http\Controllers\N8nController;
use App\Jobs\TriggerN8nWebhook;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/ad-scripts', [AdScriptController::class, 'store']);
Route::post('/ad-scripts/{id}/result', function (Request $request, $id) {
    // Find the task by ID or return a 404 error
    $task = AdScriptTask::findOrFail($id);

    // Validate the incoming request
    $validated = $request->validate([
        'new_script' => 'required|string',
        'analysis' => 'required|string',
    ]);

    // Update the task with the validated data
    $task->update([
        'new_script' => $validated['new_script'],
        'analysis' => $validated['analysis'],
        'status' => 'completed',
    ]);

    // Return a success response
    return response()->json(['message' => 'Task updated successfully.']);
});

// Temporary route to add test data. I've decided to keep this route for easy testing with random data.
Route::get('/add-test-data', function () {
    DB::table('ad_script_tasks')->insert([
        [
            'new_script' => 'Sample Script 1',
            'analysis' => 'Sample Analysis 1',
            'reference_script' => 'Reference Script 1',
            'outcome_description' => 'Outcome Description 1',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'new_script' => 'Sample Script 2',
            'analysis' => 'Sample Analysis 2',
            'reference_script' => 'Reference Script 2',
            'outcome_description' => 'Outcome Description 2',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'new_script' => 'Sample Script 3',
            'analysis' => 'Sample Analysis 3',
            'reference_script' => 'Reference Script 3',
            'outcome_description' => 'Outcome Description 3',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    return response()->json(['message' => 'Test data added successfully.']);
});

Route::post('/n8n/workflows/{workflowId}/trigger', [N8nController::class, 'triggerWorkflow']);

Route::post('/n8n/webhook', function (Request $request) {
    // Process the webhook data
    $data = $request->all();

    // Log or process the data
    \Log::info('Webhook received:', $data);

    return response()->json(['message' => 'Webhook processed successfully']);
});

Route::get('/test-job', function () {
    $task = AdScriptTask::find(12); 
    if (!$task) {
        return response()->json(['error' => 'Task not found'], 404);
    }

    TriggerN8nWebhook::dispatch($task);

    return response()->json(['message' => 'Job dispatched successfully']);
});
