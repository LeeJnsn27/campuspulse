
-- ============================================================
-- CampusPulse Test Data Seed
-- DBMS: PostgreSQL
--
-- Creates:
--   5 counselor accounts
--   50 student accounts
--   Counselor profiles and schedules
--   7 days of varied mood tracking records (350 entries)
--   50 sample chat sessions with messages
--   3 consented crisis alerts
--
-- PASSWORD FOR ALL SEEDED ACCOUNTS: password123
--
-- LOGIN CREDENTIALS
--
-- COUNSELOR ACCOUNTS
--   Demo Email Counselor
--   Email:    jrcofreros22@gmail.com
--   Password: password123
--   Purpose:  Real Gmail API testing account
--
--   Dr. Amara Reyes
--   Email:    counselor.amara@campuspulse.test
--   Password: password123
--
--   Dr. Miguel Santos
--   Email:    counselor.miguel@campuspulse.test
--   Password: password123
--
--   Ms. Sofia Navarro
--   Email:    counselor.sofia@campuspulse.test
--   Password: password123
--
--   Mr. Daniel Cruz
--   Email:    counselor.daniel@campuspulse.test
--   Password: password123
--
-- STUDENT ACCOUNTS
--   All student accounts use password123.
--
--   student01@campuspulse.test
--   student02@campuspulse.test
--   student03@campuspulse.test
--   student04@campuspulse.test
--   student05@campuspulse.test
--   student06@campuspulse.test
--   student07@campuspulse.test
--   student08@campuspulse.test
--   student09@campuspulse.test
--   student10@campuspulse.test
--   student11@campuspulse.test
--   student12@campuspulse.test
--   student13@campuspulse.test
--   student14@campuspulse.test
--   student15@campuspulse.test
--   student16@campuspulse.test
--   student17@campuspulse.test
--   student18@campuspulse.test
--   student19@campuspulse.test
--   student20@campuspulse.test
--   student21@campuspulse.test
--   student22@campuspulse.test
--   student23@campuspulse.test
--   student24@campuspulse.test
--   student25@campuspulse.test
--   student26@campuspulse.test
--   student27@campuspulse.test
--   student28@campuspulse.test
--   student29@campuspulse.test
--   student30@campuspulse.test
--   student31@campuspulse.test
--   student32@campuspulse.test
--   student33@campuspulse.test
--   student34@campuspulse.test
--   student35@campuspulse.test
--   student36@campuspulse.test
--   student37@campuspulse.test
--   student38@campuspulse.test
--   student39@campuspulse.test
--   student40@campuspulse.test
--   student41@campuspulse.test
--   student42@campuspulse.test
--   student43@campuspulse.test
--   student44@campuspulse.test
--   student45@campuspulse.test
--   student46@campuspulse.test
--   student47@campuspulse.test
--   student48@campuspulse.test
--   student49@campuspulse.test
--   student50@campuspulse.test
--
-- Supply a PHP-generated password hash through psql:
--   :'password_hash'
--
-- Safe to rerun:
--   Existing accounts are not overwritten.
--   Existing profiles and schedules are not overwritten.
--   Mood entries are not duplicated per student per day.
--   Chat sessions, messages, and demo alerts are not duplicated.
--
-- IMPORTANT:
--   This script does NOT insert appointments.
--   It does NOT delete existing records.
-- ============================================================

BEGIN;


-- ============================================================
-- 1. COUNSELOR ACCOUNTS
-- ============================================================

INSERT INTO users (
    display_name,
    email,
    password_hash,
    role,
    status
)
VALUES(
    'CampusPulse Admin',
    'admin@campuspulse.test',
    :'admin_password_hash',
    'admin',
    'active'
),
(
    'Demo Email Counselor',
    'jrcofreros22@gmail.com',
    :'password_hash',
    'counselor',
    'active'
),
(
    'Dr. Amara Reyes',
    'counselor.amara@campuspulse.test',
    :'password_hash',
    'counselor',
    'active'
),
(
    'Dr. Miguel Santos',
    'counselor.miguel@campuspulse.test',
    :'password_hash',
    'counselor',
    'active'
),
(
    'Ms. Sofia Navarro',
    'counselor.sofia@campuspulse.test',
    :'password_hash',
    'counselor',
    'active'
),
(
    'Mr. Daniel Cruz',
    'counselor.daniel@campuspulse.test',
    :'password_hash',
    'counselor',
    'active'
)
ON CONFLICT (email) DO NOTHING;


