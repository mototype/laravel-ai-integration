<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdScriptTask;
use App\Jobs\TriggerN8nWebhook;

class AdScriptController extends Controller
{
    /**
     * Handle the incoming request to create an ad script task.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reference_script' => 'required|string',
            'outcome_description' => 'required|string',
        ]);

        $task = AdScriptTask::create([
            'reference_script' => $validated['reference_script'],
            'outcome_description' => $validated['outcome_description'],
            'status' => 'pending',
        ]);

        // Dispatch the job to send the task to n8n
        TriggerN8nWebhook::dispatch($task);

        return response()->json($task, 201);
    }
}