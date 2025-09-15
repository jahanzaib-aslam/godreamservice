<?php

namespace App\Http\Controllers;

use App\Services\WonderboxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookReceiverController extends Controller
{

    public function __construct(private WonderboxService $wonderboxService)
    {

    }

    
    public function index(Request $request)
    {
        // Log the incoming request data for debugging
        Log::info('Webhook received:', $request->all());

        // Process the webhook data as needed
        // For example, you might want to validate the payload, update a database, etc.

        return response()->json(['message' => 'Webhook received successfully'], 200);
    }
}
