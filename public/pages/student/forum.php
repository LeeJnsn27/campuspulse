<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — Community Forum</title>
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
    <!-- SHARED NAVIGATION SIDEBAR -->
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
          <li><button type="button" class="nav-item-btn active" data-nav="forum"><span class="nav-label">Community Forum</span></button></li>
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

    <!-- MAIN CONTENT -->
    <main class="portal-main">
      <!-- FORUM FEED VIEW -->
      <section id="forumFeedView">
        <div class="page-topbar">
          <div>
            <h1>Anonymous Discussions</h1>
            <p style="color: var(--text-muted); font-size: 0.9rem;">All posts are anonymous. Be kind and respectful.</p>
          </div>
          <button id="btnOpenCreatePost" type="button" class="btn btn-primary">+ Create Post</button>
        </div>

        <div id="postsContainer" class="post-list"></div>
      </section>

      <!-- SINGLE DISCUSSION VIEW -->
      <section id="forumDetailView" hidden>
        <div class="page-topbar">
          <button id="btnBackToForum" type="button" class="btn">&lt; Back to Forum</button>
          <h2 style="font-size: 1.1rem;">Discussion</h2>
          <span style="width: 110px;"></span>
        </div>

        <div id="activePostCard" class="post-card" style="cursor: default; margin-bottom: 20px;"></div>

        <h3 id="repliesHeading" style="font-size: 0.95rem; margin-bottom: 12px;">3 Anonymous Replies</h3>
        <div id="repliesContainer"></div>

        <form id="replyForm" class="reply-form-box">
          <input id="replyInput" type="text" placeholder="Write an anonymous reply..." required />
          <button type="submit" class="btn btn-primary">Reply</button>
        </form>
      </section>
    </main>
  </div>

  <!-- CREATE POST MODAL -->
  <div id="createPostModal" class="modal-backdrop" aria-hidden="true">
    <div class="modal-panel">
      <h2>Create a Post</h2>
      <p style="color: var(--text-muted); font-size: 0.85rem; margin: 4px 0 16px;">
        Your post is shared anonymously. No name or email is attached.
      </p>

      <form id="createPostForm">
        <div class="field-group">
          <label for="postTitleInput">Post Title</label>
          <input id="postTitleInput" type="text" placeholder="Give your post a short title..." required />
        </div>

        <div class="field-group">
          <label for="postBodyInput">Share what's on your mind</label>
          <textarea id="postBodyInput" rows="4" placeholder="Write your post here..." required></textarea>
        </div>

        <div class="field-group">
          <label for="postTagSelect">Topic Tag</label>
          <select id="postTagSelect">
            <option value="ACADEMIC">Academic</option>
            <option value="SOCIAL">Social</option>
            <option value="FINANCIAL">Financial</option>
            <option value="SLEEP">Sleep</option>
          </select>
        </div>

        <div class="modal-actions">
          <button id="btnCancelPost" type="button" class="btn">Cancel</button>
          <button type="submit" class="btn btn-primary">Post Anonymously</button>
        </div>
      </form>
    </div>
  </div>

  <div class="theme-fab-group">
    <button id="btnToggleTheme" type="button" class="icon-fab" title="Toggle Light/Dark Theme">&#9789;</button>
  </div>

  <script src="../../assets/javascript/app.js"></script>
</body>
</html>