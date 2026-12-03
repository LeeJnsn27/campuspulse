(function () {
  const THEME_KEY = "campulse_theme";
  const ANON_KEY = "campulse_anon_id";

  const screens = {
    landing: document.getElementById("screen-landing"),
    auth: document.getElementById("screen-auth"),
    role: document.getElementById("screen-role"),
  };

  const btnMicrosoftSignIn = document.getElementById("btnMicrosoftSignIn");
  const btnCancelAuth = document.getElementById("btnCancelAuth");
  const btnContinueStudent = document.getElementById("btnContinueStudent");
  const btnContinueCounselor = document.getElementById("btnContinueCounselor");
  const btnToggleTheme = document.getElementById("btnToggleTheme");
  const btnScrollTop = document.getElementById("btnScrollTop");
  const previewChatForm = document.getElementById("previewChatForm");
  const previewChatInput = document.getElementById("previewChatInput");
  const previewMessages = document.getElementById("previewMessages");
  const anonIdBadge = document.getElementById("anonIdBadge");
  const anonIdText = document.getElementById("anonIdText");

  let authTimer = null;

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-theme", theme);
    localStorage.setItem(THEME_KEY, theme);
    if (btnToggleTheme) {
      btnToggleTheme.innerHTML = theme === "dark" ? "&#9728;" : "&#9789;";
    }
  }

  function showScreen(name) {
    Object.entries(screens).forEach(([key, el]) => {
      if (el) el.classList.toggle("active", key === name);
    });
  }

  function generateAnonId() {
    const chars = "0123456789abcdef";
    let suffix = "";
    for (let i = 0; i < 4; i += 1) {
      suffix += chars[Math.floor(Math.random() * chars.length)];
    }
    return `cp_7f3a..${suffix}`;
  }

  function setAnonId(id) {
    localStorage.setItem(ANON_KEY, id);
    if (anonIdText) anonIdText.textContent = id;
    if (anonIdBadge) anonIdBadge.hidden = !id;
  }

  function startPrivateSession() {
    showScreen("auth");
    const step2 = document.getElementById("step-2");
    const step3 = document.getElementById("step-3");
    const newId = generateAnonId();

    if (step2) step2.textContent = "Creating your anonymous ID...";
    if (step3) step3.textContent = "Loading your portals...";

    clearTimeout(authTimer);
    authTimer = setTimeout(() => {
      setAnonId(newId);
      if (step2) step2.textContent = `Creating your anonymous ID (${newId})`;
    }, 650);

    setTimeout(() => {
      showScreen("role");
    }, 1350);
  }

  // Restore saved theme, page transition & anonymous ID if present
  const savedTheme = localStorage.getItem(THEME_KEY) || "light";
  applyTheme(savedTheme);
  document.body.classList.add("page-transition-in");

  window.addEventListener("pageshow", () => {
    document.body.classList.remove("page-transition-out");
    document.body.classList.add("page-transition-in");
  });

  const existingAnon = localStorage.getItem(ANON_KEY);
  if (existingAnon) {
    setAnonId(existingAnon);
  }

  if (btnToggleTheme) {
    btnToggleTheme.addEventListener("click", () => {
      const current = document.documentElement.getAttribute("data-theme");
      applyTheme(current === "dark" ? "light" : "dark");
    });
  }

  if (btnScrollTop) {
    btnScrollTop.addEventListener("click", () => {
      window.scrollTo({ top: 0, behavior: "smooth" });
    });
  }

  if (previewChatForm && previewChatInput && previewMessages) {
    previewChatForm.addEventListener("submit", (e) => {
      e.preventDefault();
      const text = previewChatInput.value.trim();
      if (!text) return;

      const userBubble = document.createElement("div");
      userBubble.className = "bubble bubble-user";
      userBubble.textContent = text;
      previewMessages.appendChild(userBubble);

      const replyBubble = document.createElement("div");
      replyBubble.className = "bubble bubble-bot";
      replyBubble.textContent = "Thank you for sharing that. Your session stays completely anonymous.";
      previewMessages.appendChild(replyBubble);

      previewChatInput.value = "";
      previewMessages.scrollTop = previewMessages.scrollHeight;
    });
  }

  if (btnMicrosoftSignIn) {
    btnMicrosoftSignIn.addEventListener("click", startPrivateSession);
  }

  if (btnCancelAuth) {
    btnCancelAuth.addEventListener("click", () => {
      clearTimeout(authTimer);
      showScreen("landing");
    });
  }

  if (btnContinueStudent) {
    btnContinueStudent.addEventListener("click", () => {
      window.location.href = "../student/forum.php";
    });
  }

  if (btnContinueCounselor) {
    btnContinueCounselor.addEventListener("click", () => {
      window.location.href = "../counselor/dashboard.html";
    });
  }

  (function initForumAndSidebar() {
    const postsContainer = document.getElementById("postsContainer");
    if (!postsContainer) return;

    const sidebar = document.getElementById("sidebar");
    const btnCollapseSidebar = document.getElementById("btnCollapseSidebar");
    const sidebarAnonId = document.getElementById("sidebarAnonId");
    const btnSignOut = document.getElementById("btnSignOut");

    const forumFeedView = document.getElementById("forumFeedView");
    const forumDetailView = document.getElementById("forumDetailView");
    const activePostCard = document.getElementById("activePostCard");
    const repliesHeading = document.getElementById("repliesHeading");
    const repliesContainer = document.getElementById("repliesContainer");
    const btnBackToForum = document.getElementById("btnBackToForum");
    const replyForm = document.getElementById("replyForm");
    const replyInput = document.getElementById("replyInput");

    const createPostModal = document.getElementById("createPostModal");
    const btnOpenCreatePost = document.getElementById("btnOpenCreatePost");
    const btnCancelPost = document.getElementById("btnCancelPost");
    const createPostForm = document.getElementById("createPostForm");

    const savedAnon = localStorage.getItem("campulse_anon_id");
    if (savedAnon && sidebarAnonId) {
      sidebarAnonId.textContent = savedAnon;
    }

    let posts = [
      {
        id: "post-1",
        tag: "ACADEMIC",
        title: "How do you cope with back-to-back exams?",
        body: "I have four exams in five days and I'm running on no sleep. I feel like I'm falling behind no matter how much I study. Any tips that actually worked for you?",
        author: "Anon_4f2a",
        time: "2 hrs ago",
        replies: [
          { author: "Anon_c3d1", time: "1 hr ago", text: "Short study blocks with real breaks helped me a lot. Protect at least 6 hours of sleep." },
          { author: "Anon_77ab", time: "58 min ago", text: "You're not alone in this. Talking to a counselor before exam week really took the edge off." },
          { author: "Anon_e902", time: "30 min ago", text: "Prioritize by exam weight and start with the hardest subject while you're freshest." },
        ],
      },
      {
        id: "post-2",
        tag: "SOCIAL",
        title: "Feeling lonely in a new dorm",
        body: "Everyone seems to have a group already. How did you make friends in your first semester?",
        author: "Anon_91c0",
        time: "5 hrs ago",
        replies: [],
      },
      {
        id: "post-3",
        tag: "FINANCIAL",
        title: "Balancing a part-time job and coursework",
        body: "Tuition is due and I'm picking up extra shifts. My grades are slipping. What would you do?",
        author: "Anon_b7e3",
        time: "Yesterday",
        replies: [],
      },
      {
        id: "post-4",
        tag: "SLEEP",
        title: "Anyone else struggling with a messed-up sleep schedule?",
        body: "I keep falling asleep at 5 AM. Looking for routines that helped you reset.",
        author: "Anon_20d8",
        time: "2 days ago",
        replies: [],
      },
    ];

    let activePostId = null;

    function renderPosts() {
      postsContainer.innerHTML = "";
      posts.forEach((post) => {
        const card = document.createElement("article");
        card.className = "post-card";
        card.innerHTML = `
          <span class="tag-badge">${post.tag}</span>
          <div class="post-title">${post.title}</div>
          <div class="post-excerpt">${post.body}</div>
          <div class="post-meta">
            <span>${post.author} &nbsp;|&nbsp; ${post.time}</span>
            <span>${post.replies.length} ${post.replies.length === 1 ? "reply" : "replies"}</span>
          </div>
        `;
        card.addEventListener("click", () => openDiscussion(post.id));
        postsContainer.appendChild(card);
      });
    }

    function renderDiscussion(post) {
      activePostCard.innerHTML = `
        <span class="tag-badge">${post.tag}</span>
        <div class="post-title">${post.title}</div>
        <div class="post-excerpt">${post.body}</div>
        <div class="post-meta">
          <span>${post.author} &nbsp;|&nbsp; ${post.time}</span>
          <span>${post.replies.length} ${post.replies.length === 1 ? "reply" : "replies"}</span>
        </div>
      `;

      repliesHeading.textContent = `${post.replies.length} Anonymous ${post.replies.length === 1 ? "Reply" : "Replies"}`;
      repliesContainer.innerHTML = "";

      post.replies.forEach((reply) => {
        const item = document.createElement("div");
        item.className = "reply-card";
        item.innerHTML = `
          <div style="font-size: 0.8rem; color: var(--text-muted); margin-bottom: 6px;">
            <strong>${reply.author}</strong> &nbsp; ${reply.time}
          </div>
          <div style="font-size: 0.92rem;">${reply.text}</div>
        `;
        repliesContainer.appendChild(item);
      });
    }

    function openDiscussion(postId) {
      const found = posts.find((p) => p.id === postId);
      if (!found) return;
      activePostId = postId;
      forumFeedView.hidden = true;
      forumDetailView.hidden = false;
      renderDiscussion(found);
    }

    function showFeed() {
      activePostId = null;
      forumDetailView.hidden = true;
      forumFeedView.hidden = false;
      renderPosts();
    }

    if (btnCollapseSidebar && sidebar) {
      btnCollapseSidebar.addEventListener("click", () => {
        sidebar.classList.toggle("collapsed");
      });
    }

    if (btnSignOut) {
      btnSignOut.addEventListener("click", () => {
        window.location.href = "../auth/login.php";
      });
    }

    if (btnOpenCreatePost && createPostModal) {
      btnOpenCreatePost.addEventListener("click", () => {
        createPostModal.classList.add("open");
      });
    }

    if (btnCancelPost && createPostModal) {
      btnCancelPost.addEventListener("click", () => {
        createPostModal.classList.remove("open");
      });
    }

    if (createPostForm) {
      createPostForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const title = document.getElementById("postTitleInput").value.trim();
        const body = document.getElementById("postBodyInput").value.trim();
        const tag = document.getElementById("postTagSelect").value;
        if (!title || !body) return;

        posts.unshift({
          id: `post-${Date.now()}`,
          tag,
          title,
          body,
          author: "Anon_new1",
          time: "Just now",
          replies: [],
        });

        createPostForm.reset();
        createPostModal.classList.remove("open");
        renderPosts();
      });
    }

    if (btnBackToForum) {
      btnBackToForum.addEventListener("click", showFeed);
    }

    if (replyForm && replyInput) {
      replyForm.addEventListener("submit", (e) => {
        e.preventDefault();
        const text = replyInput.value.trim();
        const post = posts.find((p) => p.id === activePostId);
        if (!text || !post) return;

        post.replies.push({
          author: "Anon_you1",
          time: "Just now",
          text,
        });

        replyInput.value = "";
        renderDiscussion(post);
      });
    }

    renderPosts();
  })();
})();

