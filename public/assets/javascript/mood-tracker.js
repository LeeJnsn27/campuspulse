
(function () {
  "use strict";

  const HISTORY_API = "/php/api/mood/history.php";
  const SUMMARY_API = "/php/api/mood/summary.php";
  const RECORD_API = "/php/api/mood/record.php";
  const CSRF_API = "/php/api/auth/csrf.php";

  const moodForm = document.getElementById("moodCheckinForm");
  if (!moodForm) return;

  let selectedScore = null;
  let selectedEmotion = null;

  const scoreButtons = document.querySelectorAll("[data-score]");
  const emotionButtons = document.querySelectorAll("[data-emotion]");

  const saveButton = document.getElementById("btnSaveMood");
  const feedback = document.getElementById("moodCheckinFeedback");

  const historyList = document.getElementById("moodHistoryList");
  const historyEmpty = document.getElementById("moodHistoryEmpty");
  const historyStatus = document.getElementById("moodHistoryStatus");

  const totalCheckins = document.getElementById("summaryTotalCheckins");
  const averageScore = document.getElementById("summaryAverageScore");
  const highestScore = document.getElementById("summaryHighestScore");
  const lowestScore = document.getElementById("summaryLowestScore");
  const distributionChart = document.getElementById("moodDistributionChart");

  const moodEmojis = {
    1: "\u{1F641}",
    2: "\u{1F615}",
    3: "\u{1F610}",
    4: "\u{1F642}",
    5: "\u{1F604}"
  };

  const moodLabels = {
    1: "Very Bad",
    2: "Bad",
    3: "Neutral",
    4: "Good",
    5: "Great"
  };

  async function apiRequest(url, options = {}) {
    const response = await fetch(url, {
      ...options,
      credentials: "include",
      headers: {
        Accept: "application/json",
        ...(options.headers || {})
      }
    });

    const result = await response.json();

    if (!response.ok || !result.success) {
      throw new Error(result.message || "Something went wrong.");
    }

    return result.data;
  }

  async function getCsrfToken() {
    const data = await apiRequest(CSRF_API, {
      method: "GET"
    });

    const token = data?.csrf_token;

    if (!token) {
      throw new Error("Unable to retrieve the security token.");
    }

    return token;
  }

  function setFeedback(message, isError = false) {
    feedback.textContent = message;
    feedback.style.color = isError ? "var(--danger-color, #dc2626)" : "";
  }

  // ==========================================
  // MOOD SELECTION
  // ==========================================

  scoreButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      selectedScore = Number(button.dataset.score);

      scoreButtons.forEach(function (item) {
        const selected = item === button;

        item.classList.toggle("active", selected);
        item.setAttribute("aria-pressed", String(selected));
      });

      setFeedback("");
    });
  });

  emotionButtons.forEach(function (button) {
    button.addEventListener("click", function () {
      selectedEmotion = button.dataset.emotion;

      emotionButtons.forEach(function (item) {
        const selected = item === button;

        item.classList.toggle("active", selected);
        item.setAttribute("aria-pressed", String(selected));
      });

      setFeedback("");
    });
  });

  // ==========================================
  // RECORD MOOD
  // ==========================================

  moodForm.addEventListener("submit", async function (event) {
    event.preventDefault();

    if (!selectedScore) {
      setFeedback("Please select your mood level.", true);
      return;
    }

    if (!selectedEmotion) {
      setFeedback("Please select a specific emotion.", true);
      return;
    }

    saveButton.disabled = true;
    setFeedback("Saving your mood...");

    try {
      const csrfToken = await getCsrfToken();

      await apiRequest(RECORD_API, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-Token": csrfToken
        },
        body: JSON.stringify({
          mood_score: selectedScore,
          mood_category: selectedEmotion
        })
      });

      setFeedback("Your mood has been recorded successfully.");

      selectedScore = null;
      selectedEmotion = null;

      scoreButtons.forEach(function (button) {
        button.classList.remove("active");
        button.setAttribute("aria-pressed", "false");
      });

      emotionButtons.forEach(function (button) {
        button.classList.remove("active");
        button.setAttribute("aria-pressed", "false");
      });

      await Promise.all([
        loadMoodHistory(),
        loadMoodSummary()
      ]);

    } catch (error) {
      console.error("Mood recording failed:", error);
      setFeedback(error.message, true);

    } finally {
      saveButton.disabled = false;
    }
  });

  
  // ==========================================
  // MOOD HISTORY
  // ==========================================

  const HISTORY_PAGE_SIZE = 5;
  let moodHistoryEntries = [];
  let currentHistoryPage = 1;

  historyList.classList.add("mood-history-list");

  const historyPagination = document.createElement("div");
  historyPagination.className = "mood-history-pagination";
  historyList.insertAdjacentElement("afterend", historyPagination);

  function renderMoodHistory() {
    historyList.replaceChildren();

    const totalPages = Math.ceil(
      moodHistoryEntries.length / HISTORY_PAGE_SIZE
    );

    const startIndex = (currentHistoryPage - 1) * HISTORY_PAGE_SIZE;

    const visibleEntries = moodHistoryEntries.slice(
      startIndex,
      startIndex + HISTORY_PAGE_SIZE
    );

    historyEmpty.style.display =
      moodHistoryEntries.length ? "none" : "block";

    visibleEntries.forEach(function (entry) {
      const item = document.createElement("li");
      item.className = "mood-history-item";

      const header = document.createElement("div");
      header.className = "mood-history-header";

      const mood = document.createElement("strong");
      mood.className = "mood-history-level";
      mood.textContent =
        `${moodEmojis[entry.mood_score] || ""} ` +
        `${moodLabels[entry.mood_score] || "Mood"}`;

      const date = document.createElement("span");
      date.className = "mood-history-date";

      const recordedDate = new Date(entry.recorded_at);

      date.textContent = isNaN(recordedDate.getTime())
        ? entry.recorded_at
        : recordedDate.toLocaleString();

      header.append(mood, date);

      const score = document.createElement("div");
      score.className = "mood-history-score";

      const emotion = String(entry.mood_category || "Unknown");
      const formattedEmotion =
        emotion.charAt(0).toUpperCase() + emotion.slice(1);

      score.textContent = `${entry.mood_score}/5 (${formattedEmotion})`;

      item.append(header, score);
      historyList.appendChild(item);
    });

    historyPagination.replaceChildren();

    if (totalPages <= 1) {
      historyPagination.style.display = "none";
      return;
    }

    historyPagination.style.display = "flex";

    const previousButton = document.createElement("button");
    previousButton.type = "button";
    previousButton.className = "btn mood-history-page-button";
    previousButton.textContent = "Previous";
    previousButton.disabled = currentHistoryPage === 1;

    previousButton.addEventListener("click", function () {
      if (currentHistoryPage > 1) {
        currentHistoryPage--;
        renderMoodHistory();
      }
    });

    const pageLabel = document.createElement("span");
    pageLabel.className = "mood-history-page-label";
    pageLabel.textContent =
      `Page ${currentHistoryPage} of ${totalPages}`;

    const nextButton = document.createElement("button");
    nextButton.type = "button";
    nextButton.className = "btn mood-history-page-button";
    nextButton.textContent = "Next";
    nextButton.disabled = currentHistoryPage === totalPages;

    nextButton.addEventListener("click", function () {
      if (currentHistoryPage < totalPages) {
        currentHistoryPage++;
        renderMoodHistory();
      }
    });

    historyPagination.append(
      previousButton,
      pageLabel,
      nextButton
    );
  }

  async function loadMoodHistory() {
    historyStatus.textContent = "Loading history...";

    try {
      const data = await apiRequest(HISTORY_API);

      moodHistoryEntries = data.entries || [];
      currentHistoryPage = 1;

      renderMoodHistory();

      historyStatus.textContent =
        `${moodHistoryEntries.length} entries`;

    } catch (error) {
      console.error("Mood history loading failed:", error);
      historyStatus.textContent = "Unable to load mood history.";
    }
  }


  // ==========================================
  // MOOD SUMMARY
  // ==========================================

  async function loadMoodSummary() {
    try {
      const data = await apiRequest(SUMMARY_API);

      const count = Number(data.total_entries);

      totalCheckins.textContent = count;

      if (count === 0) {
        averageScore.textContent = "— / 5";
        highestScore.textContent = "—";
        lowestScore.textContent = "—";
        distributionChart.textContent =
          "No mood records available for the last 30 days.";
        return;
      }

      averageScore.textContent =
        `${Number(data.average_score).toFixed(2)} / 5`;

      highestScore.textContent = data.highest_score;
      lowestScore.textContent = data.lowest_score;

      distributionChart.replaceChildren();

      const distribution = data.distribution || [];

      const maxCount = Math.max(
        ...distribution.map(item => Number(item.count)),
        1
      );

      distribution.forEach(function (entry) {
        const row = document.createElement("div");

        const label = document.createElement("div");
        label.style.display = "flex";
        label.style.justifyContent = "space-between";
        label.style.marginBottom = "4px";

        const category = document.createElement("span");
        category.textContent = entry.mood_category;

        const countLabel = document.createElement("span");
        countLabel.textContent = `${entry.count} check-ins`;

        label.append(category, countLabel);

        const barBackground = document.createElement("div");
        barBackground.style.height = "9px";
        barBackground.style.background = "var(--border-color)";
        barBackground.style.borderRadius = "10px";
        barBackground.style.overflow = "hidden";

        const bar = document.createElement("div");
        bar.style.height = "100%";
        bar.style.width =
          `${(Number(entry.count) / maxCount) * 100}%`;
        bar.style.background = "var(--primary-color, #6366f1)";
        bar.style.borderRadius = "10px";

        barBackground.appendChild(bar);
        row.append(label, barBackground);
        distributionChart.appendChild(row);
      });

    } catch (error) {
      console.error("Mood summary loading failed:", error);
      distributionChart.textContent =
        "Unable to load mood summary.";
    }
  }

  // ==========================================
  // INITIALIZATION
  // ==========================================

  async function initializeMoodTracker() {
    await Promise.all([
      loadMoodHistory(),
      loadMoodSummary()
    ]);
  }

  initializeMoodTracker();

})();