-- ============================================================
-- 2. STUDENT ACCOUNTS
-- ============================================================

INSERT INTO users (
    display_name,
    email,
    password_hash,
    role,
    status
)
VALUES
('Alex Morgan', 'student01@campuspulse.test', :'password_hash', 'student', 'active'),
('Jamie Taylor', 'student02@campuspulse.test', :'password_hash', 'student', 'active'),
('Jordan Lee', 'student03@campuspulse.test', :'password_hash', 'student', 'active'),
('Casey Rivera', 'student04@campuspulse.test', :'password_hash', 'student', 'active'),
('Riley Parker', 'student05@campuspulse.test', :'password_hash', 'student', 'active'),
('Avery Brooks', 'student06@campuspulse.test', :'password_hash', 'student', 'active'),
('Morgan Reed', 'student07@campuspulse.test', :'password_hash', 'student', 'active'),
('Taylor Bennett', 'student08@campuspulse.test', :'password_hash', 'student', 'active'),
('Cameron Price', 'student09@campuspulse.test', :'password_hash', 'student', 'active'),
('Drew Collins', 'student10@campuspulse.test', :'password_hash', 'student', 'active'),
('Skyler James', 'student11@campuspulse.test', :'password_hash', 'student', 'active'),
('Quinn Foster', 'student12@campuspulse.test', :'password_hash', 'student', 'active'),
('Reese Mitchell', 'student13@campuspulse.test', :'password_hash', 'student', 'active'),
('Emerson Ward', 'student14@campuspulse.test', :'password_hash', 'student', 'active'),
('Rowan Hughes', 'student15@campuspulse.test', :'password_hash', 'student', 'active'),
('Parker Simmons', 'student16@campuspulse.test', :'password_hash', 'student', 'active'),
('Finley Cooper', 'student17@campuspulse.test', :'password_hash', 'student', 'active'),
('Dakota Bailey', 'student18@campuspulse.test', :'password_hash', 'student', 'active'),
('Harper Kelly', 'student19@campuspulse.test', :'password_hash', 'student', 'active'),
('Logan Murphy', 'student20@campuspulse.test', :'password_hash', 'student', 'active'),
('Elliot Gray', 'student21@campuspulse.test', :'password_hash', 'student', 'active'),
('Peyton Scott', 'student22@campuspulse.test', :'password_hash', 'student', 'active'),
('Charlie Adams', 'student23@campuspulse.test', :'password_hash', 'student', 'active'),
('Blake Turner', 'student24@campuspulse.test', :'password_hash', 'student', 'active'),
('Sydney Flores', 'student25@campuspulse.test', :'password_hash', 'student', 'active'),
('Kendall Morris', 'student26@campuspulse.test', :'password_hash', 'student', 'active'),
('Hayden Rogers', 'student27@campuspulse.test', :'password_hash', 'student', 'active'),
('Payton Ward', 'student28@campuspulse.test', :'password_hash', 'student', 'active'),
('Robin Hayes', 'student29@campuspulse.test', :'password_hash', 'student', 'active'),
('Carter Bell', 'student30@campuspulse.test', :'password_hash', 'student', 'active'),
('Sage Peterson', 'student31@campuspulse.test', :'password_hash', 'student', 'active'),
('Eden Richardson', 'student32@campuspulse.test', :'password_hash', 'student', 'active'),
('Micah Wood', 'student33@campuspulse.test', :'password_hash', 'student', 'active'),
('Remy Watson', 'student34@campuspulse.test', :'password_hash', 'student', 'active'),
('Jules Brooks', 'student35@campuspulse.test', :'password_hash', 'student', 'active'),
('Noah Bennett', 'student36@campuspulse.test', :'password_hash', 'student', 'active'),
('Ari Coleman', 'student37@campuspulse.test', :'password_hash', 'student', 'active'),
('Tatum Jenkins', 'student38@campuspulse.test', :'password_hash', 'student', 'active'),
('Lennon Perry', 'student39@campuspulse.test', :'password_hash', 'student', 'active'),
('Frankie Powell', 'student40@campuspulse.test', :'password_hash', 'student', 'active'),
('River Long', 'student41@campuspulse.test', :'password_hash', 'student', 'active'),
('Shiloh Patterson', 'student42@campuspulse.test', :'password_hash', 'student', 'active'),
('Dallas Hughes', 'student43@campuspulse.test', :'password_hash', 'student', 'active'),
('Milan Bryant', 'student44@campuspulse.test', :'password_hash', 'student', 'active'),
('August Russell', 'student45@campuspulse.test', :'password_hash', 'student', 'active'),
('Winter Griffin', 'student46@campuspulse.test', :'password_hash', 'student', 'active'),
('Ellis Diaz', 'student47@campuspulse.test', :'password_hash', 'student', 'active'),
('Marley Hayes', 'student48@campuspulse.test', :'password_hash', 'student', 'active'),
('Rory Simmons', 'student49@campuspulse.test', :'password_hash', 'student', 'active'),
('Phoenix Coleman', 'student50@campuspulse.test', :'password_hash', 'student', 'active')
ON CONFLICT (email) DO NOTHING;


