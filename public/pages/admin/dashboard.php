
<?php
// Admin Dashboard
// Frontend scaffold — backend integration will follow.
?>

<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusPulse — Admin</title>

  <script>
    document.documentElement.setAttribute("data-theme", "dark");
  </script>

  <link rel="stylesheet" href="../../assets/css/app.css">
  <link rel="stylesheet" href="../../assets/css/admin.css">
</head>
<body>

  <main class="admin-main">

    <!-- HEADER -->
    <header class="admin-header">
      <div>
        <span class="admin-eyebrow">CAMPUSPULSE MANAGEMENT</span>
        <h1>Admin Dashboard</h1>
        <p>Manage student and counselor accounts and system settings.</p>
      </div>

      <span class="admin-role">ADMIN</span>
    </header>

    <!-- TABS -->
    <nav class="admin-tabs" aria-label="Admin sections">
      <button type="button" class="admin-tab active" data-tab="students">
        Students
      </button>

      <button type="button" class="admin-tab" data-tab="counselors">
        Counselors
      </button>

      <button type="button" class="admin-tab" data-tab="settings">
        Settings
      </button>
    </nav>

    <!-- STUDENTS TAB -->
    <section class="admin-tab-panel active" id="studentsPanel">

      <div class="panel-card">
        
        <div class="section-heading">
        <div>
            <h2>Student Accounts</h2>
            <p>View and manage registered student accounts.</p>
        </div>

        <input
            type="search"
            id="studentSearch"
            placeholder="Search students..."
            aria-label="Search students"
        >
        </div>


        <div class="management-toolbar">
          <input
            type="search"
            id="studentSearch"
            placeholder="Search students..."
            aria-label="Search students"
          >
        </div>

        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>Student</th>
                <th>Email</th>
                <th>Account Status</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody id="studentsTable">
              <tr>
                <td colspan="4" class="empty-state">
                  Student accounts will appear here.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="table-pagination" id="studentPagination">
          <span class="pagination-info">Page 1</span>

          <div class="pagination-actions">
            <button type="button" class="pagination-btn" disabled>
              Previous
            </button>

            <button type="button" class="pagination-btn" disabled>
              Next
            </button>
          </div>
        </div>
      </div>

    </section>

    <!-- COUNSELORS TAB -->
    <section class="admin-tab-panel" id="counselorsPanel" hidden>

      <!-- COUNSELOR TOOLBAR -->
    <div class="counselor-toolbar">
    <div>
        <h2>Counselor Accounts</h2>
        <p>View and manage registered counselor accounts.</p>
    </div>

    <div class="counselor-toolbar-actions">
        <input
        type="search"
        id="teacherSearch"
        placeholder="Search counselors..."
        aria-label="Search counselors"
        >

        <button
        type="button"
        class="btn btn-primary"
        id="openInviteModal"
        >
        + Invite
        </button>
    </div>
    </div>


      <!-- COUNSELOR TABLE -->
      <div class="panel-card">

        <div class="management-toolbar">
          <input
            type="search"
            id="teacherSearch"
            placeholder="Search counselors..."
            aria-label="Search counselors"
          >
        </div>

        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>Counselor</th>
                <th>Email</th>
                <th>Account Status</th>
                <th>Actions</th>
              </tr>
            </thead>

            <tbody id="teachersTable">
              <tr>
                <td colspan="4" class="empty-state">
                  Counselor accounts will appear here.
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="table-pagination" id="teacherPagination">
          <span class="pagination-info">Page 1</span>

          <div class="pagination-actions">
            <button type="button" class="pagination-btn" disabled>
              Previous
            </button>

            <button type="button" class="pagination-btn" disabled>
              Next
            </button>
          </div>
        </div>

      </div>

    </section>

    <!-- SETTINGS TAB -->
    <section class="admin-tab-panel" id="settingsPanel" hidden>

      <div class="panel-card">
        <div class="section-heading">
          <div>
            <h2>Admin Settings</h2>
            <p>Manage administrative preferences and system configuration.</p>
          </div>
        </div>

        <div class="settings-placeholder">
          <span class="settings-icon">⚙</span>
          <h3>Settings</h3>
          <p>Administrative settings will be added here.</p>
        </div>
      </div>

    </section>

  </main>

  <!-- =====================================
       INVITE COUNSELOR MODAL
  ====================================== -->

  <div
    class="admin-modal"
    id="inviteModal"
    aria-hidden="true"
  >

    <!-- BACKDROP -->
    <div
      class="admin-modal-backdrop"
      data-close-modal
    ></div>

    <!-- MODAL WINDOW -->
    <section
      class="admin-modal-dialog"
      role="dialog"
      aria-modal="true"
      aria-labelledby="inviteModalTitle"
    >

      <!-- MODAL HEADER -->
      <div class="admin-modal-header">

        <div>
          <span class="admin-eyebrow">COUNSELOR MANAGEMENT</span>
          <h2 id="inviteModalTitle">Invite Counselor</h2>
          <p>Send a secure registration invitation through Gmail.</p>
        </div>

        <button
          type="button"
          class="modal-close"
          id="closeInviteModal"
          aria-label="Close invitation window"
        >
          &times;
        </button>

      </div>

      <!-- INVITATION FORM -->
      <div
        class="admin-modal-body"
        id="inviteFormView"
      >

        <form id="inviteTeacherForm">

          <div class="admin-form-field">
            <label for="teacherEmail">
              Counselor Email Address
            </label>

            <input
              type="email"
              id="teacherEmail"
              name="email"
              placeholder="counselor@school.edu"
              autocomplete="email"
              required
            >
          </div>

          <div class="admin-form-field">
            <label for="adminPassword">
              Confirm Admin Password
            </label>

            <input
              type="password"
              id="adminPassword"
              name="admin_password"
              placeholder="Enter your admin password"
              autocomplete="current-password"
              required
            >

            <small>
              Confirm your identity before sending the invitation.
            </small>
          </div>

          <p
            id="inviteMessage"
            class="form-message"
            role="status"
            aria-live="polite"
          ></p>

          <div class="modal-actions">

            <button
            type="button"
            class="modal-secondary-btn"
            data-close-modal
            >
            Cancel
            </button>

            <button
            type="submit"
            class="btn btn-primary"
            id="sendInviteButton"
            disabled
            >
            Send Invitation
            </button>

          </div>

        </form>

      </div>

      <!-- EMAIL SUCCESS SCREEN -->
      <div
        class="invite-success"
        id="inviteSuccess"
        hidden
      >

        <div class="success-icon">
          <span>&#10003;</span>
        </div>

        <h2>Invitation Sent!</h2>

        <p>
          The counselor invitation email was successfully sent.
          They can use the registration link in the email to create
          their account.
        </p>

        <button
          type="button"
          class="btn btn-primary"
          id="finishInvite"
        >
          Done
        </button>

      </div>

    </section>

  </div>

  <!-- =====================================
       JAVASCRIPT
  ====================================== -->

  <script>
    // -------------------------------------
    // TAB SWITCHING
    // -------------------------------------

    document.querySelectorAll(".admin-tab").forEach((tab) => {
      tab.addEventListener("click", () => {
        const selectedTab = tab.dataset.tab;

        document.querySelectorAll(".admin-tab").forEach((item) => {
          item.classList.toggle("active", item === tab);
        });

        document.querySelectorAll(".admin-tab-panel").forEach((panel) => {
          const isSelected = panel.id === selectedTab + "Panel";

          panel.hidden = !isSelected;
          panel.classList.toggle("active", isSelected);
        });
      });
    });


    // -------------------------------------
    // INVITATION MODAL
    // -------------------------------------

    const inviteModal = document.getElementById("inviteModal");
    const inviteForm = document.getElementById("inviteTeacherForm");
    const inviteFormView = document.getElementById("inviteFormView");
    const inviteSuccess = document.getElementById("inviteSuccess");

    const inviteMessage = document.getElementById("inviteMessage");
    const sendInviteButton = document.getElementById("sendInviteButton");


    function openInviteModal() {
      if (inviteModal.classList.contains("open")) return;

      inviteModal.classList.add("open");
      inviteModal.setAttribute("aria-hidden", "false");

      document.body.classList.add("modal-open");

      document.getElementById("teacherEmail").focus();
    }


    function closeInviteModal() {
      if (inviteModal.dataset.processing === "true") return;

      inviteModal.classList.remove("open");
      inviteModal.setAttribute("aria-hidden", "true");

      document.body.classList.remove("modal-open");
    }


    function resetInviteModal() {
      inviteForm.reset();

      inviteFormView.hidden = false;
      inviteSuccess.hidden = true;

      inviteModal.dataset.processing = "false";

      inviteMessage.textContent = "";
      inviteMessage.className = "form-message";

      sendInviteButton.disabled = false;
      sendInviteButton.textContent = "Send Invitation";
    }


    // Open modal
    document
      .getElementById("openInviteModal")
      .addEventListener("click", openInviteModal);


    // Close modal button
    document
      .getElementById("closeInviteModal")
      .addEventListener("click", closeInviteModal);


    // Close by clicking outside
    document.querySelectorAll("[data-close-modal]").forEach((element) => {
      element.addEventListener("click", closeInviteModal);
    });


    // Close with Escape
    document.addEventListener("keydown", (event) => {
      if (
        event.key === "Escape" &&
        inviteModal.classList.contains("open")
      ) {
        closeInviteModal();
      }
    });


    // Finish success screen
    document
      .getElementById("finishInvite")
      .addEventListener("click", () => {
        closeInviteModal();
        resetInviteModal();
      });


    // -------------------------------------
    // INVITATION PROCESSING HELPERS
    // Used by admin.js
    // -------------------------------------

    window.setInviteProcessing = function (processing) {
      inviteModal.dataset.processing = processing ? "true" : "false";

      sendInviteButton.disabled = processing;

      sendInviteButton.textContent = processing
        ? "Sending..."
        : "Send Invitation";
    };


    window.showInviteSuccess = function () {
      inviteFormView.hidden = true;
      inviteSuccess.hidden = false;

      inviteModal.dataset.processing = "false";
    };


    window.showInviteError = function (message) {
      inviteMessage.textContent = message;
      inviteMessage.className = "form-message error";
    };

  </script>

  <script src="../../assets/javascript/jquery.js"></script>
  <script src="../../assets/javascript/admin.js"></script>

</body>
</html>