(function initSidebarNavigation() {
  const navButtons = document.querySelectorAll(".nav-item-btn[data-nav]");
  if (!navButtons.length) return;

  const routes = {
    chat: "chat.php",
    forum: "forum.php",
    book: "book-counselor.php",
    schedule: "schedule.php",
    preferences: "preferences.php",
    faqs: "faqs.php",
    accessibility: "accessibility.php",
  };

  navButtons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = btn.getAttribute("data-nav");
      if (routes[target]) {
        const prefersReduced = document.documentElement.classList.contains("reduce-motion");
        if (prefersReduced) {
          window.location.href = routes[target];
          return;
        }
        document.body.classList.remove("page-transition-in");
        document.body.classList.add("page-transition-out");
        setTimeout(() => {
          window.location.href = routes[target];
        }, 130);
      } else {
        alert(`"${btn.textContent.trim()}" view will be added next.`);
      }
    });
  });
})();

(function initBookingAndSchedule() {
  const BOOKINGS_KEY = "campulse_bookings";
  const defaultBookings = [
    { id: "b-1", monthShort: "OCT", dayNum: "22", dateLabel: "Thursday, Oct 22, 2026", time: "10:30 AM", counselor: "Counselor Name" },
    { id: "b-2", monthShort: "OCT", dayNum: "29", dateLabel: "Thursday, Oct 29, 2026", time: "02:00 PM", counselor: "Counselor Name" },
    { id: "b-3", monthShort: "NOV", dayNum: "26", dateLabel: "Thursday, Nov 26, 2026", time: "09:00 AM", counselor: "Counselor Name" },
  ];

  function getBookings() {
    const raw = localStorage.getItem(BOOKINGS_KEY);
    if (!raw) {
      localStorage.setItem(BOOKINGS_KEY, JSON.stringify(defaultBookings));
      return [...defaultBookings];
    }
    try {
      return JSON.parse(raw);
    } catch {
      return [...defaultBookings];
    }
  }

  function saveBookings(list) {
    localStorage.setItem(BOOKINGS_KEY, JSON.stringify(list));
  }

  function startOfDay(d) {
    return new Date(d.getFullYear(), d.getMonth(), d.getDate());
  }

  const calendarGrid = document.getElementById("calendarGrid");
  const timeSlotsGrid = document.getElementById("timeSlotsGrid");
  if (calendarGrid && timeSlotsGrid) {
    const monthLabel = document.getElementById("calendarMonthLabel");
    const btnPrevMonth = document.getElementById("btnPrevMonth");
    const btnNextMonth = document.getElementById("btnNextMonth");
    const selectedDateSubtitle = document.getElementById("selectedDateSubtitle");
    const summaryDate = document.getElementById("summaryDate");
    const summaryTime = document.getElementById("summaryTime");
    const btnConfirmBooking = document.getElementById("btnConfirmBooking");
    const bookingConfirmedModal = document.getElementById("bookingConfirmedModal");
    const confirmedDetails = document.getElementById("confirmedDetails");
    const btnBackToSchedule = document.getElementById("btnBackToSchedule");

    const timeSlots = ["09:00 AM", "10:30 AM", "11:30 AM", "02:00 PM", "03:30 PM", "04:30 PM"];
    const weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];

    const today = startOfDay(new Date());
    let currentYear = today.getFullYear();
    let currentMonth = today.getMonth();
    let selectedDateObj = new Date(today.getFullYear(), today.getMonth(), today.getDate() + 1);
    let selectedSlot = null;

    function formatFullDate(d) {
      return d.toLocaleDateString("en-US", {
        weekday: "long",
        month: "short",
        day: "numeric",
        year: "numeric",
      });
    }

    function isPastDate(d) {
      return startOfDay(d).getTime() < today.getTime();
    }

    function isSlotBooked(dateObj, slot) {
      if (!dateObj || !slot) return false;
      if (slot === "03:30 PM") return true;
      const dateLabel = formatFullDate(dateObj);
      const bookings = getBookings();
      return bookings.some((b) => b.dateLabel === dateLabel && b.time === slot);
    }

    function updateSummaryAndButton() {
      if (!selectedDateObj || isPastDate(selectedDateObj)) {
        selectedDateSubtitle.textContent = "Please select today or an upcoming date";
        summaryDate.textContent = "—";
        summaryTime.textContent = "—";
        btnConfirmBooking.disabled = true;
        return;
      }

      const fullStr = formatFullDate(selectedDateObj);
      selectedDateSubtitle.textContent = fullStr;
      summaryDate.textContent = fullStr;

      if (selectedSlot && !isSlotBooked(selectedDateObj, selectedSlot)) {
        summaryTime.textContent = selectedSlot;
        btnConfirmBooking.disabled = false;
      } else {
        selectedSlot = null;
        summaryTime.textContent = "—";
        btnConfirmBooking.disabled = true;
      }
    }

    function renderSlots() {
      timeSlotsGrid.innerHTML = "";
      if (!selectedDateObj || isPastDate(selectedDateObj)) {
        updateSummaryAndButton();
        return;
      }

      timeSlots.forEach((slot) => {
        const booked = isSlotBooked(selectedDateObj, slot);
        const btn = document.createElement("button");
        btn.type = "button";
        const isSelected = selectedSlot === slot && !booked;
        btn.className = `slot-btn${isSelected ? " selected" : ""}`;
        btn.textContent = booked ? `${slot} (Booked)` : slot;
        btn.disabled = booked;

        btn.addEventListener("click", () => {
          if (booked) return;
          selectedSlot = slot;
          renderSlots();
        });
        timeSlotsGrid.appendChild(btn);
      });

      updateSummaryAndButton();
    }

    function renderCalendar() {
      calendarGrid.innerHTML = "";
      const firstDay = new Date(currentYear, currentMonth, 1);
      const lastDay = new Date(currentYear, currentMonth + 1, 0);

      monthLabel.textContent = firstDay.toLocaleDateString("en-US", {
        month: "long",
        year: "numeric",
      });

      weekdays.forEach((wd) => {
        const head = document.createElement("div");
        head.className = "cal-weekday";
        head.textContent = wd;
        calendarGrid.appendChild(head);
      });

      for (let i = 0; i < firstDay.getDay(); i += 1) {
        const spacer = document.createElement("div");
        calendarGrid.appendChild(spacer);
      }

      for (let day = 1; day <= lastDay.getDate(); day += 1) {
        const dayDate = new Date(currentYear, currentMonth, day);
        const past = isPastDate(dayDate);

        const btn = document.createElement("button");
        btn.type = "button";
        btn.className = "cal-day-btn";
        btn.textContent = String(day);
        btn.disabled = past;

        const isSelected =
          !past &&
          selectedDateObj &&
          selectedDateObj.getFullYear() === currentYear &&
          selectedDateObj.getMonth() === currentMonth &&
          selectedDateObj.getDate() === day;

        if (isSelected) {
          btn.classList.add("selected");
        }

        btn.addEventListener("click", () => {
          if (past) return;
          selectedDateObj = dayDate;
          selectedSlot = null;
          renderCalendar();
          renderSlots();
        });

        calendarGrid.appendChild(btn);
      }
    }

    btnPrevMonth.addEventListener("click", () => {
      currentMonth -= 1;
      if (currentMonth < 0) {
        currentMonth = 11;
        currentYear -= 1;
      }
      renderCalendar();
    });

    btnNextMonth.addEventListener("click", () => {
      currentMonth += 1;
      if (currentMonth > 11) {
        currentMonth = 0;
        currentYear += 1;
      }
      renderCalendar();
    });

    btnConfirmBooking.addEventListener("click", () => {
      if (!selectedDateObj || isPastDate(selectedDateObj) || !selectedSlot) {
        updateSummaryAndButton();
        return;
      }
      if (isSlotBooked(selectedDateObj, selectedSlot)) {
        renderSlots();
        return;
      }

      const bookings = getBookings();
      const monthShort = selectedDateObj.toLocaleDateString("en-US", { month: "short" }).toUpperCase();
      const dayNum = String(selectedDateObj.getDate()).padStart(2, "0");
      const dateLabel = formatFullDate(selectedDateObj);

      bookings.unshift({
        id: `b-${Date.now()}`,
        monthShort,
        dayNum,
        dateLabel,
        time: selectedSlot,
        counselor: "Counselor assignment pending",
      });
      saveBookings(bookings);

      confirmedDetails.textContent = `${dateLabel} at ${selectedSlot}. Your counselor will be assigned shortly.`;
      bookingConfirmedModal.classList.add("open");
      selectedSlot = null;
      renderSlots();
    });

    btnBackToSchedule.addEventListener("click", () => {
      window.location.href = "schedule.php";
    });

    renderCalendar();
    renderSlots();
  }

  const sessionsContainer = document.getElementById("sessionsContainer");
  if (sessionsContainer) {
    const btnBookNewSession = document.getElementById("btnBookNewSession");

    function renderSessions() {
      const bookings = getBookings();
      sessionsContainer.innerHTML = "";

      if (!bookings.length) {
        sessionsContainer.innerHTML = `
          <div class="session-card">
            <div style="color: var(--text-muted);">No upcoming sessions scheduled.</div>
          </div>
        `;
        return;
      }

      bookings.forEach((item) => {
        const card = document.createElement("div");
        card.className = "session-card";
        card.innerHTML = `
          <div class="session-left">
            <div class="date-badge">
              <span>${item.monthShort}</span>
              <span>${item.dayNum}</span>
            </div>
            <div>
              <div style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700;">DATE</div>
              <div style="font-weight: 700;">${item.dateLabel}</div>
            </div>
            <div>
              <div style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700;">TIME</div>
              <div style="font-weight: 700;">${item.time}</div>
            </div>
            <div>
              <div style="font-size: 0.72rem; color: var(--text-muted); font-weight: 700;">COUNSELOR</div>
              <div style="font-weight: 700;">${item.counselor}</div>
            </div>
          </div>
          <button type="button" class="btn btn-cancel-session" data-id="${item.id}">Cancel session</button>
        `;
        sessionsContainer.appendChild(card);
      });

      sessionsContainer.querySelectorAll(".btn-cancel-session").forEach((btn) => {
        btn.addEventListener("click", () => {
          const id = btn.getAttribute("data-id");
          const updated = getBookings().filter((b) => b.id !== id);
          saveBookings(updated);
          renderSessions();
        });
      });
    }

    if (btnBookNewSession) {
      btnBookNewSession.addEventListener("click", () => {
        window.location.href = "book-counselor.php";
      });
    }

    renderSessions();
  }
})();

