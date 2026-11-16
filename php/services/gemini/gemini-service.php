
<?php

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

=============================================
Usage template
=============================================
require_once __DIR__ . '/gemini-service.php';
require_once dirname(__DIR__, 2) . '/app/api-response.php';

try {
    $gemini = new GeminiService();

    $result = $gemini->generateContent(
        'Your prompt goes here.',
        128,
        0.7
    );

    api_response(
        true,
        'Gemini API request successful!',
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

*/


class GeminiService
{
    private string $apiKey;
    private string $model;
    private string $apiUrl;

    public function __construct()
    {
        $projectRoot = dirname(__DIR__, 3);
        $envPath = $projectRoot . '/.env';

        if (!file_exists($envPath)) {
            throw new RuntimeException('.env file not found.');
        }

        $env = parse_ini_file($envPath);

        if ($env === false) {
            throw new RuntimeException('Unable to load .env file.');
        }

        $this->apiKey = $env['GEMINI_API_KEY'] ?? '';
        $this->model = $env['GEMINI_MODEL'] ?? 'gemini-3.5-flash-lite';

        if ($this->apiKey === '') {
            throw new RuntimeException('Gemini API key is missing.');
        }

        if (!extension_loaded('curl')) {
            throw new RuntimeException('PHP cURL extension is not enabled.');
        }

        $this->apiUrl = "https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent";
    }

    public function generateContent(
        string $prompt,
        int $maxOutputTokens = 300,
        float $temperature = 0.7
    ): array {
        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ],
            'generationConfig' => [
                'temperature' => $temperature,
                'maxOutputTokens' => $maxOutputTokens
            ]
        ];

        $ch = curl_init($this->apiUrl);

        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-goog-api-key: ' . $this->apiKey
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 30
        ]);

        $response = curl_exec($ch);
        $httpStatus = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);

        curl_close($ch);

        if ($response === false) {
            throw new RuntimeException(
                'Gemini connection failed: ' . $curlError
            );
        }

        $result = json_decode($response, true);

        if (!is_array($result)) {
            throw new RuntimeException('Invalid response from Gemini API.');
        }

        if ($httpStatus < 200 || $httpStatus >= 300) {
            $error = $result['error']['message'] ?? 'Unknown API error';

            throw new RuntimeException(
                "Gemini API request failed ({$httpStatus}): {$error}"
            );
        }

        $text = '';

        foreach ($result['candidates'][0]['content']['parts'] ?? [] as $part) {
            $text .= $part['text'] ?? '';
        }

        return [
            'success' => true,
            'model' => $this->model,
            'response' => $text,
            'finish_reason' => $result['candidates'][0]['finishReason'] ?? null,
            'usage' => $result['usageMetadata'] ?? null
        ];
    }
}
