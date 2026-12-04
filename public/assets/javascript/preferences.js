
(function () {
  "use strict";

  const API_URL = "/php/api/preferences/ai.php";
  const CSRF_URL = "/php/api/auth/csrf.php";

  const goalChips = document.getElementById("goalChips");
  const stressorChips = document.getElementById("stressorChips");
  const toneChips = document.getElementById("toneChips");

  const saveButton = document.getElementById("btnSavePreferences");
  const feedback = document.getElementById("prefSaveFeedback");

  if (
    !goalChips ||
    !stressorChips ||
    !toneChips ||
    !saveButton ||
    !feedback
  ) {
    return;
  }

  function getSelectedValue(container) {
    return container.querySelector(".pref-chip.active")?.dataset.value || null;
  }

  function getSelectedValues(container) {
    return Array.from(
      container.querySelectorAll(".pref-chip.active")
    ).map((chip) => chip.dataset.value);
  }

  function setSingleSelection(container, value) {
    container.querySelectorAll(".pref-chip").forEach((chip) => {
      const selected = chip.dataset.value === value;

      chip.classList.toggle("active", selected);
      chip.setAttribute("aria-pressed", String(selected));
    });
  }

  function setMultipleSelection(container, values) {
    container.querySelectorAll(".pref-chip").forEach((chip) => {
      const selected = values.includes(chip.dataset.value);

      chip.classList.toggle("active", selected);
      chip.setAttribute("aria-pressed", String(selected));
    });
  }

  function initializeChipAccessibility() {
    document.querySelectorAll(".pref-chip").forEach((chip) => {
      chip.setAttribute(
        "aria-pressed",
        String(chip.classList.contains("active"))
      );
    });
  }

  // Primary goal: single selection.
  goalChips.addEventListener("click", (event) => {
    const chip = event.target.closest(".pref-chip");

    if (!chip || !goalChips.contains(chip)) return;

    const alreadySelected = chip.classList.contains("active");

    setSingleSelection(
      goalChips,
      alreadySelected ? null : chip.dataset.value
    );
  });

  // External stressors: multiple selections.
  stressorChips.addEventListener("click", (event) => {
    const chip = event.target.closest(".pref-chip");

    if (!chip || !stressorChips.contains(chip)) return;

    const selected = !chip.classList.contains("active");

    chip.classList.toggle("active", selected);
    chip.setAttribute("aria-pressed", String(selected));
  });

  // Preferred tone: single selection.
  toneChips.addEventListener("click", (event) => {
    const chip = event.target.closest(".pref-chip");

    if (!chip || !toneChips.contains(chip)) return;

    const alreadySelected = chip.classList.contains("active");

    setSingleSelection(
      toneChips,
      alreadySelected ? null : chip.dataset.value
    );
  });

  async function loadPreferences() {
    try {
      feedback.textContent = "Loading preferences...";

      const response = await fetch(API_URL, {
        method: "GET",
        credentials: "include",
        headers: {
          Accept: "application/json"
        }
      });

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Unable to load preferences.");
      }

      const preferences = result.data.preferences;

      // Keep the HTML defaults for accounts without saved preferences.
      if (preferences.created_at !== null) {
        setSingleSelection(goalChips, preferences.primary_goal);
        setMultipleSelection(
          stressorChips,
          preferences.external_stressors || []
        );
        setSingleSelection(toneChips, preferences.preferred_tone);
      }

      feedback.textContent = "";

    } catch (error) {
      console.error("Preferences loading error:", error);
      feedback.textContent = "Could not load saved preferences.";
    }
  }

  async function getCsrfToken() {
    const response = await fetch(CSRF_URL, {
      method: "GET",
      credentials: "include",
      headers: {
        Accept: "application/json"
      }
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Unable to obtain CSRF token.");
    }

    return result.data.csrf_token;
  }

  async function savePreferences() {
    saveButton.disabled = true;
    feedback.textContent = "Saving preferences...";

    try {
      const csrfToken = await getCsrfToken();

      const preferences = {
        primary_goal: getSelectedValue(goalChips),
        external_stressors: getSelectedValues(stressorChips),
        preferred_tone: getSelectedValue(toneChips)
      };

      const response = await fetch(API_URL, {
        method: "PUT",
        credentials: "include",
        headers: {
          "Content-Type": "application/json",
          Accept: "application/json",
          "X-CSRF-Token": csrfToken
        },
        body: JSON.stringify(preferences)
      });

      const result = await response.json();

      if (!response.ok || !result.success) {
        throw new Error(result.message || "Unable to save preferences.");
      }

      feedback.textContent = "Preferences saved successfully.";

    } catch (error) {
      console.error("Preferences saving error:", error);
      feedback.textContent = error.message || "Failed to save preferences.";
    } finally {
      saveButton.disabled = false;
    }
  }

  saveButton.addEventListener("click", savePreferences);

  initializeChipAccessibility();
  loadPreferences();
})();