(function initAccessibilityPage() {
  const btnSave = document.getElementById("btnSaveAccessibility");
  const toggleContrast = document.getElementById("toggleHighContrast");
  const toggleText = document.getElementById("toggleLargeText");
  const toggleReader = document.getElementById("toggleScreenReader");
  const toggleMotion = document.getElementById("toggleReduceMotion");
  const feedback = document.getElementById("a11ySaveFeedback");

  const A11Y_KEY = "campulse_accessibility";

  function applyA11yClasses(settings) {
    document.documentElement.classList.toggle("high-contrast", Boolean(settings.highContrast));
    document.documentElement.classList.toggle("large-text", Boolean(settings.largeText));
    document.documentElement.classList.toggle("reduce-motion", Boolean(settings.reduceMotion));
  }

  try {
    const saved = JSON.parse(localStorage.getItem(A11Y_KEY) || "null");
    if (saved) applyA11yClasses(saved);
  } catch {
    // Ignore storage error
  }

  if (!btnSave || !toggleContrast || !toggleText || !toggleReader || !toggleMotion) return;

  function syncLabels() {
    const cLbl = document.getElementById("labelHighContrast");
    const tLbl = document.getElementById("labelLargeText");
    const rLbl = document.getElementById("labelScreenReader");
    const mLbl = document.getElementById("labelReduceMotion");
    if (cLbl) cLbl.textContent = toggleContrast.checked ? "On" : "Off";
    if (tLbl) tLbl.textContent = toggleText.checked ? "On" : "Off";
    if (rLbl) rLbl.textContent = toggleReader.checked ? "On" : "Off";
    if (mLbl) mLbl.textContent = toggleMotion.checked ? "On" : "Off";
  }

  try {
    const saved = JSON.parse(localStorage.getItem(A11Y_KEY) || "null");
    if (saved) {
      toggleContrast.checked = Boolean(saved.highContrast);
      toggleText.checked = Boolean(saved.largeText);
      toggleReader.checked = saved.screenReader !== undefined ? Boolean(saved.screenReader) : true;
      toggleMotion.checked = Boolean(saved.reduceMotion);
    }
  } catch {
    // Ignore storage error
  }

  syncLabels();

  [toggleContrast, toggleText, toggleReader, toggleMotion].forEach((input) => {
    input.addEventListener("change", syncLabels);
  });

  btnSave.addEventListener("click", () => {
    const settings = {
      highContrast: toggleContrast.checked,
      largeText: toggleText.checked,
      screenReader: toggleReader.checked,
      reduceMotion: toggleMotion.checked,
    };
    localStorage.setItem(A11Y_KEY, JSON.stringify(settings));
    applyA11yClasses(settings);
    if (feedback) {
      feedback.textContent = "Accessibility settings saved.";
    }
  });
})();

