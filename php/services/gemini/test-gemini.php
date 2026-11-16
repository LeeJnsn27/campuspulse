
<?php

require_once __DIR__ . '/gemini-service.php';
require_once dirname(__DIR__, 2) . '/app/api-response.php';

try {
    $gemini = new GeminiService();

    $result = $gemini->generateContent(
        'Tell me what you are',
        128,
        0.4
    );

    api_response(
        true,
        'Gemini API connection successful!',
        $result
    );

} catch (Throwable $e) {
    api_response(
        false,
        $e->getMessage(),
        null,
        500
    );
}



/*

=============================================
Generate Content template
=============================================
$result = $gemini->generateContent(
    'Your prompt goes here.',
    128,  // Maximum output tokens
    0.7   // Temperature
);



=============================================
JSON response template
=============================================
{
    "success": true,
    "message": "Gemini API request successful!",
    "data": {
        "success": true,
        "model": "gemini-3.5-flash-lite",
        "response": "Gemini's generated response goes here.",
        "finish_reason": "STOP",
        "usage": {
            "promptTokenCount": 10,
            "candidatesTokenCount": 20,
            "totalTokenCount": 30
        }
    }
}



=============================================
Error response template
=============================================
{
    "success": false,
    "message": "Gemini API request failed.",
    "data": null
}

*/
