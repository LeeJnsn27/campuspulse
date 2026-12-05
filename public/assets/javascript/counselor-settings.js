
$(function () {
  const API = {
    schedule: '/php/api/counselor/schedule.php',
    notifications: '/php/api/counselor/notification-preferences.php',
    csrf: '/php/api/auth/csrf.php'
  };

  let schedules = [];
  let csrfToken = null;
  let isLoading = false;
  let isSaving = false;
  let isLoadingPreferences = false;
  let isSavingPreferences = false;

  const $drawer = $('#scheduleDrawer');
  const $overlay = $('#scheduleDrawerOverlay');

  const notificationDefaults = {
    email_high_risk_alerts: true,
    email_session_reminders: true
  };

  let notificationPreferences = { ...notificationDefaults };

  // ============================================================
  // FEEDBACK
  // ============================================================

  function showFeedback(message, isError = false) {
    $('#scheduleFeedback')
      .text(message)
      .toggleClass('error', isError);
  }

  function showDrawerFeedback(message) {
    $('#drawerFeedback').text(message);
  }

  function getApiError(xhr) {
    return xhr.responseJSON?.message ||
      'The request could not be completed. Please try again.';
  }

  // ============================================================
  // CSRF
  // ============================================================

  function getCsrfToken() {
    if (csrfToken) {
      return $.Deferred().resolve(csrfToken).promise();
    }

    return $.ajax({
      url: API.csrf,
      method: 'GET',
      dataType: 'json'
    }).then(function (response) {
      if (!response.success || !response.data?.csrf_token) {
        return $.Deferred().reject().promise();
      }

      csrfToken = response.data.csrf_token;
      return csrfToken;
    });
  }

  // ============================================================
  // NOTIFICATION PREFERENCES
  // ============================================================

  function renderNotificationPreferences() {
    $('#toggleHighRiskAlerts')
      .prop('checked', notificationPreferences.email_high_risk_alerts);

    $('#toggleSessionReminders')
      .prop('checked', notificationPreferences.email_session_reminders);
  }

  function loadNotificationPreferences() {
    isLoadingPreferences = true;

    $('#toggleHighRiskAlerts, #toggleSessionReminders')
      .prop('disabled', true);

    $.ajax({
      url: API.notifications,
      method: 'GET',
      dataType: 'json',
      cache: false
    })
    .done(function (response) {
      if (!response.success || !response.data) {
        console.error(
          response.message || 'Unable to load notification preferences.'
        );
        return;
      }

      notificationPreferences = {
        email_high_risk_alerts:
          response.data.email_high_risk_alerts === true,

        email_session_reminders:
          response.data.email_session_reminders === true
      };

      renderNotificationPreferences();
    })
    .fail(function (xhr) {
      console.error(
        'Unable to load notification preferences:',
        getApiError(xhr)
      );
    })
    .always(function () {
      isLoadingPreferences = false;

      $('#toggleHighRiskAlerts, #toggleSessionReminders')
        .prop('disabled', false);
    });
  }

  function saveNotificationPreference(key, value, $toggle) {
    if (isLoadingPreferences || isSavingPreferences) {
      renderNotificationPreferences();
      return;
    }

    const previousValue = notificationPreferences[key];

    notificationPreferences[key] = value;

    isSavingPreferences = true;

    $('#toggleHighRiskAlerts, #toggleSessionReminders')
      .prop('disabled', true);

    getCsrfToken()
      .then(function (token) {
        return $.ajax({
          url: API.notifications,
          method: 'PUT',
          contentType: 'application/json',
          dataType: 'json',
          headers: {
            'X-CSRF-Token': token
          },
          data: JSON.stringify(notificationPreferences)
        });
      })
      .done(function (response) {
        if (!response.success || !response.data) {
          notificationPreferences[key] = previousValue;
          renderNotificationPreferences();

          alert(response.message || 'Unable to save notification preference.');
          return;
        }

        notificationPreferences = {
          email_high_risk_alerts:
            response.data.email_high_risk_alerts === true,

          email_session_reminders:
            response.data.email_session_reminders === true
        };

        renderNotificationPreferences();
      })
      .fail(function (xhr) {
        notificationPreferences[key] = previousValue;
        renderNotificationPreferences();

        alert(getApiError(xhr));
      })
      .always(function () {
        isSavingPreferences = false;

        $('#toggleHighRiskAlerts, #toggleSessionReminders')
          .prop('disabled', false);
      });
  }

  $('#toggleHighRiskAlerts').on('change', function () {
    saveNotificationPreference(
      'email_high_risk_alerts',
      $(this).is(':checked'),
      $(this)
    );
  });

  $('#toggleSessionReminders').on('change', function () {
    saveNotificationPreference(
      'email_session_reminders',
      $(this).is(':checked'),
      $(this)
    );
  });

  // ============================================================
  // WEEKLY SCHEDULES
  // ============================================================

  function formatTime(time) {
    const [hours, minutes] = time.split(':').map(Number);
    const suffix = hours >= 12 ? 'PM' : 'AM';
    const displayHour = hours % 12 || 12;

    return `${displayHour}:${String(minutes).padStart(2, '0')} ${suffix}`;
  }

  function normalizeSchedule(schedule) {
    return {
      id: Number(schedule.id),
      day: Number(schedule.day_of_week),
      start: schedule.start_time.substring(0, 5),
      end: schedule.end_time.substring(0, 5),
      active: schedule.is_active === true ||
              schedule.is_active === 't' ||
              schedule.is_active === 1
    };
  }

  function loadSchedules() {
    isLoading = true;
    showFeedback('Loading your saved schedules...');

    $('#scheduleGrid button').prop('disabled', true);

    $.ajax({
      url: API.schedule,
      method: 'GET',
      dataType: 'json'
    })
    .done(function (response) {
      if (!response.success) {
        showFeedback(response.message || 'Unable to load schedules.', true);
        return;
      }

      schedules = (response.data.schedules || []).map(normalizeSchedule);

      renderSchedules();

      showFeedback(
        schedules.length
          ? 'Your saved schedules have been loaded.'
          : 'No consultation schedules configured yet.'
      );
    })
    .fail(function (xhr) {
      showFeedback(getApiError(xhr), true);
    })
    .always(function () {
      isLoading = false;
      $('#scheduleGrid button').prop('disabled', false);
    });
  }

  function saveSchedules() {
    if (isSaving || isLoading) {
      return $.Deferred().reject().promise();
    }

    isSaving = true;

    $('#btnSaveSchedule, #btnDeleteSchedule, #btnAddSchedule')
      .prop('disabled', true);

    showDrawerFeedback('Saving schedule...');

    const payload = {
      schedules: schedules.map(schedule => ({
        day_of_week: schedule.day,
        start_time: schedule.start,
        end_time: schedule.end,
        is_active: schedule.active
      }))
    };

    return getCsrfToken()
      .then(function (token) {
        return $.ajax({
          url: API.schedule,
          method: 'PUT',
          contentType: 'application/json',
          dataType: 'json',
          headers: {
            'X-CSRF-Token': token
          },
          data: JSON.stringify(payload)
        });
      })
      .then(function (response) {
        if (!response.success) {
          return $.Deferred().reject({
            responseJSON: response
          }).promise();
        }

        schedules = (response.data.schedules || []).map(normalizeSchedule);

        renderSchedules();

        showFeedback('Schedules successfully saved to the database.');
        closeDrawer();

        return response;
      })
      .fail(function (xhr) {
        showDrawerFeedback(getApiError(xhr));
        showFeedback(getApiError(xhr), true);
      })
      .always(function () {
        isSaving = false;

        $('#btnSaveSchedule, #btnDeleteSchedule, #btnAddSchedule')
          .prop('disabled', false);

        $('.btn-add-day-schedule').prop('disabled', false);
      });
  }

  function openDrawer(schedule = null, selectedDay = 1) {
    $('#scheduleEditorForm')[0].reset();
    showDrawerFeedback('');
    $('#scheduleId').val('');

    if (schedule) {
      $('#drawerTitle').text('Edit Schedule');
      $('#scheduleId').val(schedule.id);
      $('#scheduleDay').val(schedule.day);
      $('#scheduleStart').val(schedule.start);
      $('#scheduleEnd').val(schedule.end);
      $('#scheduleActive').prop('checked', schedule.active);

      $('#scheduleActiveField').show();
      $('#btnDeleteSchedule').show();
    } else {
      $('#drawerTitle').text('Add Schedule');
      $('#scheduleDay').val(selectedDay);
      $('#scheduleStart').val('08:00');
      $('#scheduleEnd').val('12:00');

      $('#scheduleActiveField').hide();
      $('#btnDeleteSchedule').hide();
    }

    $drawer.addClass('open');
    $overlay.addClass('open');
    $('body').addClass('drawer-open');
  }

  function closeDrawer() {
    $drawer.removeClass('open');
    $overlay.removeClass('open');
    $('body').removeClass('drawer-open');
  }

  function renderSchedules() {
    $('.schedule-period-list').empty();

    $('.schedule-day').each(function () {
      const $day = $(this);
      const dayNumber = Number($day.data('day'));

      const daySchedules = schedules
        .filter(schedule => schedule.day === dayNumber)
        .sort((a, b) => a.start.localeCompare(b.start));

      $day.find('.schedule-day-count').text(
        `${daySchedules.length} ${
          daySchedules.length === 1 ? 'schedule' : 'schedules'
        }`
      );

      if (!daySchedules.length) {
        $day.find('.schedule-period-list').html(
          '<div class="schedule-empty">No schedules configured</div>'
        );
        return;
      }

      daySchedules.forEach(schedule => {
        const $card = $('<button>', {
          type: 'button',
          class: 'schedule-period-card'
        });

        const $info = $('<span>', {
          class: 'schedule-period-info'
        });

        $('<strong>', {
          class: 'schedule-period-time',
          text: `${formatTime(schedule.start)} – ${formatTime(schedule.end)}`
        }).appendTo($info);

        $('<small>', {
          class: 'schedule-period-status',
          text: schedule.active ? 'Consultation hours' : 'Inactive'
        }).appendTo($info);

        $('<span>', {
          class: 'schedule-period-edit',
          text: '✎',
          'aria-hidden': 'true'
        }).appendTo($card);

        if (!schedule.active) {
          $card.addClass('schedule-period-inactive');
        }

        $card.prepend($info);

        $card.on('click', function () {
          openDrawer(schedule);
        });

        $day.find('.schedule-period-list').append($card);
      });
    });
  }

  function hasOverlap(day, start, end, excludedId = null) {
    return schedules.some(schedule => {
      if (
        schedule.day !== day ||
        String(schedule.id) === String(excludedId)
      ) {
        return false;
      }

      return start < schedule.end && end > schedule.start;
    });
  }

  // ============================================================
  // SCHEDULE EVENT HANDLERS
  // ============================================================

  $('#btnAddSchedule').on('click', function () {
    if (!isLoading && !isSaving) {
      openDrawer();
    }
  });

  $('#btnCloseScheduleDrawer, #scheduleDrawerOverlay')
    .on('click', closeDrawer);

  $(document).on('keydown', function (event) {
    if (event.key === 'Escape') {
      closeDrawer();
    }
  });

  $('#scheduleEditorForm').on('submit', function (event) {
    event.preventDefault();

    if (isSaving || isLoading) return;

    const id = $('#scheduleId').val();
    const day = Number($('#scheduleDay').val());
    const start = $('#scheduleStart').val();
    const end = $('#scheduleEnd').val();
    const active = $('#scheduleActive').is(':checked');

    if (!start || !end || end <= start) {
      showDrawerFeedback('End time must be later than start time.');
      return;
    }

    if (hasOverlap(day, start, end, id || null)) {
      showDrawerFeedback(
        'This schedule overlaps another schedule on that day.'
      );
      return;
    }

    const previousSchedules = schedules.map(schedule => ({ ...schedule }));

    if (id) {
      const existing = schedules.find(
        schedule => String(schedule.id) === String(id)
      );

      if (existing) {
        existing.day = day;
        existing.start = start;
        existing.end = end;
        existing.active = active;
      }
    } else {
      schedules.push({
        id: null,
        day,
        start,
        end,
        active: true
      });
    }

    saveSchedules().fail(function () {
      schedules = previousSchedules;
      renderSchedules();
    });
  });

  $('#btnDeleteSchedule').on('click', function () {
    if (isSaving || isLoading) return;

    const id = $('#scheduleId').val();

    if (!id) return;

    const previousSchedules = schedules.map(schedule => ({ ...schedule }));

    schedules = schedules.filter(
      schedule => String(schedule.id) !== String(id)
    );

    saveSchedules().fail(function () {
      schedules = previousSchedules;
      renderSchedules();
    });
  });

  // ============================================================
  // INITIALIZATION
  // ============================================================

  loadNotificationPreferences();
  loadSchedules();
});