(function initPreferencesPage() {
  const goalChips = document.getElementById("goalChips");
  const stressorChips = document.getElementById("stressorChips");
  const toneChips = document.getElementById("toneChips");
  const btnSave = document.getElementById("btnSavePreferences");
  const feedback = document.getElementById("prefSaveFeedback");

  if (!goalChips || !stressorChips || !toneChips || !btnSave) return;

  const PREF_KEY = "campulse_preferences";

  function setupSingleSelect(container) {
    container.querySelectorAll(".pref-chip").forEach((chip) => {
      chip.addEventListener("click", () => {
        container.querySelectorAll(".pref-chip").forEach((c) => c.classList.remove("active"));
        chip.classList.add("active");
      });
    });
  }

  function setupMultiSelect(container) {
    container.querySelectorAll(".pref-chip").forEach((chip) => {
      chip.addEventListener("click", () => {
        chip.classList.toggle("active");
      });
    });
  }

  setupSingleSelect(goalChips);
  setupMultiSelect(stressorChips);
  setupSingleSelect(toneChips);

  function loadPreferences() {
    try {
      const saved = JSON.parse(localStorage.getItem(PREF_KEY) || "null");
      if (!saved) return;

      if (saved.goal) {
        goalChips.querySelectorAll(".pref-chip").forEach((c) => {
          c.classList.toggle("active", c.dataset.value === saved.goal);
        });
      }
      if (Array.isArray(saved.stressors)) {
        stressorChips.querySelectorAll(".pref-chip").forEach((c) => {
          c.classList.toggle("active", saved.stressors.includes(c.dataset.value));
        });
      }
      if (saved.tone) {
        toneChips.querySelectorAll(".pref-chip").forEach((c) => {
          c.classList.toggle("active", c.dataset.value === saved.tone);
        });
      }
    } catch {
      // Ignore malformed storage data
    }
  }

  btnSave.addEventListener("click", () => {
    const goal = goalChips.querySelector(".pref-chip.active")?.dataset.value || "";
    const stressors = Array.from(stressorChips.querySelectorAll(".pref-chip.active")).map(
      (c) => c.dataset.value
    );
    const tone = toneChips.querySelector(".pref-chip.active")?.dataset.value || "";

    localStorage.setItem(PREF_KEY, JSON.stringify({ goal, stressors, tone }));
    if (feedback) {
      feedback.textContent = "Saved to your browser's localStorage.";
    }
  });

  loadPreferences();
})();

(function initFaqAccordion() {
  const faqList = document.getElementById("faqList");
  if (!faqList) return;

  faqList.querySelectorAll(".faq-trigger").forEach((trigger) => {
    trigger.addEventListener("click", () => {
      const item = trigger.closest(".faq-item");
      if (item) {
        item.classList.toggle("open");
      }
    });
  });
})();