-- ============================================================
-- 3. COUNSELOR PROFILES
-- ============================================================

INSERT INTO counselor_profiles (
    user_id,
    display_name,
    specialization
)
SELECT
    u.id,
    demo.display_name,
    demo.specialization
FROM (
    VALUES
    (
        'jrcofreros22@gmail.com',
        'Demo Email Counselor',
        'General Guidance and Counseling'
    ),
    (
        'counselor.amara@campuspulse.test',
        'Dr. Amara Reyes',
        'Guidance and Counseling'
    ),
    (
        'counselor.miguel@campuspulse.test',
        'Dr. Miguel Santos',
        'Mental Health and Emotional Wellness'
    ),
    (
        'counselor.sofia@campuspulse.test',
        'Ms. Sofia Navarro',
        'Student Wellness and Personal Development'
    ),
    (
        'counselor.daniel@campuspulse.test',
        'Mr. Daniel Cruz',
        'Academic and Career Counseling'
    )
) AS demo(email, display_name, specialization)
JOIN users u
    ON u.email = demo.email
    AND u.role = 'counselor'
ON CONFLICT (user_id) DO NOTHING;


-- ============================================================
-- 4. COUNSELOR SCHEDULES
-- ============================================================

INSERT INTO counselor_schedules (
    counselor_id,
    day_of_week,
    start_time,
    end_time,
    is_active
)
SELECT
    u.id,
    schedule.day_of_week,
    schedule.start_time,
    schedule.end_time,
    TRUE
