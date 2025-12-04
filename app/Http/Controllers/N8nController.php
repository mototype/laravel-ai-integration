<?php

namespace App\Http\Controllers;

use App\Services\N8nService;
use Illuminate\Http\Request;

class N8nController extends Controller
{
    protected $n8nService;

    public function __construct(N8nService $n8nService)
    {
        $this->n8nService = $n8nService;
    }

    public function triggerWorkflow(Request $request, $workflowId)
    {
        $data = $request->all();
        $response = $this->n8nService->triggerWorkflow($workflowId, $data);

        return response()->json($response);
    }
}