(function initCounselorOverview() {
  const escalationsList = document.getElementById("escalationsList");
  if (!escalationsList) return;

  const kpiOpenAlerts = document.getElementById("kpiOpenAlerts");
  const drawer = document.getElementById("escalationDrawer");
  const drawerContent = document.getElementById("drawerContent");
  const btnCloseDrawer = document.getElementById("btnCloseDrawer");
  const btnMarkResolved = document.getElementById("btnMarkResolved");
  const btnOpenFollowupModal = document.getElementById("btnOpenFollowupModal");

  const archiveModal = document.getElementById("archiveEscalationModal");
  const archiveHashPreview = document.getElementById("archiveHashPreview");
  const btnCancelArchive = document.getElementById("btnCancelArchive");
  const btnConfirmArchive = document.getElementById("btnConfirmArchive");

  const followupModal = document.getElementById("followupModal");
  const followupAnonBox = document.getElementById("followupAnonBox");
  const btnCancelFollowup = document.getElementById("btnCancelFollowup");
  const followupForm = document.getElementById("followupForm");

  let escalations = [
    {
      id: "esc-1",
      timeAgo: "4 min ago",
      risk: "HIGH",
      anonShort: "a7f3...9b2c",
      fullHash: "a7f3c91d...e7a5b02d...9b2c",
      alertMeta: "Alert time: Oct 20, 2026, 10:42 AM | Consent: Student confirmed",
      summary: "Student expressed persistent hopelessness tied to exam failure and isolation. Language indicated possible self-harm ideation. Mood score dropped from 3 to 1 over 5 days.",
      msg1: "I failed my midterms and I feel like there's no point in trying anymore.",
      msg2: "I'm sorry you're hurting. Can you tell me more about what 'no point' feels like?",
      flagged: "I don't want to be here anymore. Everyone would be better off without me.",
    },
    {
      id: "esc-2",
      timeAgo: "22 min ago",
      risk: "HIGH",
      anonShort: "3e8c...41d0",
      fullHash: "3e8c901a...b12f940c...41d0",
      alertMeta: "Alert time: Oct 20, 2026, 10:24 AM | Consent: Student confirmed",
      summary: "Repeated late-night distress check-ins with severe sleep disruption and panic symptoms.",
      msg1: "My chest feels tight every night and I can't catch my breath.",
      msg2: "Let's slow down together. Are you in a safe place right now?",
      flagged: "I feel like I can't keep going through this week.",
    },
    {
      id: "esc-3",
      timeAgo: "1 hr ago",
      risk: "MEDIUM",
      anonShort: "c91d...e7a5",
      fullHash: "c91d552e...77a109bc...e7a5",
      alertMeta: "Alert time: Oct 20, 2026, 09:40 AM | Consent: Student confirmed",
      summary: "Elevated academic anxiety and family pressure reported across three consecutive sessions.",
      msg1: "Everyone expects me to top the class and I feel like I'm breaking.",
      msg2: "That is a heavy weight to carry alone. Would you like to talk to someone?",
      flagged: "I feel completely overwhelmed and don't know who to turn to.",
    },
  ];

  let selectedEscalation = null;

  function renderEscalations() {
    escalationsList.innerHTML = "";
    if (kpiOpenAlerts) {
      kpiOpenAlerts.textContent = String(escalations.length);
    }

    escalations.forEach((item) => {
      const card = document.createElement("div");
      card.className = "escalation-card";
      const pillClass = item.risk === "HIGH" ? "risk-high" : "risk-medium";
      card.innerHTML = `
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px;">
          <span style="font-size: 0.75rem; color: var(--text-muted);">${item.timeAgo}</span>
          <span class="risk-pill ${pillClass}">${item.risk}</span>
        </div>
        <div style="font-weight: 700; font-size: 0.9rem;">${item.anonShort}</div>
        <div style="font-size: 0.72rem; color: var(--text-muted);">64-char hash (truncated)</div>
      `;
      card.addEventListener("click", () => openDrawer(item.id));
      escalationsList.appendChild(card);
    });
  }

  function openDrawer(id) {
    const item = escalations.find((e) => e.id === id);
    if (!item || !drawer || !drawerContent) return;
    selectedEscalation = item;

    drawerContent.innerHTML = `
      <div style="font-size: 0.72rem; color: var(--text-muted); margin-top: 6px;">
        Anonymous Student ID (HMAC-SHA256, 64 chars)
      </div>
      <div style="display: flex; justify-content: space-between; align-items: center; margin: 4px 0;">
        <strong style="font-size: 0.95rem;">${item.fullHash}</strong>
        <span class="risk-pill risk-high">${item.risk}</span>
      </div>
      <div style="font-size: 0.72rem; color: var(--text-muted); margin-bottom: 12px;">${item.alertMeta}</div>

      <div class="crisis-alert-box">
        <div style="font-size: 0.7rem; font-weight: 800; margin-bottom: 4px;">AI SUMMARY</div>
        <div style="font-weight: 700; margin-bottom: 4px;">Crisis trigger</div>
        <div>${item.summary}</div>
        <div style="font-size: 0.7rem; opacity: 0.75; margin-top: 6px;">Generated by AI before clinician action.</div>
      </div>

      <div style="font-size: 0.8rem; font-weight: 700; margin-top: 12px;">Chat context snippet</div>
      <div style="font-size: 0.72rem; color: var(--text-muted); margin-bottom: 8px;">Last messages before consent. Labelled as consented.</div>
      <div class="bubble bubble-user" style="max-width: 90%; margin-bottom: 8px;">${item.msg1}</div>
      <div class="bubble bubble-bot" style="max-width: 90%; margin-bottom: 8px;">${item.msg2}</div>
      <div class="flagged-msg-box">
        <div style="font-size: 0.68rem; font-weight: 800; margin-bottom: 3px;">FLAGGED</div>
        <div>${item.flagged}</div>
      </div>
    `;

    drawer.classList.add("open");
  }

  if (btnCloseDrawer && drawer) {
    btnCloseDrawer.addEventListener("click", () => drawer.classList.remove("open"));
  }

  if (btnMarkResolved && archiveModal) {
    btnMarkResolved.addEventListener("click", () => {
      if (!selectedEscalation) return;
      archiveHashPreview.textContent = `ID: ${selectedEscalation.fullHash} | Action is logged against clinician session only.`;
      archiveModal.classList.add("open");
    });
  }

  if (btnCancelArchive && archiveModal) {
    btnCancelArchive.addEventListener("click", () => archiveModal.classList.remove("open"));
  }

  if (btnConfirmArchive && archiveModal) {
    btnConfirmArchive.addEventListener("click", () => {
      if (selectedEscalation) {
        escalations = escalations.filter((e) => e.id !== selectedEscalation.id);
        selectedEscalation = null;
        renderEscalations();
      }
      archiveModal.classList.remove("open");
      if (drawer) drawer.classList.remove("open");
    });
  }

  if (btnOpenFollowupModal && followupModal) {
    btnOpenFollowupModal.addEventListener("click", () => {
      if (!selectedEscalation) return;
      followupAnonBox.innerHTML = `
        <div style="font-size: 0.7rem; color: var(--text-muted);">Anonymous Student ID (HMAC-SHA256)</div>
        <strong>${selectedEscalation.fullHash}</strong>
      `;
      followupModal.classList.add("open");
    });
  }

  if (btnCancelFollowup && followupModal) {
    btnCancelFollowup.addEventListener("click", () => followupModal.classList.remove("open"));
  }

  if (followupForm && followupModal) {
    followupForm.addEventListener("submit", (e) => {
      e.preventDefault();
      alert("Follow-up calendar invite sent to anonymous student inbox.");
      followupModal.classList.remove("open");
    });
  }

  document.querySelectorAll(".counselor-tab-btn[data-ctab]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const tab = btn.getAttribute("data-ctab");
      if (tab === "overview") {
        window.location.href = "dashboard.html";
      } else {
        alert(`Counselor "${tab}" page can be created next.`);
      }
    });
  });

  renderEscalations();
})();