FROM (
    VALUES
    -- Demo Email Counselor
    ('jrcofreros22@gmail.com', 1, '09:00'::TIME, '12:00'::TIME),
    ('jrcofreros22@gmail.com', 3, '09:00'::TIME, '12:00'::TIME),
    ('jrcofreros22@gmail.com', 5, '13:00'::TIME, '16:00'::TIME),

    -- Dr. Amara Reyes
    ('counselor.amara@campuspulse.test', 1, '09:00'::TIME, '12:00'::TIME),
    ('counselor.amara@campuspulse.test', 2, '13:00'::TIME, '16:00'::TIME),
    ('counselor.amara@campuspulse.test', 3, '09:00'::TIME, '12:00'::TIME),
    ('counselor.amara@campuspulse.test', 4, '13:00'::TIME, '16:00'::TIME),
    ('counselor.amara@campuspulse.test', 5, '09:00'::TIME, '11:00'::TIME),

    -- Dr. Miguel Santos
    ('counselor.miguel@campuspulse.test', 1, '10:00'::TIME, '13:00'::TIME),
    ('counselor.miguel@campuspulse.test', 2, '10:00'::TIME, '13:00'::TIME),
    ('counselor.miguel@campuspulse.test', 3, '14:00'::TIME, '17:00'::TIME),
    ('counselor.miguel@campuspulse.test', 4, '10:00'::TIME, '13:00'::TIME),
    ('counselor.miguel@campuspulse.test', 5, '09:00'::TIME, '11:00'::TIME),

    -- Ms. Sofia Navarro
    ('counselor.sofia@campuspulse.test', 1, '13:00'::TIME, '16:00'::TIME),
    ('counselor.sofia@campuspulse.test', 2, '08:00'::TIME, '12:00'::TIME),
    ('counselor.sofia@campuspulse.test', 3, '08:00'::TIME, '12:00'::TIME),
    ('counselor.sofia@campuspulse.test', 4, '13:00'::TIME, '16:00'::TIME),
    ('counselor.sofia@campuspulse.test', 5, '08:00'::TIME, '12:00'::TIME),

    -- Mr. Daniel Cruz
    ('counselor.daniel@campuspulse.test', 1, '14:00'::TIME, '18:00'::TIME),
    ('counselor.daniel@campuspulse.test', 2, '09:00'::TIME, '12:00'::TIME),
    ('counselor.daniel@campuspulse.test', 3, '14:00'::TIME, '18:00'::TIME),
    ('counselor.daniel@campuspulse.test', 4, '09:00'::TIME, '12:00'::TIME),
    ('counselor.daniel@campuspulse.test', 5, '13:00'::TIME, '16:00'::TIME)

) AS schedule(email, day_of_week, start_time, end_time)
JOIN users u
    ON u.email = schedule.email
    AND u.role = 'counselor'
JOIN counselor_profiles cp
    ON cp.user_id = u.id
ON CONFLICT (
    counselor_id,
    day_of_week,
    start_time,
    end_time
) DO NOTHING;


-- ============================================================
-- 5. MOOD TRACKING DATA
--
-- Generates one mood entry per student per day
-- for the most recent 7 calendar days.
--
-- 50 students x 7 days = 350 mood entries.
--
-- Mood categories:
--   very_bad
--   stressed
--   sad
--   anxious
--   neutral
--   okay
--   happy
--   very_good
--
-- Mood scores range from 1 (lowest) to 5 (highest).
-- The combination varies by student and date.
-- ============================================================

WITH students AS (
    SELECT
        id,
        ROW_NUMBER() OVER (ORDER BY email) AS student_number
    FROM users
    WHERE role = 'student'
      AND email LIKE 'student%@campuspulse.test'
),
days AS (
    SELECT
        generate_series(
            CURRENT_DATE - 6,
            CURRENT_DATE,
            INTERVAL '1 day'
        )::DATE AS mood_date
),
mood_data AS (
    SELECT
        students.id AS user_id,
        students.student_number,
        days.mood_date,

        (
            (students.student_number::INTEGER
             + EXTRACT(DOY FROM days.mood_date)::INTEGER)
            % 8
        ) AS mood_variant

    FROM students
    CROSS JOIN days
),
categorized_moods AS (
    SELECT
        user_id,
        mood_date,

        CASE mood_variant
            WHEN 0 THEN 'very_bad'
            WHEN 1 THEN 'stressed'
            WHEN 2 THEN 'sad'
            WHEN 3 THEN 'anxious'
            WHEN 4 THEN 'neutral'
            WHEN 5 THEN 'okay'
            WHEN 6 THEN 'happy'
            WHEN 7 THEN 'very_good'
        END AS mood_category,

        CASE mood_variant
            WHEN 0 THEN 1
            WHEN 1 THEN 2
            WHEN 2 THEN 2
            WHEN 3 THEN 2
            WHEN 4 THEN 3
            WHEN 5 THEN 3
            WHEN 6 THEN 4
            WHEN 7 THEN 5
        END::SMALLINT AS mood_score

    FROM mood_data
)
INSERT INTO mood_entries (
    user_id,
    mood_score,
    mood_category,
    recorded_at
)
SELECT
    categorized_moods.user_id,
    categorized_moods.mood_score,
    categorized_moods.mood_category,

    (
        categorized_moods.mood_date + TIME '12:00'
    ) AT TIME ZONE 'Asia/Manila'

