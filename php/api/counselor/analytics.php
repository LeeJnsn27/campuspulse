
<?php

require_once __DIR__ . '/../../app/api-bootstrap.php';
require_once __DIR__ . '/../../app/auth.php';
require_once __DIR__ . '/../../app/request.php';

require_method('GET');

$counselor = require_authentication($pdo);

// Only counselors can retrieve dashboard analytics.
if ($counselor['role'] !== 'counselor') {
    api_response(
        false,
        'Only counselors can view dashboard analytics.',
        null,
        403
    );
}

// Count unresolved, student-consented crisis alerts.
$stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM crisis_alerts
     WHERE consent_given = TRUE
       AND status IN ('sent', 'failed')
       AND counselor_status = 'open'"
);

$stmt->execute();

$openAlerts = (int) $stmt->fetchColumn();

// Retrieve mood statistics from the past seven calendar days.
// APP_TIMEZONE is used for consistent local-day grouping.
$timezone = APP_TIMEZONE;

$stmt = $pdo->prepare(
    "SELECT
        COUNT(*) AS total_checkins,
        COUNT(DISTINCT user_id) AS unique_students,
        AVG(mood_score) AS average_mood
     FROM mood_entries
     WHERE recorded_at >=
        (
            (CURRENT_TIMESTAMP AT TIME ZONE :timezone)::date - 6
        )::timestamp AT TIME ZONE :timezone
       AND recorded_at < CURRENT_TIMESTAMP"
);

$stmt->execute([
    'timezone' => $timezone
]);

$summary = $stmt->fetch();

$totalCheckins = (int) $summary['total_checkins'];
$uniqueStudents = (int) $summary['unique_students'];

// Avoid publishing an average based on fewer than five students.
$averageMood = $uniqueStudents >= 5
    ? round((float) $summary['average_mood'], 2)
    : null;

// Retrieve the seven-day daily mood trend.
$stmt = $pdo->prepare(
    "SELECT
        (recorded_at AT TIME ZONE :timezone)::date AS mood_date,
        COUNT(*) AS checkin_count,
        COUNT(DISTINCT user_id) AS unique_students,
        AVG(mood_score) AS average_mood
     FROM mood_entries
     WHERE recorded_at >=
        (
            (CURRENT_TIMESTAMP AT TIME ZONE :timezone)::date - 6
        )::timestamp AT TIME ZONE :timezone
       AND recorded_at < CURRENT_TIMESTAMP
     GROUP BY (recorded_at AT TIME ZONE :timezone)::date
     ORDER BY mood_date ASC"
);

$stmt->execute([
    'timezone' => $timezone
]);

$dailyResults = $stmt->fetchAll();

// Prepare all seven calendar dates, including dates without entries.
$localToday = new DateTimeImmutable(
    'today',
    new DateTimeZone($timezone)
);

$moodTrend = [];

for ($daysAgo = 6; $daysAgo >= 0; $daysAgo--) {
    $date = $localToday->modify("-{$daysAgo} days");
    $dateKey = $date->format('Y-m-d');

    $moodTrend[$dateKey] = [
        'date' => $dateKey,
        'average_mood' => null,
        'checkin_count' => 0
    ];
}

// Add available aggregated results.
foreach ($dailyResults as $day) {
    $dateKey = (string) $day['mood_date'];
    $dayStudents = (int) $day['unique_students'];

    if (!isset($moodTrend[$dateKey])) {
        continue;
    }

    $moodTrend[$dateKey]['checkin_count'] =
        (int) $day['checkin_count'];

    // Suppress daily averages with fewer than five students.
    if ($dayStudents >= 5) {
        $moodTrend[$dateKey]['average_mood'] =
            round((float) $day['average_mood'], 2);
    }
}

$moodTrend = array_values($moodTrend);

api_response(
    true,
    'Counselor dashboard analytics retrieved successfully.',
    [
        'period' => [
            'days' => 7,
            'timezone' => $timezone
        ],
        'open_alerts' => $openAlerts,
        'average_mood' => $averageMood,
        'weekly_checkins' => $totalCheckins,
        'mood_trend' => $moodTrend
    ]
);
