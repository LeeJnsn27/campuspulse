
(function () {
  "use strict";

  // ============================================================
  // CONFIGURATION
  // ============================================================

  const API = {
    appointments: "../../../php/api/appointments/student-list.php",
    cancel: "../../../php/api/appointments/cancel.php",
    csrf: "../../../php/api/auth/csrf.php"
  };

  const PAGE_SIZE = 5;

  const sessionsContainer = document.getElementById("sessionsContainer");
  const schedulePagination = document.getElementById("schedulePagination");
  const btnBookNewSession = document.getElementById("btnBookNewSession");

  const tabCurrent = document.getElementById("tabCurrent");
  const tabHistory = document.getElementById("tabHistory");

  if (!sessionsContainer || !schedulePagination || !tabCurrent || !tabHistory) {
    return;
  }

  let csrfToken = null;
  let isLoading = false;

  let currentAppointments = [];
  let historyAppointments = [];

  let activeTab = "current";
  let currentPage = 1;
  let historyPage = 1;

  // ============================================================
  // API HELPERS
  // ============================================================

  async function apiRequest(url, options = {}) {
    const response = await fetch(url, {
      credentials: "same-origin",
      ...options,
      headers: {
        Accept: "application/json",
        ...(options.body ? { "Content-Type": "application/json" } : {}),
        ...(options.headers || {})
      }
    });

    let result;

    try {
      result = await response.json();
    } catch {
      throw new Error("The server returned an invalid response.");
    }

    if (!response.ok || !result.success) {
      throw new Error(result.message || "The request could not be completed.");
    }

    return result;
  }

  async function getCsrfToken() {
    if (csrfToken) return csrfToken;

    const result = await apiRequest(API.csrf);
    csrfToken = result.data.csrf_token;

    if (!csrfToken) {
      throw new Error("Unable to retrieve the security token.");
    }

    return csrfToken;
  }

  // ============================================================
  // DATE HELPERS
  // ============================================================

  function formatDate(value) {
    return new Date(value).toLocaleDateString("en-US", {
      weekday: "long",
      month: "long",
      day: "numeric",
      year: "numeric"
    });
  }

  function formatTime(value) {
    return new Date(value).toLocaleTimeString("en-US", {
      hour: "numeric",
      minute: "2-digit",
      hour12: true
    });
  }

  function formatStatus(status) {
    return String(status || "unknown")
      .replace(/_/g, " ")
      .replace(/\b\w/g, (character) => character.toUpperCase());
  }

  function isUpcoming(appointment) {
    return (
      new Date(appointment.starts_at).getTime() > Date.now() &&
      ["pending", "approved"].includes(appointment.status)
    );
  }

  // ============================================================
  // UI HELPERS
  // ============================================================

  function showMessage(message, className = "") {
    sessionsContainer.replaceChildren();

    const messageElement = document.createElement("div");
    messageElement.className = `schedule-message ${className}`;
    messageElement.textContent = message;

    sessionsContainer.appendChild(messageElement);

    renderPagination([], 1);
  }

  function createInfo(label, value) {
    const wrapper = document.createElement("div");
    wrapper.className = "session-info";

    const heading = document.createElement("span");
    heading.className = "session-info-label";
    heading.textContent = label;

    const content = document.createElement("strong");
    content.className = "session-info-value";
    content.textContent = value || "Not available";

    wrapper.append(heading, content);

    return wrapper;
  }

  // ============================================================
  // APPOINTMENT CARD
  // ============================================================

  function createAppointmentCard(appointment) {
    const card = document.createElement("article");
    card.className = "session-card";

    const date = new Date(appointment.starts_at);

    const dateBadge = document.createElement("div");
    dateBadge.className = "date-badge";

    const month = document.createElement("span");
    month.textContent = date.toLocaleDateString("en-US", {
      month: "short"
    }).toUpperCase();

    const day = document.createElement("span");
    day.textContent = String(date.getDate()).padStart(2, "0");

    dateBadge.append(month, day);

    const details = document.createElement("div");
    details.className = "session-details";

    const dateInfo = createInfo(
      "DATE",
      formatDate(appointment.starts_at)
    );

    const timeInfo = createInfo(
      "TIME",
      `${formatTime(appointment.starts_at)} – ${formatTime(appointment.ends_at)}`
    );

    const counselorInfo = createInfo(
      "COUNSELOR",
      appointment.counselor_name || "Counselor unavailable"
    );

    details.append(dateInfo, timeInfo, counselorInfo);

    const actions = document.createElement("div");
    actions.className = "session-actions";

    const status = document.createElement("span");
    status.className = `session-status status-${appointment.status}`;
    status.textContent = formatStatus(appointment.status);

    actions.appendChild(status);

    if (isUpcoming(appointment)) {
      const cancelButton = document.createElement("button");

      cancelButton.type = "button";
      cancelButton.className = "btn btn-cancel-session";
      cancelButton.textContent = "Cancel session";

      cancelButton.addEventListener("click", () => {
        cancelAppointment(appointment.id, cancelButton);
      });

      actions.appendChild(cancelButton);
    }

    card.append(dateBadge, details, actions);

    return card;
  }

  // ============================================================
  // TAB SWITCHING
  // ============================================================

  function switchTab(tab) {
    activeTab = tab;

    tabCurrent.classList.toggle("active", tab === "current");
    tabHistory.classList.toggle("active", tab === "history");

    tabCurrent.setAttribute("aria-selected", String(tab === "current"));
    tabHistory.setAttribute("aria-selected", String(tab === "history"));

    sessionsContainer.setAttribute(
      "aria-labelledby",
      tab === "current" ? "tabCurrent" : "tabHistory"
    );

    renderAppointments();
  }

  // ============================================================
  // PAGINATION
  // ============================================================

  function renderPagination(appointments, page) {
    schedulePagination.replaceChildren();

    const totalPages = Math.max(
      1,
      Math.ceil(appointments.length / PAGE_SIZE)
    );

    const previousButton = document.createElement("button");
    previousButton.type = "button";
    previousButton.className = "btn schedule-page-button";
    previousButton.textContent = "Previous";
    previousButton.disabled = page <= 1;

    previousButton.addEventListener("click", function () {
      if (activeTab === "current" && currentPage > 1) {
        currentPage--;
      } else if (activeTab === "history" && historyPage > 1) {
        historyPage--;
      }

      renderAppointments();
    });

    const pageLabel = document.createElement("span");
    pageLabel.className = "schedule-page-label";
    pageLabel.textContent = `Page ${page} of ${totalPages}`;

    const nextButton = document.createElement("button");
    nextButton.type = "button";
    nextButton.className = "btn schedule-page-button";
    nextButton.textContent = "Next";
    nextButton.disabled = page >= totalPages;

    nextButton.addEventListener("click", function () {
      if (activeTab === "current" && currentPage < totalPages) {
        currentPage++;
      } else if (activeTab === "history" && historyPage < totalPages) {
        historyPage++;
      }

      renderAppointments();
    });

    schedulePagination.append(
      previousButton,
      pageLabel,
      nextButton
    );
  }

  // ============================================================
  // RENDER APPOINTMENTS
  // ============================================================

  function renderAppointments() {
    const appointments =
      activeTab === "current"
        ? currentAppointments
        : historyAppointments;

    let page =
      activeTab === "current"
        ? currentPage
        : historyPage;

    const totalPages = Math.max(
      1,
      Math.ceil(appointments.length / PAGE_SIZE)
    );

    // Keep the page valid if appointments were removed.
    page = Math.min(Math.max(page, 1), totalPages);

    if (activeTab === "current") {
      currentPage = page;
    } else {
      historyPage = page;
    }

    sessionsContainer.replaceChildren();

    if (!appointments.length) {
      const message =
        activeTab === "current"
          ? "You have no upcoming sessions."
          : "You don't have any appointment history yet.";

      const emptyMessage = document.createElement("div");
      emptyMessage.className = "schedule-message";
      emptyMessage.textContent = message;

      sessionsContainer.appendChild(emptyMessage);

      renderPagination([], 1);
      return;
    }

    const startIndex = (page - 1) * PAGE_SIZE;

    const visibleAppointments = appointments.slice(
      startIndex,
      startIndex + PAGE_SIZE
    );

    visibleAppointments.forEach(function (appointment) {
      sessionsContainer.appendChild(
        createAppointmentCard(appointment)
      );
    });

    renderPagination(appointments, page);
  }

  function categorizeAppointments(appointments) {
    currentAppointments = appointments
      .filter(isUpcoming)
      .sort((a, b) => {
        return new Date(a.starts_at) - new Date(b.starts_at);
      });

    historyAppointments = appointments
      .filter((appointment) => !isUpcoming(appointment))
      .sort((a, b) => {
        return new Date(b.starts_at) - new Date(a.starts_at);
      });

    currentPage = 1;
    historyPage = 1;

    renderAppointments();
  }

  // ============================================================
  // LOAD APPOINTMENTS
  // ============================================================

  async function loadAppointments() {
    if (isLoading) return;

    isLoading = true;
    showMessage("Loading your appointments...", "loading-state");

    try {
      const result = await apiRequest(API.appointments);

      categorizeAppointments(
        result.data.appointments || []
      );

    } catch (error) {
      console.error("Schedule loading error:", error);
      showMessage(error.message, "error-state");

    } finally {
      isLoading = false;
    }
  }

  // ============================================================
  // CANCEL APPOINTMENT
  // ============================================================

  async function cancelAppointment(appointmentId, button) {
    const confirmed = window.confirm(
      "Are you sure you want to cancel this counseling session?"
    );

    if (!confirmed) return;

    button.disabled = true;
    button.textContent = "Cancelling...";

    try {
      const token = await getCsrfToken();

      await apiRequest(API.cancel, {
        method: "POST",
        headers: {
          "X-CSRF-Token": token
        },
        body: JSON.stringify({
          appointment_id: appointmentId
        })
      });

      await loadAppointments();

    } catch (error) {
      console.error("Appointment cancellation error:", error);
      alert(error.message);

      button.disabled = false;
      button.textContent = "Cancel session";
    }
  }

  // ============================================================
  // NAVIGATION
  // ============================================================

  if (btnBookNewSession) {
    btnBookNewSession.addEventListener("click", () => {
      window.location.href = "book-counselor.php";
    });
  }

  tabCurrent.addEventListener("click", function () {
    switchTab("current");
  });

  tabHistory.addEventListener("click", function () {
    switchTab("history");
  });

  // ============================================================
  // INITIALIZATION
  // ============================================================

  loadAppointments();

})();