(function initCounselorCalendarAndStudents() {
  // Weekly Calendar page
  const weeklyGrid = document.getElementById("weeklyCalendarGrid");
  if (weeklyGrid) {
    const weekLabel = document.getElementById("weekRangeLabel");
    const btnPrevWeek = document.getElementById("btnPrevWeek");
    const btnNextWeek = document.getElementById("btnNextWeek");
    const modal = document.getElementById("appointmentModal");
    const modalBody = document.getElementById("appointmentModalBody");
    const btnCloseModal = document.getElementById("btnCloseAppointmentModal");
    const btnCancelAppt = document.getElementById("btnCancelAppointment");

    let weekOffset = 0;
    let selectedApptId = null;

    let appointments = [
      { id: "a-1", dayOffset: 1, time: "10:30 AM", anonId: "a7f3...9b2c", topic: "Exam stress & sleep check-in" },
      { id: "a-2", dayOffset: 2, time: "02:00 PM", anonId: "3e8c...41d0", topic: "Follow-up wellness session" },
      { id: "a-3", dayOffset: 4, time: "09:00 AM", anonId: "c91d...e7a5", topic: "Academic anxiety support" },
    ];

    function getMonday(offsetWeeks) {
      const now = new Date();
      const day = now.getDay();
      const diffToMonday = day === 0 ? -6 : 1 - day;
      const monday = new Date(now.getFullYear(), now.getMonth(), now.getDate() + diffToMonday + offsetWeeks * 7);
      monday.setHours(0, 0, 0, 0);
      return monday;
    }

    function renderWeeklyGrid() {
      const monday = getMonday(weekOffset);
      const sunday = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + 6);

      if (weekLabel) {
        weekLabel.textContent = `${monday.toLocaleDateString("en-US", { month: "short", day: "numeric" })} – ${sunday.toLocaleDateString("en-US", { month: "short", day: "numeric", year: "numeric" })}`;
      }

      weeklyGrid.innerHTML = "";
      for (let i = 0; i < 7; i += 1) {
        const colDate = new Date(monday.getFullYear(), monday.getMonth(), monday.getDate() + i);
        const col = document.createElement("div");
        col.style.cssText =
          "border: 1px solid var(--border-color); border-radius: 10px; padding: 10px; min-height: 220px; background: var(--bg-page); display: flex; flex-direction: column; gap: 8px;";

        const header = document.createElement("div");
        header.style.cssText = "font-size: 0.8rem; font-weight: 700; border-bottom: 1px solid var(--border-color); padding-bottom: 6px;";
        header.textContent = colDate.toLocaleDateString("en-US", { weekday: "short", month: "short", day: "numeric" });
        col.appendChild(header);

        const dayItems = weekOffset === 0 ? appointments.filter((a) => a.dayOffset === i) : [];
        if (!dayItems.length) {
          const empty = document.createElement("div");
          empty.style.cssText = "font-size: 0.78rem; color: var(--text-muted);";
          empty.textContent = "No sessions";
          col.appendChild(empty);
        } else {
          dayItems.forEach((appt) => {
            const card = document.createElement("button");
            card.type = "button";
            card.className = "escalation-card";
            card.style.cssText = "width: 100%; text-align: left; margin-bottom: 0;";
            card.innerHTML = `
              <div style="font-size: 0.75rem; font-weight: 700; color: var(--text-muted);">${appt.time}</div>
              <div style="font-size: 0.88rem; font-weight: 700;">${appt.anonId}</div>
              <div style="font-size: 0.76rem; color: var(--text-muted);">${appt.topic}</div>
            `;
            card.addEventListener("click", () => {
              selectedApptId = appt.id;
              if (modalBody) {
                modalBody.innerHTML = `
                  <div><strong>Anonymous ID:</strong> ${appt.anonId}</div>
                  <div><strong>Time:</strong> ${colDate.toLocaleDateString("en-US", { weekday: "long", month: "short", day: "numeric" })} · ${appt.time}</div>
                  <div><strong>Focus:</strong> ${appt.topic}</div>
                `;
              }
              if (modal) modal.classList.add("open");
            });
            col.appendChild(card);
          });
        }

        weeklyGrid.appendChild(col);
      }
    }

    if (btnPrevWeek) {
      btnPrevWeek.addEventListener("click", () => {
        weekOffset -= 1;
        renderWeeklyGrid();
      });
    }
    if (btnNextWeek) {
      btnNextWeek.addEventListener("click", () => {
        weekOffset += 1;
        renderWeeklyGrid();
      });
    }
    if (btnCloseModal && modal) {
      btnCloseModal.addEventListener("click", () => modal.classList.remove("open"));
    }
    if (btnCancelAppt && modal) {
      btnCancelAppt.addEventListener("click", () => {
        if (selectedApptId) {
          appointments = appointments.filter((a) => a.id !== selectedApptId);
          selectedApptId = null;
          renderWeeklyGrid();
        }
        modal.classList.remove("open");
      });
    }

    renderWeeklyGrid();
  }

  // Students Directory page
  const studentsBody = document.getElementById("studentsTableBody");
  if (studentsBody) {
    const searchInput = document.getElementById("studentSearchInput");
    const riskFilter = document.getElementById("studentRiskFilter");
    const drawer = document.getElementById("studentHistoryDrawer");
    const drawerContent = document.getElementById("studentDrawerContent");
    const btnCloseDrawer = document.getElementById("btnCloseStudentDrawer");

    const students = [
      {
        anonId: "a7f3...9b2c",
        risk: "HIGH",
        mood: "1 / 5",
        focus: "Exam burnout & isolation",
        lastCheckin: "4 min ago",
        notes: ["Escalated crisis alert reviewed (Oct 20)", "Follow-up session scheduled"],
      },
      {
        anonId: "3e8c...41d0",
        risk: "HIGH",
        mood: "2 / 5",
        focus: "Sleep disruption & anxiety",
        lastCheckin: "22 min ago",
        notes: ["Late-night check-in pattern noted", "Grounding resources shared"],
      },
      {
        anonId: "c91d...e7a5",
        risk: "MEDIUM",
        mood: "3 / 5",
        focus: "Academic pressure",
        lastCheckin: "1 hr ago",
        notes: ["Steady check-ins across 3 sessions", "Study pacing goal set"],
      },
      {
        anonId: "84b1...2f9e",
        risk: "LOW",
        mood: "4 / 5",
        focus: "Routine wellness",
        lastCheckin: "Yesterday",
        notes: ["Completed weekly mood reflection"],
      },
    ];

    function getRiskBadgeClass(risk) {
      if (risk === "HIGH") return "risk-high";
      if (risk === "MEDIUM") return "risk-medium";
      return "risk-low";
    }

    function renderStudents() {
      const q = (searchInput?.value || "").trim().toLowerCase();
      const riskVal = riskFilter?.value || "ALL";

      const filtered = students.filter((s) => {
        const matchesRisk = riskVal === "ALL" || s.risk === riskVal;
        const matchesQuery =
          !q ||
          s.anonId.toLowerCase().includes(q) ||
          s.focus.toLowerCase().includes(q) ||
          s.risk.toLowerCase().includes(q);
        return matchesRisk && matchesQuery;
      });

      studentsBody.innerHTML = "";
      if (!filtered.length) {
        studentsBody.innerHTML = `<tr><td colspan="5" style="color: var(--text-muted);">No matching student records.</td></tr>`;
        return;
      }

      filtered.forEach((student) => {
        const tr = document.createElement("tr");
        tr.innerHTML = `
          <td><strong>${student.anonId}</strong></td>
          <td><span class="risk-pill ${getRiskBadgeClass(student.risk)}">${student.risk}</span></td>
          <td>${student.mood}</td>
          <td>${student.focus}</td>
          <td>${student.lastCheckin}</td>
        `;
        tr.addEventListener("click", () => {
          if (!drawer || !drawerContent) return;
          drawerContent.innerHTML = `
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
              <strong style="font-size: 1rem;">${student.anonId}</strong>
              <span class="risk-pill ${getRiskBadgeClass(student.risk)}">${student.risk}</span>
            </div>
            <div style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 14px;">
              Latest Mood: <strong>${student.mood}</strong> · Last Check-in: <strong>${student.lastCheckin}</strong>
            </div>
            <div class="privacy-note" style="margin-top: 0;">
              <div style="font-weight: 700; color: var(--text-primary); margin-bottom: 6px;">Recent Activity</div>
              <ul style="padding-left: 18px; display: flex; flex-direction: column; gap: 6px;">
                ${student.notes.map((n) => `<li>${n}</li>`).join("")}
              </ul>
            </div>
          `;
          drawer.classList.add("open");
        });
        studentsBody.appendChild(tr);
      });
    }

    if (searchInput) searchInput.addEventListener("input", renderStudents);
    if (riskFilter) riskFilter.addEventListener("change", renderStudents);
    if (btnCloseDrawer && drawer) {
      btnCloseDrawer.addEventListener("click", () => drawer.classList.remove("open"));
    }

    renderStudents();
  }

  // Counselor tab routing
  document.querySelectorAll(".counselor-tab-btn[data-ctab]").forEach((btn) => {
    btn.addEventListener("click", () => {
      const tab = btn.getAttribute("data-ctab");
      const routes = {
        overview: "dashboard.html",
        calendar: "calendar.php",
        students: "students.php",
        settings: "settings.php",
        help: "help.php",
      };
      if (routes[tab]) {
        window.location.href = routes[tab];
      }
    });
  });
})();

