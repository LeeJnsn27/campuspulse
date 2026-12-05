<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse â€” Mood Tracker</title>
  <script>
    (function () {
      const theme = localStorage.getItem("campulse_theme") || "light";
      document.documentElement.setAttribute("data-theme", theme);
    })();
  </script>
  <link rel="stylesheet" href="../../assets/css/app.css" />
</head>
<body>
  <div class="portal-layout">
    <aside id="sidebar" class="sidebar">
      <div>
        <div class="sidebar-top">
          <div class="brand-badge">
            <span class="brand-dot">~</span>
            <span class="brand-text">CampusPulse</span>
          </div>
          <button id="btnCollapseSidebar" type="button" class="collapse-btn" title="Toggle sidebar">&#9776;</button>
        </div>

        <ul class="nav-list">
          <li><button type="button" class="nav-item-btn" data-nav="chat"><span class="nav-label">AI Chat</span></button></li>
          <li><button type="button" class="nav-item-btn active" data-nav="mood"><span class="nav-label">Mood Tracker</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="forum"><span class="nav-label">Community Forum</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="book"><span class="nav-label">Book Counselor</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="schedule"><span class="nav-label">My Schedule</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="preferences"><span class="nav-label">Preferences</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="faqs"><span class="nav-label">FAQs</span></button></li>
          <li><button type="button" class="nav-item-btn" data-nav="accessibility"><span class="nav-label">Accessibility</span></button></li>
        </ul>
      </div>

      <div class="sidebar-footer">
        <div class="sidebar-anon-box">
          <span class="anon-avatar"></span>
          <div class="sidebar-anon-meta">
            <div style="font-size: 0.72rem; color: var(--text-muted);">Anonymous ID</div>
            <div id="sidebarAnonId" style="font-size: 0.85rem; font-weight: 700;">a7f3...9b2c</div>
          </div>
        </div>
        <button id="btnSignOut" type="button" class="btn" style="width: 100%; padding: 8px 12px;">
          <span class="nav-label">Sign Out</span>
        </button>
      </div>
    </aside>

    <main class="portal-main">
      <div class="page-topbar">
        <div>
          <div style="font-size: 0.78rem; color: var(--text-muted); margin-bottom: 4px;">Wellness / Mood Tracker</div>
          <h1>How are you feeling today?</h1>
          <p style="color: var(--text-muted); font-size: 0.9rem;">
            A supportive space to check in with yourself, look back at recent days, and notice patterns over time.
          </p>
        </div>
      </div>

      <!-- 1. MOOD CHECK-IN (TOP SECTION) -->
      <section id="moodCheckinSection" class="pref-card" style="margin-bottom: 24px;" aria-labelledby="checkinHeading">
        <h2 id="checkinHeading" style="font-size: 1.1rem; margin-bottom: 16px;">Mood Check-in</h2>

        <form id="moodCheckinForm">
          <div class="pref-section">
            <div class="pref-section-title">Select your mood level</div>
            <div id="moodLevelGroup" class="chip-group" role="radiogroup" aria-label="Mood level">
              <button type="button" class="pref-chip" data-score="1" data-mood="Very Bad" aria-pressed="false">ðŸ˜ž Very Bad</button>
              <button type="button" class="pref-chip" data-score="2" data-mood="Bad" aria-pressed="false">ðŸ˜• Bad</button>
              <button type="button" class="pref-chip" data-score="3" data-mood="Neutral" aria-pressed="false">ðŸ˜ Neutral</button>
              <button type="button" class="pref-chip" data-score="4" data-mood="Good" aria-pressed="false">ðŸ™‚ Good</button>
              <button type="button" class="pref-chip" data-score="5" data-mood="Great" aria-pressed="false">ðŸ˜„ Great</button>
            </div>
          </div>

          <div class="pref-section">
            <div class="pref-section-title">Choose a specific emotion</div>
            <div id="emotionGroup" class="chip-group" role="group" aria-label="Specific emotion">
              <button type="button" class="pref-chip" data-emotion="Happy" aria-pressed="false">Happy</button>
              <button type="button" class="pref-chip" data-emotion="Excited" aria-pressed="false">Excited</button>
              <button type="button" class="pref-chip" data-emotion="Calm" aria-pressed="false">Calm</button>
              <button type="button" class="pref-chip" data-emotion="Grateful" aria-pressed="false">Grateful</button>
              <button type="button" class="pref-chip" data-emotion="Neutral" aria-pressed="false">Neutral</button>
              <button type="button" class="pref-chip" data-emotion="Stressed" aria-pressed="false">Stressed</button>
              <button type="button" class="pref-chip" data-emotion="Anxious" aria-pressed="false">Anxious</button>
              <button type="button" class="pref-chip" data-emotion="Sad" aria-pressed="false">Sad</button>
              <button type="button" class="pref-chip" data-emotion="Angry" aria-pressed="false">Angry</button>
              <button type="button" class="pref-chip" data-emotion="Tired" aria-pressed="false">Tired</button>
            </div>
          </div>

          <div class="pref-actions">
            <div id="moodCheckinFeedback" class="save-feedback" role="status" aria-live="polite"></div>
            <button id="btnSaveMood" type="submit" class="btn btn-primary">Save Mood</button>
          </div>
        </form>
      </section>

      <!-- 2. MOOD HISTORY (MIDDLE SECTION) -->
      <section id="moodHistorySection" class="panel-card" style="margin-bottom: 24px;" aria-labelledby="historyHeading">
        <div style="display: flex; justify-content: space-between; align-items: baseline; gap: 12px; flex-wrap: wrap; margin-bottom: 14px;">
          <div>
            <h2 id="historyHeading" style="font-size: 1.1rem;">Mood History</h2>
            <p style="color: var(--text-muted); font-size: 0.85rem;">
              Newest check-ins appear first (showing up to the latest 30 entries).
            </p>
          </div>
          <span id="moodHistoryStatus" style="font-size: 0.8rem; color: var(--text-muted);"></span>
        </div>

        <div id="moodHistoryEmpty" class="privacy-note" style="margin-top: 0;">
          No mood check-ins recorded yet. When you're ready, share how you're feeling aboveâ€”there's no right or wrong answer.
        </div>

        <ol id="moodHistoryList" class="session-list" style="list-style: none;"></ol>
      </section>

      <!-- 3. MOOD SUMMARY (BOTTOM SECTION) -->
      <section id="moodSummarySection" class="panel-card" aria-labelledby="summaryHeading">
        <div style="margin-bottom: 14px;">
          <h2 id="summaryHeading" style="font-size: 1.1rem;">Mood Summary (Last 30 Days)</h2>
          <p style="color: var(--text-muted); font-size: 0.85rem;">
            A gentle overview of your check-ins over the past 30 daysâ€”for personal reflection only, not a clinical assessment or diagnosis.
          </p>
        </div>

        <div id="moodSummaryStats" class="kpi-row">
          <div class="kpi-box">
            <div style="font-size: 0.75rem; color: var(--text-muted);">Total Check-ins</div>
            <div id="summaryTotalCheckins" style="font-size: 1.25rem; font-weight: 800; margin-top: 4px;">0</div>
          </div>
          <div class="kpi-box">
            <div style="font-size: 0.75rem; color: var(--text-muted);">Average Mood Score</div>
            <div id="summaryAverageScore" style="font-size: 1.25rem; font-weight: 800; margin-top: 4px;">â€” / 5</div>
          </div>
          <div class="kpi-box">
            <div style="font-size: 0.75rem; color: var(--text-muted);">Highest Mood Score</div>
            <div id="summaryHighestScore" style="font-size: 1.25rem; font-weight: 800; margin-top: 4px;">â€”</div>
          </div>
          <div class="kpi-box">
            <div style="font-size: 0.75rem; color: var(--text-muted);">Lowest Mood Score</div>
            <div id="summaryLowestScore" style="font-size: 1.25rem; font-weight: 800; margin-top: 4px;">â€”</div>
          </div>
        </div>

        <div id="moodDistributionCard" style="border: 1px solid var(--border-color); border-radius: 10px; padding: 14px; background: var(--bg-page);">
          <div style="font-size: 0.85rem; font-weight: 700; margin-bottom: 10px;">Mood Distribution by Emotion (Last 30 Days)</div>
          <div id="moodDistributionChart" style="display: flex; flex-direction: column; gap: 10px; font-size: 0.85rem; color: var(--text-muted);">
            Emotion frequencies will appear here once check-ins are recorded.
          </div>
        </div>
      </section>
    </main>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>