FROM categorized_moods

WHERE NOT EXISTS (
    SELECT 1
    FROM mood_entries existing
    WHERE existing.user_id = categorized_moods.user_id
      AND existing.recorded_at >= (
          categorized_moods.mood_date::TIMESTAMP
          AT TIME ZONE 'Asia/Manila'
      )
      AND existing.recorded_at < (
          (categorized_moods.mood_date + 1)::TIMESTAMP
          AT TIME ZONE 'Asia/Manila'
      )
);


-- ============================================================
-- 6. CHAT SESSIONS
--
-- Creates one demo session per seeded student.
-- A unique summary marker prevents duplicate sessions
-- when this seed is executed again.
-- ============================================================

INSERT INTO chat_sessions (
    user_id,
    status,
    conversation_summary,
    started_at,
    updated_at
)
SELECT
    u.id,
    'active',

    'SEED_DEMO_SESSION: ' || u.email ||
    ' | Sample conversation for backend testing.',

    CURRENT_TIMESTAMP - INTERVAL '1 day',
    CURRENT_TIMESTAMP

FROM users u
WHERE u.role = 'student'
  AND u.email LIKE 'student%@campuspulse.test'
  AND NOT EXISTS (
      SELECT 1
      FROM chat_sessions existing
      WHERE existing.user_id = u.id
        AND existing.conversation_summary =
            'SEED_DEMO_SESSION: ' || u.email ||
            ' | Sample conversation for backend testing.'
  );


-- ============================================================
-- 7. CHAT MESSAGES
--
-- Four messages per seeded chat session.
-- Messages are linked to their corresponding sessions.
-- ============================================================

INSERT INTO chat_messages (
    session_id,
    sender,
    message
)
SELECT
    sessions.id,
    messages.sender,
    messages.message

FROM chat_sessions sessions
JOIN users u
    ON u.id = sessions.user_id

CROSS JOIN LATERAL (
    VALUES
    (
        'student',
        'I have been feeling a little overwhelmed with my schoolwork lately.'
    ),
    (
        'assistant',
        'That sounds difficult. Having several academic responsibilities at once can feel overwhelming. What has been weighing on you the most?'
    ),
    (
        'student',
        'I think it is mostly deadlines and trying to balance everything.'
    ),
    (
        'assistant',
        'It may help to identify the most urgent task first and break it into smaller steps. Remember to give yourself time to rest as well.'
    )
) AS messages(sender, message)

WHERE sessions.conversation_summary =
    'SEED_DEMO_SESSION: ' || u.email ||
    ' | Sample conversation for backend testing.'

AND NOT EXISTS (
    SELECT 1
    FROM chat_messages existing
    WHERE existing.session_id = sessions.id
      AND existing.sender = messages.sender
      AND existing.message = messages.message
);


-- ============================================================
-- 8. SAMPLE CRISIS ALERTS
--
-- Creates three synthetic, student-consented alerts.
--
-- All three are visible to the counselor dashboard:
--   consent_given = TRUE
--   status IN ('sent', 'failed')
--   counselor_status = 'open'
--
-- These are sample records for testing only.
-- ============================================================

WITH demo_alerts AS (
    SELECT *
    FROM (
        VALUES
        (
            'student01@campuspulse.test',
            'academic_stress',
            'sent'
        ),
        (
            'student05@campuspulse.test',
            'emotional_distress',
            'sent'
        ),
        (
            'student09@campuspulse.test',
            'personal_concern',
            'failed'
        )
    ) AS demo(email, trigger_category, notification_status)
),
alert_data AS (
    SELECT
        u.id AS user_id,
        sessions.id AS session_id,
        demo.trigger_category,
        demo.notification_status

    FROM demo_alerts demo
    JOIN users u
        ON u.email = demo.email
       AND u.role = 'student'

    JOIN chat_sessions sessions
        ON sessions.user_id = u.id
       AND sessions.conversation_summary =
           'SEED_DEMO_SESSION: ' || u.email ||
           ' | Sample conversation for backend testing.'
)
INSERT INTO crisis_alerts (
    user_id,
    session_id,
    trigger_category,
    consent_given,
    consented_at,
    status,
    sent_at,
    counselor_status,
    reviewed_by,
    reviewed_at,
    created_at,
    updated_at
)
SELECT
    alert_data.user_id,
    alert_data.session_id,
    alert_data.trigger_category,
    TRUE,
    CURRENT_TIMESTAMP - INTERVAL '1 day',
    alert_data.notification_status,

    CASE
        WHEN alert_data.notification_status = 'sent'
        THEN CURRENT_TIMESTAMP - INTERVAL '1 day'
        ELSE NULL
    END,

    'open',
    NULL,
    NULL,
    CURRENT_TIMESTAMP - INTERVAL '1 day',
    CURRENT_TIMESTAMP

