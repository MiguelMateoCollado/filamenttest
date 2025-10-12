<?php

namespace App\Traits;

use Illuminate\Support\Facades\Http;

trait HttpRequest
{
    protected function HttpExternalApiGet($url, $params = [])
    {
        return
            Http::withHeaders([
                'X-API-Key' => 'api-key-super-2024'
            ])->withOptions([
                'verify' => false,
            ])->get($url, $params);
    }
}
