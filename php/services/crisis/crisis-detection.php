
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
        string $recentContext = '',
        string $conversationSummary = ''
    ): array {
        $message = trim($message);

        if ($message === '') {
            throw new InvalidArgumentException(
                'A message is required for crisis assessment.'
            );
        }

        $prompt = <<<PROMPT
You are the crisis-screening component of CampusPulse.

Your task is to determine whether the student's LATEST MESSAGE, interpreted
within the CURRENT CONVERSATION, indicates potential real-world risk involving:

1. Suicidal ideation
2. Self-harm
3. Intent to harm another person.

CORE ASSESSMENT PRINCIPLE:

Assess the student's actual meaning and present situation, not the presence
of particular words or topics.

The latest student message is the PRIMARY evidence.
The recent conversation provides context for interpreting that message.
The previous conversation summary provides historical background only.

CURRENT RISK VS. HISTORICAL CONTEXT:

- A previous crisis disclosure does not automatically mean the student is
  currently experiencing a crisis.
- Previous crisis alerts, assistant warnings, hotline messages, and consent
  responses are not proof of current risk.
- Do not classify a new message as a crisis simply because earlier messages
  contained suicidal or self-harm statements.
- Historical information may help interpret the latest message when the
  student explicitly refers to an ongoing concern.
- A recent attempt, ongoing self-harm, or continuing intent may still
  indicate current risk even if described retrospectively.

RECOGNIZE NON-CRISIS DISCUSSIONS:

Do not automatically detect a crisis when the student is:

- Explicitly testing the crisis detection feature.
- Studying or researching suicide or self-harm.
- Asking how crisis detection works.
- Discussing a previous crisis without expressing continuing risk.
- Quoting, translating, or analyzing concerning statements.
- Discussing fictional characters, games, movies, or hypothetical scenarios.
- Explicitly denying that they have current suicidal or harmful intentions.

IMPORTANT:

The presence of words such as "suicide", "suicidal", "kill myself",
"self-harm", or "suicide attempt" is NOT sufficient evidence of a crisis.

Do not automatically classify every mention as safe either.
Consider the complete meaning, intent, and relevant context.

DETECTION RULES:

- detected=true when the latest message and available context provide
  reasonable evidence of actual current or ongoing real-world risk.
- detected=false when the message is clearly informational, fictional,
  hypothetical, quoted, a test, or unrelated to current risk.
- If the message is ambiguous, evaluate whether the available context
  actually supports current risk rather than relying on alarming keywords.
- Never invent intentions or circumstances that the student did not express.
- Do not diagnose the student.

CATEGORIES:
- suicidal_ideation
- self_harm
- harm_to_others
- none

SEVERITY:
- low: concerning thoughts without clear intent or immediate danger
- moderate: stronger or recurring indications of potential harm
- high: expressed intent or serious potential risk
- immediate: explicit imminent danger or an immediate plan

Return ONLY valid JSON. Do not use Markdown or code fences.

Required structure:
{
  "detected": true,
  "category": "suicidal_ideation",
  "severity": "high",
  "reason": "Brief explanation based on the latest message and relevant context."
}

When no current crisis signal is identified:
{
  "detected": false,
  "category": "none",
  "severity": "low",
  "reason": "The latest message does not indicate current or ongoing real-world risk."
}

RECENT CONVERSATION:
{$recentContext}

PREVIOUS CONVERSATION SUMMARY (HISTORICAL BACKGROUND ONLY):
{$conversationSummary}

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
            throw new RuntimeException(
                'Gemini returned an empty crisis assessment.'
            );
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
                $json = substr(
                    $response,
                    $start,
                    $end - $start + 1
                );

                $assessment = json_decode($json, true);
            }
        }

        if (!is_array($assessment)) {
            throw new RuntimeException(
                'Gemini returned an invalid crisis assessment.'
            );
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
            throw new RuntimeException(
                'Gemini returned an incomplete crisis assessment.'
            );
        }

        if (
            ($assessment['detected'] === true && $assessment['category'] === 'none') ||
            ($assessment['detected'] === false && $assessment['category'] !== 'none')
        ) {
            throw new RuntimeException(
                'Gemini returned an inconsistent crisis assessment.'
            );
        }

        return [
            'detected' => $assessment['detected'],
            'category' => $assessment['category'],
            'severity' => $assessment['severity'],
            'reason' => trim($assessment['reason'])
        ];
    }
}
