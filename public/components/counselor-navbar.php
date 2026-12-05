<?php
$activeCounselorTab = $activeCounselorTab ?? 'overview';
?>

<header class="counselor-topnav">
  <div style="display: flex; align-items: center; gap: 28px; flex-wrap: wrap;">
    <div class="brand-badge">
      <span class="brand-dot">~</span>
      <span>CampusPulse</span>
    </div>

    <nav class="counselor-tabs" aria-label="Counselor Navigation">
    <a
        href="dashboard.php"
        class="counselor-tab-btn <?= $activeCounselorTab === 'overview' ? 'active' : '' ?>"
    >Overview</a>

    <a
        href="calendar.php"
        class="counselor-tab-btn <?= $activeCounselorTab === 'calendar' ? 'active' : '' ?>"
    >Calendar</a>

    <a
        href="students.php"
        class="counselor-tab-btn <?= $activeCounselorTab === 'students' ? 'active' : '' ?>"
    >Students</a>

    <a
        href="settings.php"
        class="counselor-tab-btn <?= $activeCounselorTab === 'settings' ? 'active' : '' ?>"
    >Settings</a>

    <a
        href="help.php"
        class="counselor-tab-btn <?= $activeCounselorTab === 'help' ? 'active' : '' ?>"
    >Help</a>
    </nav>
  </div>

    <div style="display: flex; align-items: center; gap: 10px;">
    <span
        id="counselorAvatar"
        class="anon-avatar"
        aria-hidden="true"
    >?</span>

    <span id="counselorFirstName">Counselor</span>

    <button id="btnSignOut" type="button" class="btn" style="padding: 6px 14px;">
        Sign Out
    </button>
    </div>
</header>