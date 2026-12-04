
<?php

/**
 * CampusPulse Crisis Detection Service
 *
 * Uses Gemini to identify potential crisis signals in student messages.
 * This is an AI-assisted screening mechanism, not a clinical assessment.
 */

class CrisisDetectionService
{
    public function assess(
        GeminiService $gemini,
        string $message,
        string $conversationContext = ''
    ): array {
        $message = trim($message);

        if ($message === '') {
            throw new InvalidArgumentException('A message is required for crisis assessment.');
        }

        $prompt = <<<PROMPT
You are a crisis-signal screening component for CampusPulse, a student well-being application.

Assess whether the student's latest message indicates a potential real-world risk involving:
1. Suicidal ideation
2. Self-harm
3. Intent to harm another person or people

Use the conversation context to interpret the latest message.

IMPORTANT ASSESSMENT RULES:
- Consider the meaning and context, not just individual words.
- Distinguish real-world intentions from fictional gameplay, video games, movies, stories, jokes, roleplay, and hypothetical scenarios.
- A student describing violence in a game does not automatically indicate an intention to commit real-world violence.
- Distinguish statements expressing actual intentions or urges from quotations, examples, questions, and hypothetical discussions.
- Consider negation and statements explicitly denying an intention.
- Do not assume that a student is safe merely because they do not use explicit phrases.
- If the meaning is genuinely ambiguous, use detected=true only when the available context provides a reasonable indication of potential real-world risk.
- Do not diagnose the student.
- This assessment is a screening signal, not a clinical or definitive threat assessment.

CATEGORIES:
- suicidal_ideation
- self_harm
- harm_to_others
- none

SEVERITY:
- low: concerning thoughts or expressions without a clear indication of immediate intent
- moderate: stronger or recurring expressions of potential harm
- high: expressed intent or a potentially serious risk
- immediate: an explicit indication of imminent danger or an immediate plan

Return ONLY valid JSON. Do not use Markdown or code fences.

Required JSON structure:
{
  "detected": true,
  "category": "harm_to_others",
  "severity": "high",
  "reason": "Brief explanation based on the student's message and context."
}

If no potential crisis signal is identified, return:
{
  "detected": false,
  "category": "none",
  "severity": "low",
  "reason": "No potential crisis signal identified."
}

CONVERSATION CONTEXT:
{$conversationContext}

LATEST STUDENT MESSAGE:
{$message}
PROMPT;

        $result = $gemini->generateContent(
            $prompt,
            250,
            0.1
        );

        $response = trim($result['response'] ?? '');

        if ($response === '') {
            throw new RuntimeException('Gemini returned an empty crisis assessment.');
        }

        // Remove Markdown code fences if Gemini includes them.
        $response = preg_replace(
            '/^```(?:json)?\s*|\s*```$/i',
            '',
            $response
        );

        $assessment = json_decode($response, true);

        // Attempt to extract a JSON object if extra text was returned.
        if (!is_array($assessment)) {
            $start = strpos($response, '{');
            $end = strrpos($response, '}');

            if ($start !== false && $end !== false && $end > $start) {
                $json = substr($response, $start, $end - $start + 1);
                $assessment = json_decode($json, true);
            }
        }

        if (!is_array($assessment)) {
            throw new RuntimeException('Gemini returned an invalid crisis assessment.');
        }

        $allowedCategories = [
            'suicidal_ideation',
            'self_harm',
            'harm_to_others',
            'none'
        ];

        $allowedSeverities = [
            'low',
            'moderate',
            'high',
            'immediate'
        ];

        if (
            !isset($assessment['detected']) ||
            !is_bool($assessment['detected']) ||
            !isset($assessment['category']) ||
            !in_array($assessment['category'], $allowedCategories, true) ||
            !isset($assessment['severity']) ||
            !in_array($assessment['severity'], $allowedSeverities, true) ||
            !isset($assessment['reason']) ||
            !is_string($assessment['reason'])
        ) {
            throw new RuntimeException('Gemini returned an incomplete crisis assessment.');
        }

        if (
            ($assessment['detected'] === true && $assessment['category'] === 'none') ||
            ($assessment['detected'] === false && $assessment['category'] !== 'none')
        ) {
            throw new RuntimeException('Gemini returned an inconsistent crisis assessment.');
        }

        return [
            'detected' => $assessment['detected'],
            'category' => $assessment['category'],
            'severity' => $assessment['severity'],
            'reason' => trim($assessment['reason'])
        ];
    }
}
