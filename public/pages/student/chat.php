
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>CampusPulse — AI Chat</title>

  <script src="../../assets/javascript/accessibility-init.js"></script>

  <link rel="stylesheet" href="../../assets/css/app.css" />
  <link rel="stylesheet" href="../../assets/css/chat.css" />
</head>
<body>
  <div class="portal-layout">

    <?php require_once __DIR__ . '/../../components/student-sidebar.php'; ?>

    <main class="portal-main" style="display: flex; flex-direction: column; height: 100vh;">

      <div class="page-topbar" style="margin-bottom: 14px;">
        <div>
          <h1>AI Chat</h1>
          <p style="color: var(--text-muted); font-size: 0.88rem;">
            Supportive conversation powered by Gemini.
          </p>
        </div>

        <div style="display: flex; gap: 8px; align-items: center;">
          <select
            id="chatSessionSelect"
            style="padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border-color); background: var(--bg-surface); color: var(--text-primary);"
          >
          </select>

          <button id="btnNewChatSession" type="button" class="btn">
            + New Chat
          </button>
        </div>
      </div>

      <div
        id="aiChatMessages"
        class="panel-card"
        style="flex: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; margin-bottom: 14px;"
      >
        <div class="bubble bubble-bot">
          Hi! I'm here to listen and help you talk through what's on your mind.
        </div>
      </div>

      <!-- Normal chat input -->
      <form id="aiChatForm" class="chat-input-row" style="margin-top: 0;">
        <input
          id="aiChatInput"
          type="text"
          placeholder="Write a message..."
          autocomplete="off"
          required
        />

        <button id="btnSendAiMessage" type="submit" class="btn btn-primary">
          Send
        </button>
      </form>

      <!-- Replaces the normal chat input while consent is pending -->
      <div id="crisisConsentModal" class="crisis-modal" hidden>
        <section
          class="crisis-modal-dialog"
          role="region"
          aria-labelledby="crisisModalTitle"
          aria-describedby="crisisModalDescription"
        >
          <div class="crisis-modal-content">
            <div class="crisis-modal-information">
              <div class="crisis-modal-header">
                <span class="crisis-modal-icon">&#10084;</span>
                <h2 id="crisisModalTitle">We'd like to check in with you</h2>
              </div>

              <p id="crisisModalDescription">
                Would you like assistance from a school counselor?
              </p>

              <p class="crisis-modal-note">
                If you agree, your request will be recorded and the school's active
                guidance counselors will be notified.
              </p>
            </div>

            <div class="crisis-modal-actions">
              <button
                id="btnCrisisConsentYes"
                type="button"
                class="btn btn-primary crisis-modal-button"
              >
                Yes, I would like to get an assistance
              </button>

              <button
                id="btnCrisisConsentNo"
                type="button"
                class="btn crisis-modal-button crisis-modal-decline"
              >
                No, I don't think I would like an assistance
              </button>
            </div>
          </div>
        </section>
      </div>

    </main>
  </div>

  <div class="theme-fab-group">
    <button
      id="btnToggleTheme"
      type="button"
      class="icon-fab"
      title="Toggle Light/Dark Theme"
    >
      &#9789;
    </button>
  </div>

  <script src="../../assets/javascript/student-portal.js"></script>
  <script src="../../assets/javascript/purify.js"></script>
  <script src="../../assets/javascript/marked.js"></script>
  <script src="../../assets/javascript/chat.js"></script>
</body>
</html>
