<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WonderboxService
{
    // Service methods and properties go here

    public function updateGiftCardStatus(array $data)
    {
        $url = "https://test-activation.wonderbox.com/wbx/action";

        $headers = [
            "login" => "UnlimitedGroup_test_user",
            "password" => "vJEVJ3cot5AyBQNGMgQU8jwcpDkKmcsly8ca/I7DqNs=",
            "Content-Type" => "application/json",
        ];

        $payload = [
            "action" => "A",
            "wholesaler" => "UNLIM_DK",
            "retailer" => "12345",
            "seriesNr" => "226980018",
            "ean" => "5051644016372",
            "salePrice" => [
                "amount" => 499.00,
                "currency" => "DKK",
            ],
            "actionDate" => "2025-05-07T11:30:51",
            "transactionId" => "IDdummy",
            "dryRun" => true,
        ];

            $response = Http::withHeaders($headers)
        ->put($url, $payload);



        Log::info('Wonderbox API Response:', ['response' => $response->body()]);
    }
}