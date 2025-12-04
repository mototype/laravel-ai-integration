<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Http\Client\RequestException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TriggerN8nWebhook implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $task;

    /**
     * Create a new job instance.
     */
    public function __construct($task)
    {
        $this->task = $task;
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        $webhookUrl = 'http://127.0.0.1:5678/webhook/laravel-webhook';

        try {
            $response = Http::post($webhookUrl, [
                'task_id' => $this->task->id,
                'reference_script' => $this->task->reference_script,
                'outcome_description' => $this->task->outcome_description,
            ]);

            if ($response->successful()) {
                Log::info('Webhook sent successfully', ['response' => $response->body()]);
            } else {
                Log::error('Failed to send webhook', ['status' => $response->status(), 'body' => $response->body()]);
            }
        } catch (\Exception $e) {
            Log::error('Error sending webhook', ['error' => $e->getMessage()]);
        }
    }
}