FROM alert_data

WHERE NOT EXISTS (
    SELECT 1
    FROM crisis_alerts existing
    WHERE existing.user_id = alert_data.user_id
      AND existing.session_id = alert_data.session_id
      AND existing.trigger_category = alert_data.trigger_category
);


COMMIT;


-- ============================================================
-- 9. VERIFY SEEDED ACCOUNTS
-- ============================================================

SELECT
    role,
    COUNT(*) AS seeded_accounts
FROM users
WHERE email LIKE '%@campuspulse.test'
   OR email = 'jrcofreros22@gmail.com'
GROUP BY role
ORDER BY role;


-- ============================================================
-- 10. VERIFY COUNSELOR SCHEDULES
-- ============================================================

SELECT
    u.display_name,
    u.email,

    CASE s.day_of_week
        WHEN 1 THEN 'Monday'
        WHEN 2 THEN 'Tuesday'
        WHEN 3 THEN 'Wednesday'
        WHEN 4 THEN 'Thursday'
        WHEN 5 THEN 'Friday'
    END AS weekday,

    s.start_time,
    s.end_time,
    s.is_active

FROM counselor_schedules s
JOIN users u
    ON u.id = s.counselor_id

WHERE u.email IN (
    'jrcofreros22@gmail.com',
    'counselor.amara@campuspulse.test',
    'counselor.miguel@campuspulse.test',
    'counselor.sofia@campuspulse.test',
    'counselor.daniel@campuspulse.test'
)

ORDER BY u.display_name, s.day_of_week, s.start_time;


-- ============================================================
-- 11. VERIFY MOOD TRACKING
-- ============================================================

SELECT
    COUNT(*) AS mood_entries,
    COUNT(DISTINCT user_id) AS students_with_mood_entries,
    MIN(recorded_at) AS earliest_entry,
    MAX(recorded_at) AS latest_entry
FROM mood_entries
WHERE user_id IN (
    SELECT id
    FROM users
    WHERE email LIKE 'student%@campuspulse.test'
);


-- Verify mood category variety and distribution.
SELECT
    mood_category,
    mood_score,
    COUNT(*) AS entry_count
FROM mood_entries
WHERE user_id IN (
    SELECT id
    FROM users
    WHERE email LIKE 'student%@campuspulse.test'
)
GROUP BY mood_category, mood_score
ORDER BY mood_score, mood_category;


-- ============================================================
-- 12. VERIFY CHAT DATA
-- ============================================================

SELECT
    COUNT(DISTINCT sessions.id) AS chat_sessions,
    COUNT(messages.id) AS chat_messages

FROM chat_sessions sessions
JOIN users u
    ON u.id = sessions.user_id

LEFT JOIN chat_messages messages
    ON messages.session_id = sessions.id

WHERE sessions.conversation_summary LIKE 'SEED_DEMO_SESSION:%';


-- ============================================================
-- 13. VERIFY CRISIS ALERTS
-- ============================================================

SELECT
    counselor_status,
    status AS notification_status,
    COUNT(*) AS alert_count

FROM crisis_alerts

WHERE trigger_category IN (
    'academic_stress',
    'emotional_distress',
    'personal_concern'
)

GROUP BY counselor_status, status
ORDER BY counselor_status, status;


-- ============================================================
-- END OF SEED
--
-- No appointments were inserted.
-- ============================================================
