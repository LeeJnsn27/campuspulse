<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — AI Chat</title>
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
          <li><button type="button" class="nav-item-btn active" data-nav="chat"><span class="nav-label">AI Chat</span></button></li>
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

    <main class="portal-main" style="display: flex; flex-direction: column; height: 100vh;">
      <div class="page-topbar" style="margin-bottom: 14px;">
        <div>
          <h1>AI Chat</h1>
          <p style="color: var(--text-muted); font-size: 0.88rem;">Supportive conversation powered by Gemini.</p>
        </div>
        <div style="display: flex; gap: 8px; align-items: center;">
          <select id="chatSessionSelect" style="padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-surface); color: var(--text-primary);">
            <option value="">New Session</option>
          </select>
          <button id="btnNewChatSession" type="button" class="btn">+ New Chat</button>
        </div>
      </div>

      <div id="aiChatMessages" class="panel-card" style="flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; margin-bottom: 14px;">
        <div class="bubble bubble-bot">Hi! I'm here to listen and help you talk through what's on your mind.</div>
      </div>

      <form id="aiChatForm" class="chat-input-row" style="margin-top: 0;">
        <input id="aiChatInput" type="text" placeholder="Write a message..." autocomplete="off" required />
        <button id="btnSendAiMessage" type="submit" class="btn btn-primary">Send</button>
      </form>
    </main>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>