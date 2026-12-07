
<?php
    require_once dirname(__DIR__, 3) . '/php/app/page-auth.php';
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
        </div>

        <div class="account-toolbar">

          <input
            type="search"
            id="studentSearch"
            placeholder="Search students..."
            aria-label="Search students"
          >

          <div class="account-sort-group">

            <select id="studentSortDate" aria-label="Sort students by date">
              <option value="newest">Newest</option>
              <option value="oldest">Oldest</option>
            </select>

            <select id="studentSortName" aria-label="Sort students by name">
              <option value="name_asc">Name A–Z</option>
              <option value="name_desc">Name Z–A</option>
            </select>

            <select id="studentSortStatus" aria-label="Filter students by status">
              <option value="all">All</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="suspended">Suspended</option>
            </select>

          </div>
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

      <div class="panel-card">

        <div class="section-heading">
          <div>
            <h2>Counselor Accounts</h2>
            <p>View and manage registered counselor accounts.</p>
          </div>

          <button
            type="button"
            class="btn btn-primary"
            id="openInviteModal"
          >
            + Invite
          </button>
        </div>

        <div class="account-toolbar">

          <input
            type="search"
            id="teacherSearch"
            placeholder="Search counselors..."
            aria-label="Search counselors"
          >

          <div class="account-sort-group">

            <select id="teacherSortDate" aria-label="Sort counselors by date">
              <option value="newest">Newest</option>
              <option value="oldest">Oldest</option>
            </select>

            <select id="teacherSortName" aria-label="Sort counselors by name">
              <option value="name_asc">Name A–Z</option>
              <option value="name_desc">Name Z–A</option>
            </select>

            <select id="teacherSortStatus" aria-label="Filter counselors by status">
              <option value="all">All Statuses</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
              <option value="suspended">Suspended</option>
            </select>

          </div>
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
            <h2>Admin Account Settings</h2>
            <p>Manage your administrator email address and password.</p>
          </div>
        </div>

        <div class="admin-settings-content">

          <!-- ACCOUNT INFORMATION -->
          <section class="admin-settings-section">

            <form id="adminSettingsForm">

              <div class="admin-form-field">
                <label for="adminEmailUsername">
                  Email Address
                </label>

                <div class="admin-email-input">
                  <input
                    type="text"
                    id="adminEmailUsername"
                    name="email_username"
                    value="admin"
                    placeholder="Email username"
                    autocomplete="username"
                    oninput="this.value = this.value.replace(/@/g, '')"
                    required
                  >

                  <span>@campuspulse.test</span>
                </div>

                <small>
                  Only the username portion can be changed.
                </small>
              </div>

              <div class="admin-settings-divider"></div>

              <!-- PASSWORD -->
              <div class="admin-settings-heading">
                <h3>Change Password</h3>
                <p>Set a new password for your administrator account.</p>
              </div>

              <div class="admin-form-field">
                <label for="adminNewPassword">
                  New Password
                </label>

                <input
                  type="password"
                  id="adminNewPassword"
                  name="new_password"
                  placeholder="Enter your new password"
                  autocomplete="new-password"
                >
              </div>

              <div class="admin-form-field">
                <label for="adminConfirmPassword">
                  Confirm New Password
                </label>

                <input
                  type="password"
                  id="adminConfirmPassword"
                  name="confirm_password"
                  placeholder="Confirm your new password"
                  autocomplete="new-password"
                >
              </div>

              <small class="admin-settings-hint">
                Leave both new password fields empty if you only want to change your email address.
              </small>

              <p
                id="adminSettingsMessage"
                class="form-message"
                role="status"
                aria-live="polite"
              ></p>

              <div class="admin-settings-actions">
                <button
                  type="submit"
                  class="btn btn-primary"
                  id="saveAdminSettings"
                >
                  Save Changes
                </button>
              </div>

            </form>

          </section>

          <div class="admin-settings-divider"></div>

          <!-- SESSION -->
          <section class="admin-settings-section">

            <div class="admin-settings-heading">
              <h3>Session</h3>
              <p>Sign out of your administrator account on this device.</p>
            </div>

            <button
              type="button"
              class="btn btn-danger"
              id="adminLogoutButton"
            >
              Log Out
            </button>

          </section>

        </div>
      </div>

    </section>

  </main>

  <!-- PASSWORD CONFIRMATION MODAL -->
  <div
    class="admin-modal"
    id="passwordConfirmModal"
    aria-hidden="true"
  >

    <div
      class="admin-modal-backdrop"
      data-close-password-modal
    ></div>

    <section
      class="admin-modal-dialog"
      role="dialog"
      aria-modal="true"
      aria-labelledby="passwordConfirmTitle"
    >

      <div class="admin-modal-header">
        <div>
          <span class="admin-eyebrow">ACCOUNT SECURITY</span>
          <h2 id="passwordConfirmTitle">Confirm Your Password</h2>
          <p>Verify your identity before saving account changes.</p>
        </div>

        <button
          type="button"
          class="modal-close"
          id="closePasswordConfirm"
          aria-label="Close password confirmation"
        >
          &times;
        </button>
      </div>

      <div class="admin-modal-body">

        <div class="admin-form-field">
          <label for="adminCurrentPassword">
            Current Password
          </label>

          <input
            type="password"
            id="adminCurrentPassword"
            autocomplete="current-password"
            placeholder="Enter your current password"
            required
          >
        </div>

        <p
          id="passwordConfirmMessage"
          class="form-message"
          role="status"
          aria-live="polite"
        ></p>

        <div class="modal-actions">

          <button
            type="button"
            class="modal-secondary-btn"
            id="cancelPasswordConfirm"
          >
            Cancel
          </button>

          <button
            type="button"
            class="btn btn-primary"
            id="continuePasswordConfirm"
          >
            Continue
          </button>

        </div>

      </div>

    </section>
  </div>

  <!-- INVITE COUNSELOR MODAL -->
  <div
    class="admin-modal"
    id="inviteModal"
    aria-hidden="true"
  >

    <div
      class="admin-modal-backdrop"
      data-close-modal
    ></div>

    <section
      class="admin-modal-dialog"
      role="dialog"
      aria-modal="true"
      aria-labelledby="inviteModalTitle"
    >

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

      <div class="admin-modal-body" id="inviteFormView">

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

  <!-- JAVASCRIPT -->
  <script src="../../assets/javascript/jquery.js"></script>
  <script src="../../assets/javascript/admin.js"></script>

</body>
</html>
