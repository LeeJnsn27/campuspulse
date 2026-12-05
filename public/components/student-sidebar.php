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
      <li>
        <button type="button" class="nav-item-btn" data-nav="chat">
          <span class="nav-label">AI Chat</span>
        </button>
      </li>
      <li>
        <button type="button" class="nav-item-btn" data-nav="mood">
          <span class="nav-label">Mood Tracker</span>
        </button>
      </li>
      <li>
        <button type="button" class="nav-item-btn" data-nav="book">
          <span class="nav-label">Book Counselor</span>
        </button>
      </li>
      <li>
        <button type="button" class="nav-item-btn" data-nav="schedule">
          <span class="nav-label">My Schedule</span>
        </button>
      </li>
      <li>
        <button type="button" class="nav-item-btn" data-nav="preferences">
          <span class="nav-label">Preferences</span>
        </button>
      </li>
      <li>
        <button type="button" class="nav-item-btn" data-nav="faqs">
          <span class="nav-label">FAQs</span>
        </button>
      </li>
      <li>
        <button type="button" class="nav-item-btn" data-nav="accessibility">
          <span class="nav-label">Accessibility</span>
        </button>
      </li>
    </ul>
  </div>

  <div class="sidebar-footer">
    <div class="sidebar-anon-box">
      <span class="anon-avatar" id="sidebarAvatar">?</span>
      <div class="sidebar-anon-meta">
        <div id="sidebarDisplayName" style="font-size: 0.85rem; font-weight: 700;">
          Loading...
        </div>
        <div id="sidebarEmail" style="font-size: 0.72rem; color: var(--text-muted);">
          Loading account...
        </div>
      </div>
    </div>

    <button id="btnSignOut" type="button" class="btn" style="width: 100%; padding: 8px 12px;">
      <span class="nav-label">Sign Out</span>
    </button>
  </div>
</aside>