(function initAuthAndChatApi() {
  const API_BASE = "/php/api";
  let cachedCsrfToken = "";

  async function fetchCsrfToken(forceRefresh = false) {
    if (cachedCsrfToken && !forceRefresh) {
      return cachedCsrfToken;
    }

    const res = await fetch(`${API_BASE}/auth/csrf.php`, {
      method: "GET",
      credentials: "include",
    });
    const data = await res.json().catch(() => ({}));
    const token = data?.data?.csrf_token || data?.csrf_token || "";

    if (token) {
      cachedCsrfToken = token;
    }
    return cachedCsrfToken;
  }

  function showBoxMessage(el, text, isError) {
    if (!el) return;
    el.style.display = "block";
    el.textContent = text;
    el.style.background = isError ? "#FEE2E2" : "#DCFCE7";
    el.style.color = isError ? "#991B1B" : "#166534";
  }

  // Login Form -> POST /php/api/auth/login.php
  const loginForm = document.getElementById("loginForm");
  if (loginForm) {
    const authMessage = document.getElementById("authMessage");
    fetchCsrfToken().catch(() => {});

    loginForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const email = document.getElementById("loginEmail").value.trim();
      const password = document.getElementById("loginPassword").value;

      try {
        const csrfToken = await fetchCsrfToken(true);
        const res = await fetch(`${API_BASE}/auth/login.php`, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-Token": csrfToken,
          },
          credentials: "include",
          body: JSON.stringify({ email, password }),
        });
        const data = await res.json().catch(() => ({}));

        if (!res.ok || data.ok === false || data.success === false) {
          showBoxMessage(authMessage, data.message || "Invalid email or password.", true);
          return;
        }

        if (data?.data?.csrf_token) {
          cachedCsrfToken = data.data.csrf_token;
        }

        const user = data?.data?.user || {};
        if (user.display_name) {
          localStorage.setItem("campulse_display_name", user.display_name);
        }

        const role = (user.role || "student").toLowerCase();
        window.location.href =
          role === "counselor" || role === "admin"
            ? "../counselor/dashboard.html"
            : "../student/chat.php";
      } catch {
        showBoxMessage(authMessage, "Unable to reach login API. Check your server.", true);
      }
    });
  }

  // Register Form -> POST /php/api/auth/register.php
  const registerForm = document.getElementById("registerForm");
  if (registerForm) {
    const registerMessage = document.getElementById("registerMessage");
    fetchCsrfToken().catch(() => {});

    registerForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const displayName = (
        document.getElementById("regDisplayName")?.value ||
        document.getElementById("regName")?.value ||
        ""
      ).trim();
      const email = document.getElementById("regEmail").value.trim();
      const password = document.getElementById("regPassword").value;
      const confirmPassword = document.getElementById("regConfirmPassword").value;

      if (password.length < 8) {
        showBoxMessage(registerMessage, "Password must be at least 8 characters long.", true);
        return;
      }

      if (password !== confirmPassword) {
        showBoxMessage(registerMessage, "Passwords do not match.", true);
        return;
      }

      try {
        const csrfToken = await fetchCsrfToken(true);
        const res = await fetch(`${API_BASE}/auth/register.php`, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-Token": csrfToken,
          },
          credentials: "include",
          body: JSON.stringify({
            display_name: displayName,
            email,
            password,
          }),
        });
        const data = await res.json().catch(() => ({}));

        if (!res.ok || data.ok === false || data.success === false) {
          showBoxMessage(registerMessage, data.message || "Registration failed.", true);
          return;
        }

        showBoxMessage(registerMessage, "Account created! Redirecting to sign in...", false);
        setTimeout(() => {
          window.location.href = "login.php";
        }, 900);
      } catch {
        showBoxMessage(registerMessage, "Unable to reach registration API. Check your server.", true);
      }
    });
  }

  // AI Chat -> GET/POST chat/sessions.php, GET chat/messages.php, POST chat/send.php
  const aiChatForm = document.getElementById("aiChatForm");
  const aiChatMessages = document.getElementById("aiChatMessages");
  if (aiChatForm && aiChatMessages) {
    const aiChatInput = document.getElementById("aiChatInput");
    const btnSendAiMessage = document.getElementById("btnSendAiMessage");
    const sessionSelect = document.getElementById("chatSessionSelect");
    const btnNewSession = document.getElementById("btnNewChatSession");

    let currentSessionId = "";

    function appendBubble(text, sender) {
      const div = document.createElement("div");
      div.className = `bubble ${sender === "student" || sender === "user" ? "bubble-user" : "bubble-bot"}`;
      div.textContent = text;
      aiChatMessages.appendChild(div);
      aiChatMessages.scrollTop = aiChatMessages.scrollHeight;
    }

    async function loadSessions() {
      if (!sessionSelect) return;
      try {
        const res = await fetch(`${API_BASE}/chat/sessions.php`, {
          method: "GET",
          credentials: "include",
        });
        const data = await res.json().catch(() => ({}));
        if (!res.ok || data.ok === false) return;

        const sessions = data?.data?.sessions || [];
        sessionSelect.innerHTML = `<option value="">New Session</option>`;
        sessions.forEach((s) => {
          const opt = document.createElement("option");
          opt.value = String(s.id);
          opt.textContent = `Session #${s.id} (${s.status || "active"})`;
          sessionSelect.appendChild(opt);
        });
      } catch {
        // Ignore if not yet authenticated or no sessions exist
      }
    }

    async function loadMessages(sessionId) {
      if (!sessionId) return;
      try {
        const res = await fetch(
          `${API_BASE}/chat/messages.php?session_id=${encodeURIComponent(sessionId)}`,
          {
            method: "GET",
            credentials: "include",
          }
        );
        const data = await res.json().catch(() => ({}));
        if (!res.ok || data.ok === false) return;

        const msgs = data?.data?.messages || [];
        aiChatMessages.innerHTML = "";
        msgs.forEach((m) => {
          appendBubble(m.message || "", m.sender || "assistant");
        });
      } catch {
        // Ignore load error
      }
    }

    async function createBackendSession() {
      const csrfToken = await fetchCsrfToken();
      const res = await fetch(`${API_BASE}/chat/sessions.php`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-Token": csrfToken,
        },
        credentials: "include",
      });
      const data = await res.json().catch(() => ({}));
      if (!res.ok || data.ok === false || !data?.data?.session?.id) {
        throw new Error(data.message || "Could not create chat session.");
      }
      return String(data.data.session.id);
    }

    if (sessionSelect) {
      sessionSelect.addEventListener("change", () => {
        currentSessionId = sessionSelect.value;
        aiChatMessages.innerHTML = "";
        if (currentSessionId) {
          loadMessages(currentSessionId);
        } else {
          appendBubble("Hi! I'm here to listen and help you talk through what's on your mind.", "assistant");
        }
      });
    }

    if (btnNewSession && sessionSelect) {
      btnNewSession.addEventListener("click", async () => {
        try {
          const newId = await createBackendSession();
          await loadSessions();
          currentSessionId = newId;
          sessionSelect.value = newId;
          aiChatMessages.innerHTML = "";
          appendBubble("Started a new chat session. How are you feeling today?", "assistant");
        } catch (err) {
          appendBubble(err.message || "Unable to start a new session.", "assistant");
        }
      });
    }

    aiChatForm.addEventListener("submit", async (e) => {
      e.preventDefault();
      const text = aiChatInput.value.trim();
      if (!text) return;

      appendBubble(text, "student");
      aiChatInput.value = "";
      if (btnSendAiMessage) btnSendAiMessage.disabled = true;

      try {
        if (!currentSessionId) {
          currentSessionId = await createBackendSession();
          await loadSessions();
          if (sessionSelect) sessionSelect.value = currentSessionId;
        }

        const csrfToken = await fetchCsrfToken();
        const res = await fetch(`${API_BASE}/chat/send.php`, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "X-CSRF-Token": csrfToken,
          },
          credentials: "include",
          body: JSON.stringify({
            session_id: Number(currentSessionId),
            message: text,
          }),
        });
        const data = await res.json().catch(() => ({}));

        if (!res.ok || data.ok === false) {
          appendBubble(data.message || "Could not send message.", "assistant");
          return;
        }

        const reply = data?.data?.response || "I'm here with you.";
        appendBubble(reply, "assistant");
      } catch (err) {
        appendBubble(err.message || "Unable to reach the chat API.", "assistant");
      } finally {
        if (btnSendAiMessage) btnSendAiMessage.disabled = false;
      }
    });

    fetchCsrfToken().catch(() => {});
    loadSessions();
  }

  (function initGlobalSignOutAndA11y() {
  const A11Y_KEY = "campulse_accessibility";
  const defaultA11y = {
    highContrast: false,
    largeText: false,
    screenReader: true,
    reduceMotion: false,
  };

  function getSavedA11y() {
    try {
      const raw = localStorage.getItem(A11Y_KEY);
      if (!raw) return { ...defaultA11y };
      return { ...defaultA11y, ...JSON.parse(raw) };
    } catch {
      return { ...defaultA11y };
    }
  }

  function applyScreenReaderHints(enabled) {
    const mainEl = document.querySelector("main");
    const liveRegionId = "campulseSrLiveRegion";
    let liveRegion = document.getElementById(liveRegionId);

    if (enabled) {
      if (mainEl) {
        mainEl.setAttribute("role", "main");
        if (!mainEl.hasAttribute("aria-label")) {
          mainEl.setAttribute("aria-label", document.title || "Main content");
        }
      }
      document.querySelectorAll("button, a, input, select, textarea").forEach((el) => {
        if (!el.hasAttribute("aria-label") && el.getAttribute("title")) {
          el.setAttribute("aria-label", el.getAttribute("title"));
        }
      });
      if (!liveRegion) {
        liveRegion = document.createElement("div");
        liveRegion.id = liveRegionId;
        liveRegion.setAttribute("aria-live", "polite");
        liveRegion.setAttribute("aria-atomic", "true");
        liveRegion.style.position = "sr-only";
        liveRegion.style.cssText =
          "position:fixed;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;";
        document.body.appendChild(liveRegion);
      }
    } else if (liveRegion) {
      liveRegion.remove();
    }
  }

  function applyA11ySettings(settings) {
    document.documentElement.classList.toggle("high-contrast", Boolean(settings.highContrast));
    document.documentElement.classList.toggle("large-text", Boolean(settings.largeText));
    document.documentElement.classList.toggle("reduce-motion", Boolean(settings.reduceMotion));
    document.documentElement.setAttribute("data-screen-reader", settings.screenReader ? "on" : "off");
    applyScreenReaderHints(Boolean(settings.screenReader));
  }

  // Apply on every page immediately
  const initialSettings = getSavedA11y();
  applyA11ySettings(initialSettings);

  // Wire Sign Out button across all pages
  const signOutButtons = document.querySelectorAll("#btnSignOut");
  signOutButtons.forEach((btn) => {
    btn.addEventListener("click", async () => {
      btn.disabled = true;
      try {
        let csrfToken = "";
        try {
          const csrfRes = await fetch("/php/api/auth/csrf.php", {
            method: "GET",
            credentials: "include",
          });
          const csrfData = await csrfRes.json().catch(() => ({}));
          csrfToken = csrfData?.data?.csrf_token || csrfData?.csrf_token || "";
        } catch {
          // Proceed with logout request even if CSRF fetch fails
        }

        await fetch("/php/api/auth/logout.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            ...(csrfToken ? { "X-CSRF-Token": csrfToken } : {}),
          },
          credentials: "include",
        }).catch(() => {});
      } finally {
        localStorage.removeItem("campulse_display_name");
        const loginUrl = window.location.pathname.includes("/public/pages/")
          ? "../auth/login.php"
          : "/public/pages/auth/login.php";

        if (document.documentElement.classList.contains("reduce-motion")) {
          window.location.href = loginUrl;
        } else {
          document.body.classList.remove("page-transition-in");
          document.body.classList.add("page-transition-out");
          setTimeout(() => {
            window.location.href = loginUrl;
          }, 130);
        }
      }
    });
  });

  // Wire Accessibility page controls if present
  const btnSave = document.getElementById("btnSaveAccessibility");
  const toggleContrast = document.getElementById("toggleHighContrast");
  const toggleText = document.getElementById("toggleLargeText");
  const toggleReader = document.getElementById("toggleScreenReader");
  const toggleMotion = document.getElementById("toggleReduceMotion");
  const feedback = document.getElementById("a11ySaveFeedback");

  if (!btnSave || !toggleContrast || !toggleText || !toggleReader || !toggleMotion) return;

  function syncStateLabels() {
    const cLbl = document.getElementById("labelHighContrast");
    const tLbl = document.getElementById("labelLargeText");
    const rLbl = document.getElementById("labelScreenReader");
    const mLbl = document.getElementById("labelReduceMotion");
    if (cLbl) cLbl.textContent = toggleContrast.checked ? "On" : "Off";
    if (tLbl) tLbl.textContent = toggleText.checked ? "On" : "Off";
    if (rLbl) rLbl.textContent = toggleReader.checked ? "On" : "Off";
    if (mLbl) mLbl.textContent = toggleMotion.checked ? "On" : "Off";
  }

  toggleContrast.checked = Boolean(initialSettings.highContrast);
  toggleText.checked = Boolean(initialSettings.largeText);
  toggleReader.checked = Boolean(initialSettings.screenReader);
  toggleMotion.checked = Boolean(initialSettings.reduceMotion);
  syncStateLabels();

  function previewCurrentToggles() {
    syncStateLabels();
    applyA11ySettings({
      highContrast: toggleContrast.checked,
      largeText: toggleText.checked,
      screenReader: toggleReader.checked,
      reduceMotion: toggleMotion.checked,
    });
  }

  [toggleContrast, toggleText, toggleReader, toggleMotion].forEach((input) => {
    input.addEventListener("change", previewCurrentToggles);
  });

  btnSave.addEventListener("click", () => {
    const updated = {
      highContrast: toggleContrast.checked,
      largeText: toggleText.checked,
      screenReader: toggleReader.checked,
      reduceMotion: toggleMotion.checked,
    };
    localStorage.setItem(A11Y_KEY, JSON.stringify(updated));
    applyA11ySettings(updated);
    const liveRegion = document.getElementById("campulseSrLiveRegion");
    if (liveRegion) {
      liveRegion.textContent = "Accessibility preferences saved.";
    }
    if (feedback) {
      feedback.textContent = "Accessibility settings saved.";
    }
  });
})();

