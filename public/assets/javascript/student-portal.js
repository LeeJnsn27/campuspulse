(function () {
  "use strict";

  document.body.classList.add("page-transition-in");

  window.addEventListener("pageshow", function () {
    document.body.classList.remove("page-transition-out");
    document.body.classList.add("page-transition-in");
  });

  // ==========================================
  // ACCESSIBILITY PREFERENCES
  // ==========================================

  const PREFERENCES_API = "/php/api/preferences/accessibility.php";

  const preferences = {
    high_contrast: false,
    large_text: false,
    dark_mode: false
  };

  const html = document.documentElement;
  const themeButton = document.getElementById("btnToggleTheme");

  function applyPreferences() {
    html.classList.toggle("high-contrast", preferences.high_contrast);
    html.classList.toggle("large-text", preferences.large_text);

    localStorage.setItem(
      "campulse_high_contrast",
      String(preferences.high_contrast)
    );

    localStorage.setItem(
      "campulse_large_text",
      String(preferences.large_text)
    );

    applyTheme(preferences.dark_mode ? "dark" : "light");
  }

  function applyTheme(theme) {
    html.setAttribute("data-theme", theme);
    localStorage.setItem("campulse_theme", theme);

    if (themeButton) {
      themeButton.innerHTML = theme === "dark" ? "&#9728;" : "&#9789;";
      themeButton.setAttribute(
        "aria-label",
        theme === "dark" ? "Switch to light mode" : "Switch to dark mode"
      );
    }
  }

  function updateAccessibilityLabels() {
    const labels = [
      ["labelHighContrast", preferences.high_contrast],
      ["labelLargeText", preferences.large_text],
      ["labelDarkMode", preferences.dark_mode]
    ];

    labels.forEach(function ([id, enabled]) {
      const label = document.getElementById(id);

      if (label) {
        label.textContent = enabled ? "On" : "Off";
      }
    });
  }

  function updateAccessibilityControls() {
    const highContrast = document.getElementById("toggleHighContrast");
    const largeText = document.getElementById("toggleLargeText");
    const darkMode = document.getElementById("toggleDarkMode");

    if (highContrast) {
      highContrast.checked = preferences.high_contrast;
    }

    if (largeText) {
      largeText.checked = preferences.large_text;
    }

    if (darkMode) {
      darkMode.checked = preferences.dark_mode;
    }

    updateAccessibilityLabels();
  }

  async function getCsrfToken() {
    const response = await fetch("/php/api/auth/csrf.php", {
      method: "GET",
      credentials: "include",
      headers: {
        "Accept": "application/json"
      }
    });

    const result = await response.json();

    if (!response.ok) {
      throw new Error(result.message || "Unable to retrieve security token.");
    }

    const token =
      result?.data?.csrf_token ||
      result?.csrf_token ||
      "";

    if (!token) {
      throw new Error("Security token is missing.");
    }

    return token;
  }

  async function loadAccessibilityPreferences() {
    try {
      const response = await fetch(PREFERENCES_API, {
        method: "GET",
        credentials: "include",
        headers: {
          "Accept": "application/json"
        }
      });

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(
          result.message || "Unable to load accessibility preferences."
        );
      }

      const saved = result.data?.preferences || result.data;

      preferences.high_contrast = saved.high_contrast === true;
      preferences.large_text = saved.large_text === true;
      preferences.dark_mode = saved.dark_mode === true;

      applyPreferences();
      updateAccessibilityControls();

    } catch (error) {
      console.error("Accessibility preferences loading failed:", error);
    }
  }

  async function saveAccessibilityPreferences() {
    const csrfToken = await getCsrfToken();

    const response = await fetch(PREFERENCES_API, {
      method: "PUT",
      credentials: "include",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-Token": csrfToken
      },
      body: JSON.stringify(preferences)
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(
        result.message || "Unable to save accessibility preferences."
      );
    }

    return result;
  }

  const preferencesReady = loadAccessibilityPreferences();

  // ==========================================
  // THEME BUTTON
  // ==========================================

  if (themeButton) {
    themeButton.addEventListener("click", async function () {
      await preferencesReady;

      const previousTheme = preferences.dark_mode;

      preferences.dark_mode = !preferences.dark_mode;

      applyPreferences();
      updateAccessibilityControls();

      try {
        await saveAccessibilityPreferences();
      } catch (error) {
        console.error("Theme preference saving failed:", error);

        preferences.dark_mode = previousTheme;

        applyPreferences();
        updateAccessibilityControls();
      }
    });
  }

  // ==========================================
  // ACCESSIBILITY PAGE CONTROLS
  // ==========================================

  const highContrastToggle = document.getElementById("toggleHighContrast");
  const largeTextToggle = document.getElementById("toggleLargeText");
  const darkModeToggle = document.getElementById("toggleDarkMode");

  const saveAccessibilityButton =
    document.getElementById("btnSaveAccessibility");

  const accessibilityFeedback =
    document.getElementById("a11ySaveFeedback");

  function syncPreferenceControls(changedToggle) {
    if (changedToggle === highContrastToggle) {
      preferences.high_contrast = highContrastToggle.checked;
    }

    if (changedToggle === largeTextToggle) {
      preferences.large_text = largeTextToggle.checked;
    }

    if (changedToggle === darkModeToggle) {
      preferences.dark_mode = darkModeToggle.checked;
    }

    // Apply visual changes immediately.
    html.classList.toggle("high-contrast", preferences.high_contrast);
    html.classList.toggle("large-text", preferences.large_text);

    applyTheme(preferences.dark_mode ? "dark" : "light");

    // Update On/Off labels.
    updateAccessibilityLabels();
  }

  [highContrastToggle, largeTextToggle, darkModeToggle]
    .filter(Boolean)
    .forEach(function (toggle) {
      toggle.addEventListener("change", function () {
        syncPreferenceControls(toggle);
      });
    });

  if (saveAccessibilityButton) {
    saveAccessibilityButton.addEventListener("click", async function () {
      await preferencesReady;

      saveAccessibilityButton.disabled = true;

      if (accessibilityFeedback) {
        accessibilityFeedback.textContent = "Saving preferences...";
      }

      try {
        await saveAccessibilityPreferences();

        if (accessibilityFeedback) {
          accessibilityFeedback.textContent =
            "Accessibility preferences saved to your account.";
        }

      } catch (error) {
        console.error("Accessibility preference saving failed:", error);

        if (accessibilityFeedback) {
          accessibilityFeedback.textContent =
            "Unable to save preferences. Please try again.";
        }

      } finally {
        saveAccessibilityButton.disabled = false;
      }
    });
  }

  // ==========================================
  // SIDEBAR COLLAPSE
  // ==========================================

  const sidebar = document.getElementById("sidebar");
  const collapseButton = document.getElementById("btnCollapseSidebar");
  const SIDEBAR_KEY = "campulse_sidebar_collapsed";

  if (sidebar) {
    const isCollapsed = localStorage.getItem(SIDEBAR_KEY) === "true";

    sidebar.classList.toggle("collapsed", isCollapsed);
  }

  if (sidebar && collapseButton) {
    collapseButton.addEventListener("click", function () {
      const collapsed = sidebar.classList.toggle("collapsed");
      localStorage.setItem(SIDEBAR_KEY, String(collapsed));
    });
  }

  // ==========================================
  // SIDEBAR NAVIGATION
  // ==========================================

  const routes = {
    chat: "chat.php",
    mood: "mood-tracker.php",
    book: "book-counselor.php",
    schedule: "schedule.php",
    preferences: "preferences.php",
    faqs: "faqs.php",
    accessibility: "accessibility.php"
  };

  const currentPage = window.location.pathname.split("/").pop();

  const pageKeys = {
    "chat.php": "chat",
    "mood-tracker.php": "mood",
    "book-counselor.php": "book",
    "schedule.php": "schedule",
    "preferences.php": "preferences",
    "faqs.php": "faqs",
    "accessibility.php": "accessibility"
  };

  document.querySelectorAll(".nav-item-btn[data-nav]").forEach(function (button) {
    const page = button.dataset.nav;

    button.classList.toggle(
      "active",
      pageKeys[currentPage] === page
    );

    button.addEventListener("click", function () {
      const destination = routes[page];

      if (!destination || pageKeys[currentPage] === page) {
        return;
      }

      const prefersReduced = document.documentElement.classList.contains("reduce-motion");
      if (prefersReduced) {
        window.location.href = destination;
        return;
      }

      document.body.classList.remove("page-transition-in");
      document.body.classList.add("page-transition-out");
      setTimeout(function () {
        window.location.href = destination;
      }, 130);
    });
  });

  // ==========================================
  // AUTHENTICATED USER INFORMATION
  // ==========================================

  async function loadSidebarUser() {
    const displayName = document.getElementById("sidebarDisplayName");
    const email = document.getElementById("sidebarEmail");

    if (!displayName || !email) return;

    try {
      const response = await fetch("/php/api/auth/me.php", {
        method: "GET",
        credentials: "include",
        headers: {
          "Accept": "application/json"
        }
      });

      const result = await response.json();

      if (!response.ok || !result.success || !result.data?.user) {
        throw new Error(
          result.message || "Unable to retrieve account information."
        );
      }

      const user = result.data.user;
      const name = user.display_name || "Student";

      displayName.textContent = name;
      email.textContent = user.email || "";

      const avatar = document.getElementById("sidebarAvatar");

      if (avatar) {
        const initial = name.trim().charAt(0).toUpperCase();
        avatar.textContent = initial;

        const colors = [
          "#E57373", "#F06292", "#BA68C8", "#9575CD",
          "#7986CB", "#64B5F6", "#4FC3F7", "#4DB6AC",
          "#81C784", "#AED581", "#DCE775", "#FFD54F",
          "#FFB74D", "#FF8A65", "#A1887F", "#90A4AE"
        ];

        const colorIndex = initial.charCodeAt(0) % colors.length;
        avatar.style.backgroundColor = colors[colorIndex];
      }

    } catch (error) {
      console.error("Sidebar user loading failed:", error);

      displayName.textContent = "Account unavailable";
      email.textContent = "";
    }
  }

  loadSidebarUser();

  // ==========================================
  // SIGN OUT
  // ==========================================

  const signOutButton = document.getElementById("btnSignOut");

  if (signOutButton) {
    signOutButton.addEventListener("click", async function () {
      signOutButton.disabled = true;

      try {
        const csrfResponse = await fetch("/php/api/auth/csrf.php", {
          method: "GET",
          credentials: "include"
        });

        const csrfData = await csrfResponse.json();

        const csrfToken =
          csrfData?.data?.csrf_token ||
          csrfData?.csrf_token ||
          "";

        await fetch("/php/api/auth/logout.php", {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            ...(csrfToken ? { "X-CSRF-Token": csrfToken } : {})
          },
          credentials: "include"
        });

      } catch (error) {
        console.error("Sign-out request failed:", error);

      } finally {
        localStorage.removeItem("campulse_display_name");
        window.location.href = "/public/pages/auth/login.php";
      }
    });
  }

})();