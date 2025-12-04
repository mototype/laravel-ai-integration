<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\AdScriptTask;

class AdScriptApiTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_fails_to_create_task_with_invalid_data(): void
    {
        $response = $this->postJson('/api/ad-scripts', [
            'reference_script' => '', // Invalid data
            'outcome_description' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['reference_script', 'outcome_description']);
    }

    /** @test */
    public function it_handles_nonexistent_task_update(): void
    {
        $response = $this->postJson('/api/ad-scripts/999/result', [
            'new_script' => 'Improved script',
            'analysis' => 'Analysis details',
        ]);

        $response->assertStatus(404);
    }

    /** @test */
    public function it_handles_successful_n8n_webhook_call(): void
    {
        $task = AdScriptTask::factory()->create([
            'reference_script' => 'Sample script',
            'outcome_description' => 'Make it more engaging.',
            'status' => 'pending',
        ]);

        $job = new \App\Jobs\TriggerN8nWebhook($task);
        $job->handle();

        $this->assertDatabaseHas('ad_script_tasks', [
            'id' => $task->id,
            'status' => 'completed',
        ]);
    }

    /** @test */
    public function it_handles_failed_n8n_webhook_call(): void
    {
        $task = AdScriptTask::factory()->create([
            'reference_script' => 'Sample script',
            'outcome_description' => 'Make it more engaging.',
            'status' => 'pending',
        ]);

        // Simulate a failed webhook call
        \Http::fake([
            config('services.n8n.webhook_url') => \Http::response(null, 500),
        ]);

        $job = new \App\Jobs\TriggerN8nWebhook($task);
        $job->handle();

        $this->assertDatabaseHas('ad_script_tasks', [
            'id' => $task->id,
            'status' => 'failed',
        ]);
    }
}
