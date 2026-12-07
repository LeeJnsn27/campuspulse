
(() => {
  "use strict";

  const API = "/php/api";

  // THEME
  const THEME_KEY = "campulse_theme";
  const btnToggleTheme = document.getElementById("btnToggleTheme");

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-theme", theme);
    localStorage.setItem(THEME_KEY, theme);

    if (btnToggleTheme) {
      btnToggleTheme.innerHTML = theme === "dark" ? "&#9728;" : "&#9789;";
    }
  }

  // Restore the previously selected theme.
  const savedTheme = localStorage.getItem(THEME_KEY) || "light";
  applyTheme(savedTheme);

  // Toggle theme.
  if (btnToggleTheme) {
    btnToggleTheme.addEventListener("click", () => {
      const currentTheme =
        document.documentElement.getAttribute("data-theme");

      applyTheme(currentTheme === "dark" ? "light" : "dark");
    });
  }

  async function getCsrfToken() {
    const response = await fetch(`${API}/auth/csrf.php`, {
      method: "GET",
      credentials: "include",
    });

    const result = await response.json();

    if (!response.ok || result.success !== true) {
      throw new Error(result.message || "Unable to initialize security token.");
    }

    return result.data.csrf_token;
  }

  async function apiRequest(endpoint, payload, csrfToken) {
    const response = await fetch(`${API}/auth/${endpoint}.php`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-Token": csrfToken,
      },
      credentials: "include",
      body: JSON.stringify(payload),
    });

    const result = await response.json().catch(() => ({}));

    if (!response.ok || result.success !== true) {
      throw new Error(result.message || "The request could not be completed.");
    }

    return result;
  }

  function showMessage(element, message, isError = false) {
    if (!element) return;

    element.style.display = "block";
    element.textContent = message;
    element.style.background = isError ? "#FEE2E2" : "#DCFCE7";
    element.style.color = isError ? "#991B1B" : "#166534";
  }

  // LOGIN
  const loginForm = document.getElementById("loginForm");

  if (loginForm) {
    const message = document.getElementById("authMessage");
    const submitButton = document.getElementById("btnLoginSubmit");

    loginForm.addEventListener("submit", async (event) => {
      event.preventDefault();

      const email = document.getElementById("loginEmail").value.trim();
      const password = document.getElementById("loginPassword").value;

      if (!email || !password) {
        showMessage(message, "Please enter your email and password.", true);
        return;
      }

      if (submitButton) submitButton.disabled = true;

      try {
        const csrfToken = await getCsrfToken();

        const result = await apiRequest(
          "login",
          { email, password },
          csrfToken
        );

        const user = result.data.user;

        if (user.role === "admin") {
          window.location.href = "../admin/dashboard.php";
        } else if (user.role === "counselor") {
          window.location.href = "../counselor/dashboard.php";
        } else {
          window.location.href = "../student/chat.php";
        }
      } catch (error) {
        showMessage(message, error.message, true);
      } finally {
        if (submitButton) submitButton.disabled = false;
      }
    });
  }

  // REGISTRATION
  const registerForm = document.getElementById("registerForm");

  if (registerForm) {
    const message = document.getElementById("registerMessage");
    const submitButton = registerForm.querySelector('button[type="submit"]');

    registerForm.addEventListener("submit", async (event) => {
      event.preventDefault();

      const displayName = document.getElementById("regName").value.trim();
      const email = document.getElementById("regEmail").value.trim();
      const password = document.getElementById("regPassword").value;
      const confirmPassword =
        document.getElementById("regConfirmPassword").value;

      if (!displayName || !email || !password || !confirmPassword) {
        showMessage(message, "Please complete all fields.", true);
        return;
      }

      if (password.length < 8) {
        showMessage(
          message,
          "Password must be at least 8 characters long.",
          true
        );
        return;
      }

      if (password !== confirmPassword) {
        showMessage(message, "Passwords do not match.", true);
        return;
      }

      if (submitButton) submitButton.disabled = true;

      try {
        const csrfToken = await getCsrfToken();

        await apiRequest(
          "register",
          {
            display_name: displayName,
            email,
            password,
          },
          csrfToken
        );

        showMessage(
          message,
          "Account created successfully. Redirecting to login..."
        );

        setTimeout(() => {
          window.location.href = "login.php";
        }, 1000);
      } catch (error) {
        showMessage(message, error.message, true);
      } finally {
        if (submitButton) submitButton.disabled = false;
      }
    });
  }
})();
