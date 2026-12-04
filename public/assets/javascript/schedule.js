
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

  const sessionsContainer = document.getElementById("sessionsContainer");
  const btnBookNewSession = document.getElementById("btnBookNewSession");

  if (!sessionsContainer) return;

  let csrfToken = null;
  let isLoading = false;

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
    sessionsContainer.innerHTML = "";

    const messageElement = document.createElement("div");
    messageElement.className = `schedule-message ${className}`;
    messageElement.textContent = message;

    sessionsContainer.appendChild(messageElement);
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

    const dateInfo = createInfo("DATE", formatDate(appointment.starts_at));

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
  // RENDER APPOINTMENTS
  // ============================================================

  function renderAppointments(appointments) {
    sessionsContainer.innerHTML = "";

    const upcoming = appointments
      .filter(isUpcoming)
      .sort((a, b) => {
        return new Date(a.starts_at) - new Date(b.starts_at);
      });

    const otherAppointments = appointments
      .filter((appointment) => !isUpcoming(appointment))
      .sort((a, b) => {
        return new Date(b.starts_at) - new Date(a.starts_at);
      });

    if (!appointments.length) {
      showMessage("You don't have any appointments yet.");
      return;
    }

    if (upcoming.length) {
      const heading = document.createElement("h2");
      heading.className = "schedule-section-title";
      heading.textContent = "Upcoming sessions";

      sessionsContainer.appendChild(heading);

      upcoming.forEach((appointment) => {
        sessionsContainer.appendChild(createAppointmentCard(appointment));
      });
    } else {
      const message = document.createElement("p");
      message.className = "schedule-section-message";
      message.textContent = "You have no upcoming sessions.";

      sessionsContainer.appendChild(message);
    }

    if (otherAppointments.length) {
      const heading = document.createElement("h2");
      heading.className = "schedule-section-title schedule-history-title";
      heading.textContent = "Previous and processed sessions";

      sessionsContainer.appendChild(heading);

      otherAppointments.forEach((appointment) => {
        sessionsContainer.appendChild(createAppointmentCard(appointment));
      });
    }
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
      renderAppointments(result.data.appointments || []);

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

  // ============================================================
  // INITIALIZATION
  // ============================================================

  loadAppointments();

})();
