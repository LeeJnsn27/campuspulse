
$(document).ready(function () {
  "use strict";

  const API = "/php/api/admin";
  const PAGE_SIZE = 10;

  // ACCOUNT ELEMENTS
  const $studentsTable = $("#studentsTable");
  const $teachersTable = $("#teachersTable");

  const $studentSearch = $("#studentSearch");
  const $teacherSearch = $("#teacherSearch");

  const $studentSortDate = $("#studentSortDate");
  const $studentSortName = $("#studentSortName");
  const $studentSortStatus = $("#studentSortStatus");

  const $teacherSortDate = $("#teacherSortDate");
  const $teacherSortName = $("#teacherSortName");
  const $teacherSortStatus = $("#teacherSortStatus");

  const $studentPagination = $("#studentPagination");
  const $teacherPagination = $("#teacherPagination");

  let accounts = [];

  const currentPages = {
    student: 1,
    counselor: 1
  };

  // ADMIN SETTINGS
  const $adminSettingsForm = $("#adminSettingsForm");
  const $adminEmailUsername = $("#adminEmailUsername");
  const $adminCurrentPassword = $("#adminCurrentPassword");
  const $adminNewPassword = $("#adminNewPassword");
  const $adminConfirmPassword = $("#adminConfirmPassword");
  const $adminSettingsMessage = $("#adminSettingsMessage");
  const $saveAdminSettings = $("#saveAdminSettings");
  const $adminLogoutButton = $("#adminLogoutButton");

  // PASSWORD CONFIRMATION MODAL
  const $passwordConfirmModal = $("#passwordConfirmModal");
  const $passwordConfirmMessage = $("#passwordConfirmMessage");
  const $continuePasswordConfirm = $("#continuePasswordConfirm");

  let pendingSettingsPayload = null;
  let csrfToken = "";

  // Disable saving until the admin profile loads.
  $saveAdminSettings.prop("disabled", true);

  // HTML ESCAPING
  function escapeHTML(value) {
    return String(value ?? "").replace(/[&<>"']/g, function (character) {
      const entities = {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
      };

      return entities[character];
    });
  }

  // TABLE MESSAGES
  function showTableMessage($table, message) {
    $table.html(`
      <tr>
        <td colspan="4" class="empty-state">
          ${escapeHTML(message)}
        </td>
      </tr>
    `);
  }

  // ACCOUNT SORTING
  function sortAccounts(list, dateSort, nameSort) {
    const sorted = [...list];

    sorted.sort(function (a, b) {
      const nameDifference = a.display_name.localeCompare(
        b.display_name
      );

      if (nameDifference !== 0) {
        return nameSort === "name_desc"
          ? -nameDifference
          : nameDifference;
      }

      const dateA = new Date(a.created_at).getTime();
      const dateB = new Date(b.created_at).getTime();

      return dateSort === "oldest"
        ? dateA - dateB
        : dateB - dateA;
    });

    return sorted;
  }

  // PAGINATION DISPLAY
  function renderPagination(role, $container, totalPages, totalAccounts) {
    const currentPage = currentPages[role];

    if (totalAccounts === 0) {
      $container.empty();
      return;
    }

    $container.html(`
      <span class="pagination-info">
        Page ${currentPage} of ${totalPages}
        (${totalAccounts} accounts)
      </span>

      <div class="pagination-actions">
        <button
          type="button"
          class="pagination-btn"
          data-role="${role}"
          data-page="${currentPage - 1}"
          ${currentPage === 1 ? "disabled" : ""}
        >
          Previous
        </button>

        <button
          type="button"
          class="pagination-btn"
          data-role="${role}"
          data-page="${currentPage + 1}"
          ${currentPage === totalPages ? "disabled" : ""}
        >
          Next
        </button>
      </div>
    `);
  }

  // STATUS DROPDOWN OPTIONS
  function createStatusOptions(selectedStatus) {
    return [
      { value: "active", label: "Active" },
      { value: "inactive", label: "Inactive" },
      { value: "suspended", label: "Suspended" }
    ].map(function (status) {
      return $("<option>", {
        value: status.value,
        text: status.label,
        selected: status.value === selectedStatus
      });
    });
  }

  // RESTORE PREVIOUS STATUS
  function restoreStatus($select, previousStatus) {
    $select
      .empty()
      .append(createStatusOptions(previousStatus))
      .val(previousStatus)
      .data("current-status", previousStatus)
      .prop("disabled", false);
  }

  // RENDER ACCOUNTS
  function renderAccounts(
    role,
    $table,
    $pagination,
    searchValue,
    dateSort,
    nameSort,
    statusFilter
  ) {
    const filteredAccounts = accounts.filter(function (account) {
      if (account.role !== role) return false;

      const searchText = (
        account.display_name + " " + account.email
      ).toLowerCase();

      const matchesSearch = searchText.includes(
        (searchValue || "").toLowerCase()
      );

      const matchesStatus =
        !statusFilter ||
        statusFilter === "all" ||
        account.status === statusFilter;

      return matchesSearch && matchesStatus;
    });

    const sortedAccounts = sortAccounts(
      filteredAccounts,
      dateSort,
      nameSort
    );

    const totalAccounts = sortedAccounts.length;
    const totalPages = Math.ceil(totalAccounts / PAGE_SIZE);

    if (totalAccounts === 0) {
      currentPages[role] = 1;

      showTableMessage(
        $table,
        searchValue || (statusFilter && statusFilter !== "all")
          ? "No matching accounts found."
          : "No accounts available."
      );

      renderPagination(role, $pagination, 0, 0);
      return;
    }

    if (currentPages[role] > totalPages) {
      currentPages[role] = totalPages;
    }

    const startIndex = (currentPages[role] - 1) * PAGE_SIZE;

    const pageAccounts = sortedAccounts.slice(
      startIndex,
      startIndex + PAGE_SIZE
    );

    $table.html(
      pageAccounts.map(function (account) {
        return `
          <tr>
            <td>${escapeHTML(account.display_name)}</td>
            <td>${escapeHTML(account.email)}</td>
            <td>${escapeHTML(account.status)}</td>
            <td>
              <select
                class="account-status-select"
                data-account-id="${account.id}"
                data-current-status="${escapeHTML(account.status)}"
                aria-label="Change status for ${escapeHTML(account.display_name)}"
              >
                <option value="active" ${account.status === "active" ? "selected" : ""}>Active</option>
                <option value="inactive" ${account.status === "inactive" ? "selected" : ""}>Inactive</option>
                <option value="suspended" ${account.status === "suspended" ? "selected" : ""}>Suspended</option>
              </select>
            </td>
          </tr>
        `;
      }).join("")
    );

    renderPagination(role, $pagination, totalPages, totalAccounts);
  }

  // RENDER BOTH ACCOUNT TABLES
  function renderAllAccounts() {
    renderAccounts(
      "student",
      $studentsTable,
      $studentPagination,
      $studentSearch.val(),
      $studentSortDate.val(),
      $studentSortName.val(),
      $studentSortStatus.val()
    );

    renderAccounts(
      "counselor",
      $teachersTable,
      $teacherPagination,
      $teacherSearch.val(),
      $teacherSortDate.val(),
      $teacherSortName.val(),
      $teacherSortStatus.val()
    );
  }

  // LOAD ACCOUNTS
  function loadAccounts() {
    showTableMessage($studentsTable, "Loading student accounts...");
    showTableMessage($teachersTable, "Loading counselor accounts...");

    $.ajax({
      url: `${API}/accounts.php`,
      method: "GET",
      dataType: "json",

      success: function (response) {
        if (response.success !== true) {
          const message =
            response.message || "Unable to retrieve accounts.";

          showTableMessage($studentsTable, message);
          showTableMessage($teachersTable, message);
          return;
        }

        accounts = response.data.accounts || [];

        currentPages.student = 1;
        currentPages.counselor = 1;

        renderAllAccounts();
      },

      error: function (xhr) {
        const message =
          xhr.responseJSON?.message ||
          "Unable to load accounts.";

        showTableMessage($studentsTable, message);
        showTableMessage($teachersTable, message);

        console.error("Account loading failed:", message);
      }
    });
  }

  // SEARCH
  $studentSearch.on("input", function () {
    currentPages.student = 1;
    renderAllAccounts();
  });

  $teacherSearch.on("input", function () {
    currentPages.counselor = 1;
    renderAllAccounts();
  });

  // STUDENT SORTING AND STATUS FILTER
  $studentSortDate
    .add($studentSortName)
    .add($studentSortStatus)
    .on("change", function () {
      currentPages.student = 1;
      renderAllAccounts();
    });

  // COUNSELOR SORTING AND STATUS FILTER
  $teacherSortDate
    .add($teacherSortName)
    .add($teacherSortStatus)
    .on("change", function () {
      currentPages.counselor = 1;
      renderAllAccounts();
    });

  // PAGINATION
  $(document).on("click", ".pagination-btn[data-role]", function () {
    const $button = $(this);

    if ($button.prop("disabled")) return;

    const role = $button.data("role");
    const page = Number($button.data("page"));

    if (!Object.prototype.hasOwnProperty.call(currentPages, role)) {
      return;
    }

    if (!Number.isInteger(page)) return;

    currentPages[role] = page;
    renderAllAccounts();
  });

  // TAB SWITCHING
  $(".admin-tab").on("click", function () {
    const selectedTab = $(this).data("tab");

    $(".admin-tab").removeClass("active");
    $(this).addClass("active");

    $(".admin-tab-panel").each(function () {
      const isSelected = this.id === selectedTab + "Panel";

      $(this)
        .prop("hidden", !isSelected)
        .toggleClass("active", isSelected);
    });
  });

  // INVITATION MODAL
  const $inviteModal = $("#inviteModal");
  const $inviteForm = $("#inviteTeacherForm");
  const $inviteFormView = $("#inviteFormView");
  const $inviteSuccess = $("#inviteSuccess");

  const $inviteMessage = $("#inviteMessage");
  const $sendInviteButton = $("#sendInviteButton");

  function openInviteModal() {
    if ($inviteModal.hasClass("open")) return;

    $inviteModal
      .addClass("open")
      .attr("aria-hidden", "false");

    $("body").addClass("modal-open");

    $("#teacherEmail").trigger("focus");
  }

  function closeInviteModal() {
    if ($inviteModal.attr("data-processing") === "true") return;

    $inviteModal
      .removeClass("open")
      .attr("aria-hidden", "true");

    if (!$passwordConfirmModal.hasClass("open")) {
      $("body").removeClass("modal-open");
    }
  }

  function resetInviteModal() {
    if ($inviteForm.length) {
      $inviteForm[0].reset();
    }

    $inviteFormView.prop("hidden", false);
    $inviteSuccess.prop("hidden", true);

    $inviteModal.attr("data-processing", "false");

    $inviteMessage
      .text("")
      .attr("class", "form-message");

    $sendInviteButton
      .prop("disabled", false)
      .text("Send Invitation");
  }

  // OPEN AND CLOSE INVITATION MODAL
  $("#openInviteModal").on("click", openInviteModal);

  $("#closeInviteModal").on("click", closeInviteModal);

  $(document).on("click", "[data-close-modal]", closeInviteModal);

  // FINISH INVITATION
  $("#finishInvite").on("click", function () {
    closeInviteModal();
    resetInviteModal();
  });

  // INVITATION PROCESSING HELPERS
  window.setInviteProcessing = function (processing) {
    $inviteModal.attr(
      "data-processing",
      processing ? "true" : "false"
    );

    $sendInviteButton
      .prop("disabled", processing)
      .text(processing ? "Sending..." : "Send Invitation");
  };

  window.showInviteSuccess = function () {
    $inviteFormView.prop("hidden", true);
    $inviteSuccess.prop("hidden", false);

    $inviteModal.attr("data-processing", "false");
  };

  window.showInviteError = function (message) {
    $inviteMessage
      .text(message)
      .attr("class", "form-message error");
  };

  // ACCOUNT STATUS UPDATE
  $(document).on("change", ".account-status-select", function () {
    const $select = $(this);

    const accountId = Number($select.data("account-id"));
    const previousStatus = $select.data("current-status");
    const newStatus = $select.val();

    if (!accountId || newStatus === previousStatus) return;

    $select
      .prop("disabled", true)
      .empty()
      .append(
        $("<option>", {
          value: previousStatus,
          text: "Updating..."
        })
      );

    $.ajax({
      url: "/php/api/auth/csrf.php",
      method: "GET",
      dataType: "json"
    })
    .done(function (csrfResponse) {
      if (
        csrfResponse.success !== true ||
        !csrfResponse.data?.csrf_token
      ) {
        restoreStatus($select, previousStatus);
        alert("Unable to verify your session. Please try again.");
        return;
      }

      $.ajax({
        url: `${API}/account-status.php`,
        method: "POST",
        contentType: "application/json",
        dataType: "json",
        headers: {
          "X-CSRF-Token": csrfResponse.data.csrf_token
        },
        data: JSON.stringify({
          account_id: accountId,
          status: newStatus
        }),

        success: function (response) {
          if (response.success !== true) {
            restoreStatus($select, previousStatus);
            alert(response.message || "Unable to update account status.");
            return;
          }

          const account = accounts.find(function (item) {
            return Number(item.id) === accountId;
          });

          if (account) {
            account.status = response.data.status;
          }

          renderAllAccounts();
        },

        error: function (xhr) {
          const message =
            xhr.responseJSON?.message ||
            "Unable to update account status.";

          restoreStatus($select, previousStatus);
          alert(message);
        }
      });
    })
    .fail(function () {
      restoreStatus($select, previousStatus);
      alert("Unable to retrieve your security token. Please try again.");
    });
  });

  // LOAD ADMIN PROFILE
  function loadAdminProfile() {
    $.ajax({
      url: "/php/api/auth/me.php",
      method: "GET",
      dataType: "json",

      success: function (response) {
        if (
          response.success !== true ||
          !response.data?.user
        ) {
          $adminSettingsMessage
            .text("Unable to load admin account information.")
            .attr("class", "form-message error");

          return;
        }

        const user = response.data.user;

        if (user.role !== "admin") {
          $adminSettingsMessage
            .text("Administrator access required.")
            .attr("class", "form-message error");

          return;
        }

        csrfToken = response.data.csrf_token || "";

        $adminEmailUsername.val(user.email.split("@")[0]);

        $saveAdminSettings.prop("disabled", !csrfToken);
      },

      error: function (xhr) {
        const message =
          xhr.responseJSON?.message ||
          "Unable to retrieve admin account information.";

        $adminSettingsMessage
          .text(message)
          .attr("class", "form-message error");
      }
    });
  }

  // GET A FRESH CSRF TOKEN
  function getCsrfToken(callback) {
    $.ajax({
      url: "/php/api/auth/me.php",
      method: "GET",
      dataType: "json",

      success: function (response) {
        if (
          response.success !== true ||
          !response.data?.csrf_token
        ) {
          callback(null);
          return;
        }

        csrfToken = response.data.csrf_token;
        callback(csrfToken);
      },

      error: function () {
        callback(null);
      }
    });
  }

  // PASSWORD CONFIRMATION MODAL
  function openPasswordConfirmModal() {
    if ($passwordConfirmModal.hasClass("open")) return;

    $adminCurrentPassword.val("");

    $passwordConfirmMessage
      .text("")
      .attr("class", "form-message");

    $continuePasswordConfirm
      .prop("disabled", false)
      .text("Confirm");

    $passwordConfirmModal
      .addClass("open")
      .attr("aria-hidden", "false");

    $("body").addClass("modal-open");

    $adminCurrentPassword.trigger("focus");
  }

  function closePasswordConfirmModal() {
    if ($passwordConfirmModal.attr("data-processing") === "true") {
      return;
    }

    $passwordConfirmModal
      .removeClass("open")
      .attr("aria-hidden", "true");

    $adminCurrentPassword.val("");

    $passwordConfirmMessage
      .text("")
      .attr("class", "form-message");

    pendingSettingsPayload = null;

    $saveAdminSettings.prop("disabled", false);

    if (!$inviteModal.hasClass("open")) {
      $("body").removeClass("modal-open");
    }
  }

  // CLOSE PASSWORD MODAL
  $("#closePasswordConfirm, #cancelPasswordConfirm").on(
    "click",
    closePasswordConfirmModal
  );

  $(document).on(
    "click",
    "[data-close-password-modal]",
    closePasswordConfirmModal
  );

  // CLOSE MODALS WITH ESCAPE
  $(document).on("keydown", function (event) {
    if (event.key !== "Escape") return;

    if ($passwordConfirmModal.hasClass("open")) {
      closePasswordConfirmModal();
      return;
    }

    if ($inviteModal.hasClass("open")) {
      closeInviteModal();
    }
  });

  // SUBMIT ADMIN ACCOUNT SETTINGS
  function submitAdminSettings() {
    if (!pendingSettingsPayload) return;

    const currentPassword = $adminCurrentPassword.val();

    if (!currentPassword.trim()) {
      $passwordConfirmMessage
        .text("Please enter your current password.")
        .attr("class", "form-message error");

      $adminCurrentPassword.trigger("focus");
      return;
    }

    const payload = {
      ...pendingSettingsPayload,
      current_password: currentPassword
    };

    $passwordConfirmModal.attr("data-processing", "true");

    $continuePasswordConfirm
      .prop("disabled", true)
      .text("Confirming...");

    getCsrfToken(function (token) {
      if (!token) {
        $passwordConfirmModal.attr("data-processing", "false");

        $continuePasswordConfirm
          .prop("disabled", false)
          .text("Confirm");

        $passwordConfirmMessage
          .text("Unable to verify your session. Please try again.")
          .attr("class", "form-message error");

        return;
      }

      $.ajax({
        url: `${API}/account-settings.php`,
        method: "POST",
        contentType: "application/json",
        dataType: "json",
        headers: {
          "X-CSRF-Token": token
        },
        data: JSON.stringify(payload),

        success: function (response) {
          if (response.success !== true) {
            $passwordConfirmModal.attr("data-processing", "false");

            $continuePasswordConfirm
              .prop("disabled", false)
              .text("Confirm");

            $passwordConfirmMessage
              .text(response.message || "Unable to update account settings.")
              .attr("class", "form-message error");

            return;
          }

          if (response.data?.email) {
            $adminEmailUsername.val(
              response.data.email.split("@")[0]
            );
          }

          $adminCurrentPassword.val("");
          $adminNewPassword.val("");
          $adminConfirmPassword.val("");

          $passwordConfirmModal.attr("data-processing", "false");

          $passwordConfirmModal
            .removeClass("open")
            .attr("aria-hidden", "true");

          $passwordConfirmMessage
            .text("")
            .attr("class", "form-message");

          pendingSettingsPayload = null;

          $saveAdminSettings
            .prop("disabled", false)
            .text("Save Changes");

          $("body").removeClass("modal-open");

          $adminSettingsMessage
            .text(response.message || "Account settings updated successfully.")
            .attr("class", "form-message success");
        },

        error: function (xhr) {
          const message =
            xhr.responseJSON?.message ||
            "Unable to update account settings.";

          $passwordConfirmModal.attr("data-processing", "false");

          $continuePasswordConfirm
            .prop("disabled", false)
            .text("Confirm");

          $passwordConfirmMessage
            .text(message)
            .attr("class", "form-message error");

          if (xhr.status === 401) {
            $adminCurrentPassword.val("").trigger("focus");
          }
        }
      });
    });
  }

  // CONFIRM PASSWORD AND CONTINUE
  $continuePasswordConfirm.on("click", submitAdminSettings);

  // ALLOW ENTER KEY IN PASSWORD FIELD
  $adminCurrentPassword.on("keydown", function (event) {
    if (event.key === "Enter") {
      event.preventDefault();
      submitAdminSettings();
    }
  });

  // SETTINGS FORM
  $adminSettingsForm.on("submit", function (event) {
    event.preventDefault();

    if ($saveAdminSettings.prop("disabled")) return;

    // Save the pending changes first.
    // The current password will be requested in the popup.
    pendingSettingsPayload = {
      email_username: $adminEmailUsername.val().trim(),
      new_password: $adminNewPassword.val(),
      confirm_password: $adminConfirmPassword.val()
    };

    $adminSettingsMessage
      .text("")
      .attr("class", "form-message");

    $saveAdminSettings.prop("disabled", true);

    openPasswordConfirmModal();
  });

  // ADMIN LOGOUT
  $adminLogoutButton.on("click", function () {
    const confirmed = window.confirm(
      "Are you sure you want to log out?"
    );

    if (!confirmed) return;

    $adminLogoutButton
      .prop("disabled", true)
      .text("Logging out...");

    getCsrfToken(function (token) {
      if (!token) {
        alert("Unable to verify your session. Please log in again.");

        $adminLogoutButton
          .prop("disabled", false)
          .text("Log Out");

        return;
      }

      $.ajax({
        url: "/php/api/auth/logout.php",
        method: "POST",
        dataType: "json",
        headers: {
          "X-CSRF-Token": token
        },

        success: function (response) {
          if (response.success === true) {
            window.location.href = "../auth/login.php";
            return;
          }

          alert(response.message || "Unable to log out.");

          $adminLogoutButton
            .prop("disabled", false)
            .text("Log Out");
        },

        error: function (xhr) {
          const message =
            xhr.responseJSON?.message ||
            "Logout failed. Please try again.";

          alert(message);

          $adminLogoutButton
            .prop("disabled", false)
            .text("Log Out");
        }
      });
    });
  });

  // INITIAL LOAD
  loadAccounts();
  loadAdminProfile();

});