(function initCounselorSettingsPage() {
  const form = document.getElementById("counselorSettingsForm");
  if (!form) return;

  const SETTINGS_KEY = "campulse_counselor_settings";
  const startInput = document.getElementById("workStartTime");
  const endInput = document.getElementById("workEndTime");
  const highRiskToggle = document.getElementById("toggleHighRiskAlerts");
  const remindersToggle = document.getElementById("toggleSessionReminders");
  const feedback = document.getElementById("counselorSettingsFeedback");

  try {
    const saved = JSON.parse(localStorage.getItem(SETTINGS_KEY) || "null");
    if (saved) {
      if (startInput && saved.workStart) startInput.value = saved.workStart;
      if (endInput && saved.workEnd) endInput.value = saved.workEnd;
      if (highRiskToggle) highRiskToggle.checked = saved.highRiskAlerts !== false;
      if (remindersToggle) remindersToggle.checked = saved.sessionReminders !== false;
    }
  } catch {
    // Ignore storage parse error
  }

  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const payload = {
      workStart: startInput?.value || "09:00",
      workEnd: endInput?.value || "17:00",
      highRiskAlerts: Boolean(highRiskToggle?.checked),
      sessionReminders: Boolean(remindersToggle?.checked),
    };
    localStorage.setItem(SETTINGS_KEY, JSON.stringify(payload));
    if (feedback) {
      feedback.textContent = "Counselor settings saved.";
    }
  });
})();
})();