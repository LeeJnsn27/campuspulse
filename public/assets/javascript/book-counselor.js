
(function () {
  "use strict";

  // ============================================================
  // CONFIGURATION
  // ============================================================

  const API = {
    counselors: "../../../php/api/appointments/counselors.php",
    availability: "../../../php/api/appointments/availability.php",
    calendarDates: "../../../php/api/appointments/calendar-dates.php",
    create: "../../../php/api/appointments/create.php",
    csrf: "../../../php/api/auth/csrf.php"
  };

  const SLOT_DURATION_MINUTES = 60;

  // ============================================================
  // PAGE ELEMENTS
  // ============================================================

  const calendarGrid = document.getElementById("calendarGrid");
  const timeSlotsGrid = document.getElementById("timeSlotsGrid");
  const counselorSelect = document.getElementById("counselorSelect");

  if (!calendarGrid || !timeSlotsGrid || !counselorSelect) {
    console.error("Booking page is missing a required element.");
    return;
  }

  const monthLabel = document.getElementById("calendarMonthLabel");
  const btnPrevMonth = document.getElementById("btnPrevMonth");
  const btnNextMonth = document.getElementById("btnNextMonth");
  const selectedDateSubtitle = document.getElementById("selectedDateSubtitle");
  const summaryDate = document.getElementById("summaryDate");
  const summaryTime = document.getElementById("summaryTime");
  const summaryCounselor = document.getElementById("summaryCounselor");
  const btnConfirmBooking = document.getElementById("btnConfirmBooking");
  const bookingConfirmedModal = document.getElementById("bookingConfirmedModal");
  const confirmedDetails = document.getElementById("confirmedDetails");
  const btnBackToSchedule = document.getElementById("btnBackToSchedule");

  // ============================================================
  // STATE
  // ============================================================

  const today = startOfDay(new Date());

  let currentMonth = new Date(today.getFullYear(), today.getMonth(), 1);
  let selectedDate = null;
  let selectedCounselor = null;
  let selectedSlot = null;
  let counselors = [];
  let csrfToken = null;

  let isLoadingCounselors = false;
  let isLoadingSlots = false;
  let isBooking = false;
  let isLoadingCalendarDates = false;

  let calendarDates = new Set();

  let counselorRequestId = 0;
  let availabilityRequestId = 0;
  let calendarDatesRequestId = 0;

  // ============================================================
  // DATE HELPERS
  // ============================================================

  function startOfDay(date) {
    return new Date(
      date.getFullYear(),
      date.getMonth(),
      date.getDate()
    );
  }

  function dateKey(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}`;
  }

  function formatFullDate(date) {
    return date.toLocaleDateString("en-US", {
      weekday: "long",
      month: "long",
      day: "numeric",
      year: "numeric"
    });
  }

  function formatMonth(date) {
    return date.toLocaleDateString("en-US", {
      month: "long",
      year: "numeric"
    });
  }

  function formatTime(date) {
    return date.toLocaleTimeString("en-US", {
      hour: "numeric",
      minute: "2-digit",
      hour12: true
    });
  }

  function toISODateTime(date) {
    return date.toISOString();
  }

  function toLocalISODateTime(date) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, "0");
    const day = String(date.getDate()).padStart(2, "0");

    return `${year}-${month}-${day}T00:00:00+08:00`;
  }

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
      throw new Error(
        result.message || "The request could not be completed."
      );
    }

    return result;
  }

  async function getCsrfToken() {
    if (csrfToken) {
      return csrfToken;
    }

    const result = await apiRequest(API.csrf);

    csrfToken = result.data.csrf_token;

    if (!csrfToken) {
      throw new Error("Unable to retrieve the security token.");
    }

    return csrfToken;
  }

  // ============================================================
  // LOAD CALENDAR SCHEDULE DATES
  // ============================================================

  async function loadCalendarDates() {
    const requestId = ++calendarDatesRequestId;

    isLoadingCalendarDates = true;
    calendarDates.clear();

    renderCalendar();

    const start = new Date(
      currentMonth.getFullYear(),
      currentMonth.getMonth(),
      1
    );

    const end = new Date(
      currentMonth.getFullYear(),
      currentMonth.getMonth() + 1,
      1
    );

    const params = new URLSearchParams({
      start: dateKey(start),
      end: dateKey(end)
    });

    try {
      const result = await apiRequest(
        `${API.calendarDates}?${params.toString()}`
      );

      if (requestId !== calendarDatesRequestId) {
        return;
      }

      calendarDates = new Set(
        result.data.available_dates || []
      );

    } catch (error) {
      if (requestId !== calendarDatesRequestId) {
        return;
      }

      console.error("Calendar dates loading error:", error);
      calendarDates.clear();

    } finally {
      if (requestId === calendarDatesRequestId) {
        isLoadingCalendarDates = false;
        renderCalendar();
      }
    }
  }

  // ============================================================
  // COUNSELOR SELECTION
  // ============================================================

  function resetCounselorSelect(message) {
    counselorSelect.innerHTML = "";

    const option = document.createElement("option");
    option.value = "";
    option.textContent = message;

    counselorSelect.appendChild(option);
    counselorSelect.value = "";
    counselorSelect.disabled = true;
  }

  async function loadCounselors() {
    if (!selectedDate) {
      return;
    }

    const requestId = ++counselorRequestId;

    isLoadingCounselors = true;
    isLoadingSlots = false;

    selectedCounselor = null;
    selectedSlot = null;
    counselors = [];

    availabilityRequestId++;

    resetCounselorSelect("Loading counselors...");

    renderTimeSlots();
    updateBookingSummary();

    try {
      const params = new URLSearchParams({
        date: dateKey(selectedDate)
      });

      const result = await apiRequest(
        `${API.counselors}?${params.toString()}`
      );

      if (requestId !== counselorRequestId) {
        return;
      }

      counselors = result.data.counselors || [];

      if (!counselors.length) {
        resetCounselorSelect("No counselors scheduled for this date.");
        return;
      }

      // Placeholder is displayed by default but hidden from the dropdown list.
      counselorSelect.innerHTML = `
        <option value="" disabled selected hidden>Choose a counselor</option>
      `;

      counselors.forEach((counselor) => {
        const option = document.createElement("option");

        option.value = counselor.id;
        option.textContent = counselor.specialization
          ? `${counselor.display_name} — ${counselor.specialization}`
          : counselor.display_name;

        counselorSelect.appendChild(option);
      });

      // Explicitly keep the placeholder selected.
      // The first counselor will not be automatically selected.
      counselorSelect.value = "";
      counselorSelect.disabled = false;

    } catch (error) {
      if (requestId !== counselorRequestId) {
        return;
      }

      resetCounselorSelect("Unable to load counselors");
      timeSlotsGrid.textContent = error.message;
      timeSlotsGrid.className = "error-state";

      console.error("Counselor loading error:", error);

    } finally {
      if (requestId === counselorRequestId) {
        isLoadingCounselors = false;
        updateBookingSummary();
      }
    }
  }

  async function selectCounselor(counselorId) {
    selectedCounselor = counselors.find(
      (counselor) => String(counselor.id) === String(counselorId)
    ) || null;

    selectedSlot = null;

    if (!selectedCounselor) {
      availabilityRequestId++;
      isLoadingSlots = false;
      renderTimeSlots();
      updateBookingSummary();
      return;
    }

    await loadCounselorAvailability();
  }

  // ============================================================
  // LOAD SELECTED COUNSELOR'S AVAILABILITY
  // ============================================================

  async function loadCounselorAvailability() {
    if (!selectedDate || !selectedCounselor) {
      return;
    }

    const requestId = ++availabilityRequestId;

    isLoadingSlots = true;
    selectedSlot = null;

    renderTimeSlots();
    updateBookingSummary();

    let availableSlots = null;

    try {
      const rangeStart = startOfDay(selectedDate);
      const rangeEnd = new Date(rangeStart);
      rangeEnd.setDate(rangeEnd.getDate() + 1);

      const params = new URLSearchParams({
        counselor_id: selectedCounselor.id,
        start: toLocalISODateTime(rangeStart),
        end: toLocalISODateTime(rangeEnd)
      });

      const result = await apiRequest(
        `${API.availability}?${params.toString()}`
      );

      if (requestId !== availabilityRequestId) {
        return;
      }

      const workingPeriods = result.data.working_periods || [];
      const busyPeriods = result.data.busy_periods || [];

      availableSlots = generateAvailableSlots(
        workingPeriods,
        busyPeriods
      );

    } catch (error) {
      if (requestId !== availabilityRequestId) {
        return;
      }

      timeSlotsGrid.textContent = error.message;
      timeSlotsGrid.className = "error-state";

      console.error("Availability loading error:", error);

    } finally {
      if (requestId === availabilityRequestId) {
        isLoadingSlots = false;

        if (availableSlots !== null) {
          renderTimeSlots(availableSlots);
        }

        updateBookingSummary();
      }
    }
  }

  // ============================================================
  // GENERATE AVAILABLE TIME SLOTS
  // ============================================================

  function generateAvailableSlots(workingPeriods, busyPeriods) {
    const duration = SLOT_DURATION_MINUTES * 60 * 1000;

    const busyRanges = busyPeriods.map((period) => ({
      start: new Date(period.start).getTime(),
      end: new Date(period.end).getTime()
    }));

    const slots = [];

    workingPeriods.forEach((period) => {
      const periodStart = new Date(period.start).getTime();
      const periodEnd = new Date(period.end).getTime();

      for (
        let slotStart = periodStart;
        slotStart + duration <= periodEnd;
        slotStart += duration
      ) {
        const slotEnd = slotStart + duration;

        if (slotStart <= Date.now()) {
          continue;
        }

        const overlaps = busyRanges.some((busy) => {
          return slotStart < busy.end && slotEnd > busy.start;
        });

        if (overlaps) {
          continue;
        }

        slots.push({
          start: new Date(slotStart),
          end: new Date(slotEnd)
        });
      }
    });

    return slots.sort((a, b) => a.start - b.start);
  }

  // ============================================================
  // CALENDAR RENDERING
  // ============================================================

  function renderCalendar() {
    calendarGrid.innerHTML = "";

    if (monthLabel) {
      monthLabel.textContent = formatMonth(currentMonth);
    }

    const weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];

    weekdays.forEach((day) => {
      const label = document.createElement("div");
      label.className = "calendar-day-label";
      label.textContent = day;
      calendarGrid.appendChild(label);
    });

    const firstDay = new Date(
      currentMonth.getFullYear(),
      currentMonth.getMonth(),
      1
    );

    const daysInMonth = new Date(
      currentMonth.getFullYear(),
      currentMonth.getMonth() + 1,
      0
    ).getDate();

    for (let i = 0; i < firstDay.getDay(); i++) {
      const empty = document.createElement("div");
      empty.className = "calendar-empty";
      calendarGrid.appendChild(empty);
    }

    for (let day = 1; day <= daysInMonth; day++) {
      const date = new Date(
        currentMonth.getFullYear(),
        currentMonth.getMonth(),
        day
      );

      const isPast = date < today;
      const hasSchedule = calendarDates.has(dateKey(date));

      const isDisabled =
        isPast ||
        isLoadingCalendarDates ||
        !hasSchedule;

      const isSelected =
        selectedDate && dateKey(selectedDate) === dateKey(date);

      const button = document.createElement("button");

      button.type = "button";
      button.className = "calendar-day";
      button.textContent = day;
      button.disabled = isDisabled;

      if (isDisabled) {
        button.classList.add("disabled");
      }

      if (isSelected) {
        button.classList.add("selected");
      }

      button.addEventListener("click", () => {
        if (!button.disabled) {
          selectDate(date);
        }
      });

      calendarGrid.appendChild(button);
    }
  }

  // ============================================================
  // DATE SELECTION
  // ============================================================

  function selectDate(date) {
    selectedDate = startOfDay(date);

    selectedCounselor = null;
    selectedSlot = null;
    counselors = [];

    if (selectedDateSubtitle) {
      selectedDateSubtitle.textContent = formatFullDate(selectedDate);
    }

    resetCounselorSelect("Loading counselors...");

    renderCalendar();
    renderTimeSlots();
    updateBookingSummary();

    loadCounselors();
  }

  // ============================================================
  // TIME SLOT RENDERING
  // ============================================================

  function renderTimeSlots(slots = []) {
    timeSlotsGrid.innerHTML = "";
    timeSlotsGrid.className = "";

    if (!selectedDate) {
      timeSlotsGrid.textContent = "Select a date to view available times.";
      timeSlotsGrid.classList.add("empty-state");
      return;
    }

    if (!selectedCounselor) {
      timeSlotsGrid.textContent = "Choose a counselor to view available times.";
      timeSlotsGrid.classList.add("empty-state");
      return;
    }

    if (isLoadingSlots) {
      timeSlotsGrid.textContent = "Loading available time slots...";
      timeSlotsGrid.classList.add("loading-state");
      return;
    }

    if (!slots.length) {
      timeSlotsGrid.textContent = "No available time slots for this counselor.";
      timeSlotsGrid.classList.add("empty-state");
      return;
    }

    slots.forEach((slot) => {
      const button = document.createElement("button");

      button.type = "button";
      button.className = "time-slot";
      button.textContent = formatTime(slot.start);

      const isSelected =
        selectedSlot &&
        selectedSlot.start.getTime() === slot.start.getTime();

      if (isSelected) {
        button.classList.add("active");
      }

      button.addEventListener("click", () => {
        selectedSlot = slot;

        renderTimeSlots(slots);
        updateBookingSummary();
      });

      timeSlotsGrid.appendChild(button);
    });
  }

  // ============================================================
  // BOOKING SUMMARY
  // ============================================================

  function updateBookingSummary() {
    if (summaryDate) {
      summaryDate.textContent = selectedDate
        ? formatFullDate(selectedDate)
        : "Not selected";
    }

    if (summaryTime) {
      summaryTime.textContent = selectedSlot
        ? formatTime(selectedSlot.start)
        : "Not selected";
    }

    if (summaryCounselor) {
      summaryCounselor.textContent = selectedCounselor
        ? selectedCounselor.display_name
        : "Not selected";
    }

    if (btnConfirmBooking) {
      btnConfirmBooking.disabled =
        !selectedDate ||
        !selectedCounselor ||
        !selectedSlot ||
        isLoadingCounselors ||
        isLoadingSlots ||
        isBooking;
    }
  }

  // ============================================================
  // CONFIRM BOOKING
  // ============================================================

  async function confirmBooking() {
    if (
      !selectedDate ||
      !selectedCounselor ||
      !selectedSlot ||
      isBooking
    ) {
      return;
    }

    isBooking = true;
    updateBookingSummary();

    try {
      const token = await getCsrfToken();

      const counselorName = selectedCounselor.display_name;
      const bookingDate = selectedDate;
      const bookingSlot = selectedSlot;

      const result = await apiRequest(API.create, {
        method: "POST",
        headers: {
          "X-CSRF-Token": token
        },
        body: JSON.stringify({
          counselor_id: selectedCounselor.id,
          starts_at: toISODateTime(selectedSlot.start),
          ends_at: toISODateTime(selectedSlot.end)
        })
      });

      const appointment = result.data.appointment;

      if (confirmedDetails) {
        confirmedDetails.textContent =
          `${formatFullDate(bookingDate)} · ${formatTime(bookingSlot.start)} · ${counselorName}`;
      }

      if (bookingConfirmedModal) {
        bookingConfirmedModal.classList.add("open");
      }

      selectedDate = null;
      selectedCounselor = null;
      selectedSlot = null;
      counselors = [];

      if (selectedDateSubtitle) {
        selectedDateSubtitle.textContent = "Select a date";
      }

      resetCounselorSelect("Choose a date first");

      renderCalendar();
      renderTimeSlots();
      updateBookingSummary();

      if (appointment) {
        console.log("Appointment created:", appointment.id);
      }

    } catch (error) {
      alert(error.message);
      console.error("Booking error:", error);

    } finally {
      isBooking = false;
      updateBookingSummary();
    }
  }

  // ============================================================
  // CALENDAR NAVIGATION
  // ============================================================

  if (btnPrevMonth) {
    btnPrevMonth.addEventListener("click", () => {
      const previousMonth = new Date(
        currentMonth.getFullYear(),
        currentMonth.getMonth() - 1,
        1
      );

      if (
        previousMonth.getFullYear() < today.getFullYear() ||
        (
          previousMonth.getFullYear() === today.getFullYear() &&
          previousMonth.getMonth() < today.getMonth()
        )
      ) {
        return;
      }

      currentMonth = previousMonth;
      selectedDate = null;
      selectedCounselor = null;
      selectedSlot = null;
      counselors = [];

      counselorRequestId++;
      availabilityRequestId++;

      if (selectedDateSubtitle) {
        selectedDateSubtitle.textContent = "Select a date";
      }

      resetCounselorSelect("Choose a date first");

      renderCalendar();
      renderTimeSlots();
      updateBookingSummary();

      loadCalendarDates();
    });
  }

  if (btnNextMonth) {
    btnNextMonth.addEventListener("click", () => {
      currentMonth = new Date(
        currentMonth.getFullYear(),
        currentMonth.getMonth() + 1,
        1
      );

      selectedDate = null;
      selectedCounselor = null;
      selectedSlot = null;
      counselors = [];

      counselorRequestId++;
      availabilityRequestId++;

      if (selectedDateSubtitle) {
        selectedDateSubtitle.textContent = "Select a date";
      }

      resetCounselorSelect("Choose a date first");

      renderCalendar();
      renderTimeSlots();
      updateBookingSummary();

      loadCalendarDates();
    });
  }

  // ============================================================
  // EVENT LISTENERS
  // ============================================================

  counselorSelect.addEventListener("change", () => {
    selectCounselor(counselorSelect.value);
  });

  if (btnConfirmBooking) {
    btnConfirmBooking.addEventListener("click", confirmBooking);
  }

  if (btnBackToSchedule) {
    btnBackToSchedule.addEventListener("click", () => {
      if (bookingConfirmedModal) {
        bookingConfirmedModal.classList.remove("open");
      }
    });
  }

  // ============================================================
  // INITIALIZATION
  // ============================================================

  resetCounselorSelect("Choose a date first");

  if (selectedDateSubtitle) {
    selectedDateSubtitle.textContent = "Select a date";
  }

  renderCalendar();
  renderTimeSlots();
  updateBookingSummary();

  loadCalendarDates();

})();
