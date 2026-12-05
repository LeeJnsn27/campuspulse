
(function () {
  "use strict";

  const API_BASE = "/php/api";

  const chatForm = document.getElementById("aiChatForm");
  const messagesContainer = document.getElementById("aiChatMessages");

  if (!chatForm || !messagesContainer) return;

  const chatInput = document.getElementById("aiChatInput");
  const sendButton = document.getElementById("btnSendAiMessage");
  const sessionSelect = document.getElementById("chatSessionSelect");
  const newSessionButton = document.getElementById("btnNewChatSession");

  // Crisis modal elements from student/chat.php
  const crisisModal = document.getElementById("crisisConsentModal");
  const consentYesButton = document.getElementById("btnCrisisConsentYes");
  const consentNoButton = document.getElementById("btnCrisisConsentNo");

  let currentSessionId = "";
  let csrfToken = "";
  let isSending = false;
  let isLoading = false;
  let isRespondingConsent = false;
  let pendingConsentAlert = null;
  let typingTimer = null;

  const prefersReducedMotion = window.matchMedia(
    "(prefers-reduced-motion: reduce)"
  ).matches;

  // ==========================================
  // WELCOME MESSAGES
  // ==========================================

  const welcomeMessages = [
    "Hi! I'm here to listen and help you talk through what's on your mind.",
    "Hey! How are you feeling today? You can talk to me about anything.",
    "Welcome back! What's been on your mind lately?",
    "Hi there! Take your time. I'm here to listen.",
    "Hey! How's everything going? Feel free to share whatever is on your mind.",
    "It's good to have you here. What's been happening lately?",
    "Hello! This is your space to talk, reflect, and let things out.",
    "Hey there! Want to talk about how your day has been?"
  ];

  function getRandomWelcomeMessage() {
    return welcomeMessages[
      Math.floor(Math.random() * welcomeMessages.length)
    ];
  }

  // ==========================================
  // MARKDOWN RENDERING
  // ==========================================

  function renderMessageContent(bubble, message, sender) {
    if (sender === "student") {
      bubble.textContent = message;
      return;
    }

    if (!window.marked || !window.DOMPurify) {
      bubble.textContent = message;
      return;
    }

    const html = window.marked.parse(message, {
      breaks: true,
      gfm: true
    });

    bubble.innerHTML = window.DOMPurify.sanitize(html);
  }

  // ==========================================
  // API
  // ==========================================

  async function apiRequest(url, options = {}) {
    const response = await fetch(url, {
      credentials: "include",
      ...options
    });

    const result = await response.json().catch(() => null);

    if (!result) {
      throw new Error("The server returned an invalid response.");
    }

    if (!response.ok || result.success !== true) {
      const error = new Error(result.message || "The request failed.");
      error.status = response.status;
      throw error;
    }

    return result;
  }

  async function loadCsrfToken() {
    const result = await apiRequest(`${API_BASE}/auth/csrf.php`);
    csrfToken = result.data?.csrf_token || "";

    if (!csrfToken) {
      throw new Error("Unable to retrieve the security token.");
    }
  }

  // ==========================================
  // CHAT CONTROLS
  // ==========================================

  function updateChatControls() {
    const locked =
      Boolean(pendingConsentAlert) ||
      isSending ||
      isRespondingConsent ||
      isLoading;

    if (chatInput) chatInput.disabled = locked;
    if (sendButton) sendButton.disabled = locked;

    if (newSessionButton) {
      newSessionButton.disabled = locked;
    }

    if (sessionSelect) {
      sessionSelect.disabled = locked;
    }

    if (consentYesButton) {
      consentYesButton.disabled = isRespondingConsent;
    }

    if (consentNoButton) {
      consentNoButton.disabled = isRespondingConsent;
    }
  }

  // ==========================================
  // CRISIS MODAL
  // ==========================================

  function showConsentModal() {
    if (!crisisModal) return;

    chatForm.hidden = true;
    crisisModal.hidden = false;
  }

  function hideConsentModal() {
    if (!crisisModal) return;

    crisisModal.hidden = true;
    chatForm.hidden = false;
  }

  function setPendingConsent(alert) {
    if (!alert?.alert_id) return;

    pendingConsentAlert = {
      alert_id: Number(alert.alert_id)
    };

    showConsentModal();
    updateChatControls();
  }

  document.addEventListener("keydown", (event) => {
    if (pendingConsentAlert && event.key === "Escape") {
      event.preventDefault();
      event.stopPropagation();
    }
  }, true);

  // ==========================================
  // SCROLLING
  // ==========================================

  function scrollToBottom(smooth = true) {
    messagesContainer.scrollTo({
      top: messagesContainer.scrollHeight,
      behavior: smooth && !prefersReducedMotion ? "smooth" : "instant"
    });
  }

  // ==========================================
  // MESSAGE ELEMENTS
  // ==========================================

  function createBubble(sender) {
    const bubble = document.createElement("div");

    bubble.className =
      sender === "student"
        ? "bubble bubble-user"
        : "bubble bubble-bot";

    bubble.classList.add("chat-message-enter");

    messagesContainer.appendChild(bubble);

    requestAnimationFrame(() => {
      bubble.classList.add("chat-message-visible");
    });

    return bubble;
  }

  function appendMessage(message, sender = "assistant") {
    const bubble = createBubble(sender);

    renderMessageContent(bubble, message, sender);

    scrollToBottom();
    return bubble;
  }

  // ==========================================
  // TYPING ANIMATION
  // ==========================================

  function typeMessage(message, sender = "assistant") {
    return new Promise((resolve) => {
      const bubble = createBubble(sender);

      if (prefersReducedMotion || message.length < 25) {
        renderMessageContent(bubble, message, sender);
        scrollToBottom();
        resolve(bubble);
        return;
      }

      let position = 0;
      const speed = message.length > 500 ? 8 : 16;

      function typeNextChunk() {
        const chunkSize = message.length > 500 ? 4 : 2;

        position = Math.min(position + chunkSize, message.length);

        renderMessageContent(
          bubble,
          message.slice(0, position),
          sender
        );

        scrollToBottom(false);

        if (position < message.length) {
          typingTimer = setTimeout(typeNextChunk, speed);
        } else {
          typingTimer = null;
          scrollToBottom();
          resolve(bubble);
        }
      }

      typeNextChunk();
    });
  }

  function showTypingIndicator() {
    const bubble = createBubble("assistant");
    bubble.classList.add("typing-indicator");

    bubble.innerHTML = `
      <span></span>
      <span></span>
      <span></span>
    `;

    scrollToBottom();

    return bubble;
  }

  function showWelcomeMessage() {
    messagesContainer.innerHTML = "";
    appendMessage(getRandomWelcomeMessage(), "assistant");
  }

  function showError(message) {
    appendMessage(message, "assistant");
  }

  // ==========================================
  // CRISIS CONSENT SUBMISSION
  // ==========================================

  async function submitConsentDecision(decision) {
    if (isRespondingConsent || !pendingConsentAlert) return;

    isRespondingConsent = true;
    hideConsentModal();
    updateChatControls();

    try {
      const result = await apiRequest(`${API_BASE}/crisis/respond.php`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-Token": csrfToken
        },
        body: JSON.stringify({
          alert_id: pendingConsentAlert.alert_id,
          decision
        })
      });

      const data = result.data || {};

      if (data.student_response) {
        appendMessage(data.student_response, "student");
      }

      if (data.assistant_response) {
        await typeMessage(data.assistant_response, "assistant");
      }

      pendingConsentAlert = null;
      hideConsentModal();

      await loadSessions();

      if (sessionSelect && currentSessionId) {
        sessionSelect.value = currentSessionId;
      }

    } catch (error) {
      showError(
        error.message || "Unable to submit your decision. Please try again."
      );

      if (error.status === 409) {
        try {
          await loadMessages(currentSessionId);
        } catch (reloadError) {
          console.error(
            "Unable to refresh crisis consent state:",
            reloadError
          );
        }
      } else {
        showConsentModal();
      }

    } finally {
      isRespondingConsent = false;
      updateChatControls();

      if (!pendingConsentAlert && chatInput) {
        chatInput.focus();
      }
    }
  }

  if (consentYesButton) {
    consentYesButton.addEventListener("click", () => {
      submitConsentDecision("yes");
    });
  }

  if (consentNoButton) {
    consentNoButton.addEventListener("click", () => {
      submitConsentDecision("no");
    });
  }

  // ==========================================
  // SESSIONS
  // ==========================================

  function showNewSessionPlaceholder() {
    if (!sessionSelect) return;

    sessionSelect.innerHTML = "";

    const option = document.createElement("option");
    option.value = "";
    option.textContent = "Session #1 (New)";
    option.selected = true;

    sessionSelect.appendChild(option);
  }

  async function loadSessions() {
    if (!sessionSelect) return [];

    const result = await apiRequest(`${API_BASE}/chat/sessions.php`);
    const sessions = result.data?.sessions || [];

    sessionSelect.innerHTML = "";

    sessions.forEach((session) => {
      const option = document.createElement("option");

      option.value = String(session.id);

      const sessionNumber = session.session_number ?? session.id;

      option.textContent = `Session #${sessionNumber} (${session.status})`;

      sessionSelect.appendChild(option);
    });

    return sessions;
  }

  async function createSession() {
    const result = await apiRequest(`${API_BASE}/chat/sessions.php`, {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "X-CSRF-Token": csrfToken
      },
      body: JSON.stringify({})
    });

    const sessionId = result.data?.session?.id;

    if (!sessionId) {
      throw new Error("The server did not return a session ID.");
    }

    currentSessionId = String(sessionId);
    pendingConsentAlert = null;
    hideConsentModal();

    await loadSessions();

    if (sessionSelect) {
      sessionSelect.value = currentSessionId;
    }

    showWelcomeMessage();
    updateChatControls();

    return currentSessionId;
  }

  async function loadMessages(sessionId) {
    if (!sessionId) {
      pendingConsentAlert = null;
      hideConsentModal();
      showWelcomeMessage();
      updateChatControls();
      return;
    }

    const result = await apiRequest(
      `${API_BASE}/chat/messages.php?session_id=${encodeURIComponent(sessionId)}`
    );

    const messages = result.data?.messages || [];
    const pendingAlert = result.data?.pending_crisis_alert || null;

    messagesContainer.innerHTML = "";

    const hasWelcomeMessage = messages.some(
      (message) =>
        message.sender === "assistant" &&
        welcomeMessages.includes(message.message?.trim())
    );

    if (!hasWelcomeMessage && messages.length === 0) {
      appendMessage(getRandomWelcomeMessage(), "assistant");
    }

    messages.forEach((message) => {
      appendMessage(
        message.message || "",
        message.sender || "assistant"
      );
    });

    if (pendingAlert?.alert_id) {
      setPendingConsent(pendingAlert);
    } else {
      pendingConsentAlert = null;
      hideConsentModal();
    }

    scrollToBottom(false);
    updateChatControls();
  }

  // ==========================================
  // CRISIS SUPPORT
  // ==========================================

  async function showCrisisSupport(crisisSupport) {
    if (!crisisSupport || crisisSupport.requires_consent !== true) return;

    const alertId = crisisSupport.alert_id;

    if (!alertId) {
      showError("Unable to process crisis support consent.");
      return;
    }

    setPendingConsent({ alert_id: alertId });

    const guidance = crisisSupport.emergency_guidance;

    if (!guidance) return;

    let formattedGuidance = "## Immediate Support\n\n";

    if (guidance.message) {
      formattedGuidance += `${guidance.message}\n\n`;
    }

    for (const resource of guidance.resources || []) {
      formattedGuidance += `**${resource.name}**`;

      if (resource.availability) {
        formattedGuidance += ` (${resource.availability})`;
      }

      formattedGuidance += "\n\n";

      for (const contact of resource.contacts || []) {
        formattedGuidance += `- **${contact}**\n`;
      }

      formattedGuidance += "\n";
    }

    await typeMessage(formattedGuidance.trim(), "assistant");
  }

  // ==========================================
  // SEND MESSAGE
  // ==========================================

  async function sendMessage(message) {
    if (
      !message ||
      isSending ||
      isRespondingConsent ||
      pendingConsentAlert
    ) {
      return;
    }

    isSending = true;
    updateChatControls();

    let typingBubble = null;

    try {
      // Create the actual session first if this is the student's first chat.
      if (!currentSessionId) {
        await createSession();
      }

      // Display the student's message after the welcome message.
      appendMessage(message, "student");

      // Show the typing indicator while waiting for the response.
      typingBubble = showTypingIndicator();

      const result = await apiRequest(`${API_BASE}/chat/send.php`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-Token": csrfToken
        },
        body: JSON.stringify({
          session_id: Number(currentSessionId),
          message
        })
      });

      if (typingBubble) {
        typingBubble.remove();
        typingBubble = null;
      }

      const reply = result.data?.response;

      if (reply) {
        await typeMessage(reply, "assistant");
      }

      await showCrisisSupport(result.data?.crisis_support);

      await loadSessions();

      if (sessionSelect) {
        sessionSelect.value = currentSessionId;
      }

    } catch (error) {
      if (typingBubble) {
        typingBubble.remove();
      }

      showError(
        error.message || "Unable to send your message. Please try again."
      );

    } finally {
      isSending = false;
      updateChatControls();

      if (!pendingConsentAlert && chatInput) {
        chatInput.focus();
      }
    }
  }

  // ==========================================
  // EVENTS
  // ==========================================

  chatForm.addEventListener("submit", async (event) => {
    event.preventDefault();

    if (
      pendingConsentAlert ||
      isSending ||
      isRespondingConsent ||
      isLoading
    ) {
      return;
    }

    const message = chatInput.value.trim();

    if (!message) return;

    chatInput.value = "";

    await sendMessage(message);
  });

  if (chatInput) {
    chatInput.addEventListener("keydown", (event) => {
      if (
        event.key === "Enter" &&
        !event.shiftKey &&
        !event.isComposing
      ) {
        event.preventDefault();
        chatForm.requestSubmit();
      }
    });
  }

  if (newSessionButton) {
    newSessionButton.addEventListener("click", async () => {
      if (
        isLoading ||
        isSending ||
        isRespondingConsent ||
        pendingConsentAlert
      ) {
        return;
      }

      isLoading = true;
      updateChatControls();

      try {
        await createSession();
      } catch (error) {
        showError(error.message);
      } finally {
        isLoading = false;
        updateChatControls();
      }
    });
  }

  if (sessionSelect) {
    sessionSelect.addEventListener("change", async () => {
      if (
        isLoading ||
        isSending ||
        isRespondingConsent ||
        pendingConsentAlert
      ) {
        if (currentSessionId) {
          sessionSelect.value = currentSessionId;
        }
        return;
      }

      const selectedSessionId = sessionSelect.value;

      // Ignore the placeholder option.
      if (!selectedSessionId) return;

      isLoading = true;
      updateChatControls();

      try {
        currentSessionId = selectedSessionId;
        await loadMessages(currentSessionId);
      } catch (error) {
        showError(error.message);
      } finally {
        isLoading = false;
        updateChatControls();
      }
    });
  }

  // ==========================================
  // INITIALIZATION
  // ==========================================

  async function initializeChat() {
    try {
      await loadCsrfToken();

      const sessions = await loadSessions();

      if (sessions.length > 0) {
        currentSessionId = String(sessions[0].id);

        if (sessionSelect) {
          sessionSelect.value = currentSessionId;
        }

        await loadMessages(currentSessionId);
      } else {
        // No database session exists yet.
        // Show the welcome message and Session #1 placeholder.
        showWelcomeMessage();
        showNewSessionPlaceholder();
      }

    } catch (error) {
      messagesContainer.innerHTML = "";
      showError(error.message || "Unable to load your chat.");
    } finally {
      updateChatControls();
    }
  }

  initializeChat();

})();
