
$(document).ready(function () {
    const API = {
        appointments: '/php/api/appointments/list.php',
        cancel: '/php/api/appointments/cancel.php',
        respond: '/php/api/appointments/respond.php',
        csrf: '/php/api/auth/csrf.php'
    };

    let appointments = [];
    let currentWeekStart = getMonday(new Date());
    let selectedAppointment = null;
    let csrfToken = null;

    const $calendar = $('#weeklyCalendarGrid');
    const $weekLabel = $('#weekRangeLabel');
    const $modal = $('#appointmentModal');
    const $modalBody = $('#appointmentModalBody');
    const $cancelButton = $('#btnCancelAppointment');

    // Create Accept and Decline buttons.
    const $responseActions = $('<div>', {
        id: 'appointmentResponseActions',
        class: 'appointment-response-actions'
    });

    const $approveButton = $('<button>', {
        id: 'btnApproveAppointment',
        type: 'button',
        class: 'btn calendar-response-button calendar-accept-button',
        text: 'Accept'
    });

    const $declineButton = $('<button>', {
        id: 'btnDeclineAppointment',
        type: 'button',
        class: 'btn calendar-response-button calendar-decline-button',
        text: 'Decline'
    });

    $responseActions.append($approveButton, $declineButton);

    // Keep all appointment actions inside the same horizontal row.
    $cancelButton.before($responseActions);

    function getMonday(date) {
        const result = new Date(date);
        result.setHours(0, 0, 0, 0);

        const day = result.getDay();
        result.setDate(result.getDate() + (day === 0 ? -6 : 1 - day));

        return result;
    }

    function formatDate(date) {
        return date.toLocaleDateString('en-US', {
            month: 'short',
            day: 'numeric'
        });
    }

    function formatTime(value) {
        return new Date(value).toLocaleTimeString('en-US', {
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function formatDateTime(value) {
        return new Date(value).toLocaleString('en-US', {
            month: 'long',
            day: 'numeric',
            year: 'numeric',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function getDateKey(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');

        return `${year}-${month}-${day}`;
    }

    function getWeekEnd() {
        const end = new Date(currentWeekStart);
        end.setDate(end.getDate() + 6);
        return end;
    }

    function updateWeekLabel() {
        $weekLabel.text(
            `${formatDate(currentWeekStart)} – ${formatDate(getWeekEnd())}`
        );
    }

    function loadCsrfToken() {
        return $.ajax({
            url: API.csrf,
            method: 'GET',
            dataType: 'json',
            cache: false
        }).then(function (response) {
            if (!response.success || !response.data?.csrf_token) {
                return $.Deferred()
                    .reject('Unable to retrieve CSRF token.')
                    .promise();
            }

            csrfToken = response.data.csrf_token;
        });
    }

    function loadAppointments() {
        $calendar.html(
            '<p class="loading-state">Loading appointments...</p>'
        );

        return $.ajax({
            url: API.appointments,
            method: 'GET',
            dataType: 'json',
            cache: false
        })
        .done(function (response) {
            if (!response.success) {
                $calendar.html(
                    '<p class="error-state">Unable to load appointments.</p>'
                );
                return;
            }

            appointments = (response.data?.appointments || [])
                .filter(function (appointment) {
                    return ['pending', 'approved'].includes(appointment.status);
                });

            renderCalendar();
        })
        .fail(function (xhr) {
            console.error(
                'Calendar loading error:',
                xhr.responseJSON?.message || xhr.statusText
            );

            $calendar.html(
                '<p class="error-state">Unable to load appointments. Please refresh the page.</p>'
            );
        });
    }

    function renderCalendar() {
        $calendar.empty();
        updateWeekLabel();

        for (let i = 0; i < 7; i++) {
            const day = new Date(currentWeekStart);
            day.setDate(day.getDate() + i);

            const dateKey = getDateKey(day);

            const dayAppointments = appointments.filter(function (appointment) {
                return getDateKey(new Date(appointment.starts_at)) === dateKey;
            });

            const $dayColumn = $('<div>', {
                class: 'calendar-day-column'
            });

            $('<div>', {
                class: 'calendar-day-heading',
                text: day.toLocaleDateString('en-US', {
                    weekday: 'short'
                })
            }).appendTo($dayColumn);

            $('<div>', {
                class: 'calendar-day-date',
                text: formatDate(day)
            }).appendTo($dayColumn);

            if (dayAppointments.length === 0) {
                $('<p>', {
                    class: 'calendar-empty-message',
                    text: 'No sessions'
                }).appendTo($dayColumn);
            }

            dayAppointments.forEach(function (appointment) {
                const $session = $('<button>', {
                    type: 'button',
                    class: 'calendar-session'
                });

                $('<div>', {
                    class: 'calendar-session-time',
                    text: formatTime(appointment.starts_at)
                }).appendTo($session);

                $('<div>', {
                    class: 'calendar-session-student',
                    text: appointment.anonymous_student_id
                }).appendTo($session);

                $('<span>', {
                    class: `calendar-session-status ${appointment.status}`,
                    text: appointment.status.toUpperCase()
                }).appendTo($session);

                $session.on('click', function () {
                    openAppointmentModal(appointment);
                });

                $dayColumn.append($session);
            });

            $calendar.append($dayColumn);
        }
    }

    function openAppointmentModal(appointment) {
        selectedAppointment = appointment;
        $modalBody.empty();

        const details = [
            ['Student', appointment.anonymous_student_id],
            ['Date', formatDateTime(appointment.starts_at)],
            ['End', formatDateTime(appointment.ends_at)],
            ['Status', appointment.status.toUpperCase()],
            ['Appointment ID', appointment.id]
        ];

        details.forEach(function (detail) {
            const $row = $('<div>', {
                class: 'appointment-detail-row'
            });

            $('<strong>').text(detail[0] + ': ').appendTo($row);
            $('<span>').text(detail[1]).appendTo($row);

            $modalBody.append($row);
        });

        // Counselor notes are only requested for pending appointments.
        if (appointment.status === 'pending') {
            $('<label>', {
                class: 'appointment-notes-label',
                for: 'counselorAppointmentNotes',
                text: 'Counselor Notes (Optional)'
            }).appendTo($modalBody);

            $('<textarea>', {
                id: 'counselorAppointmentNotes',
                class: 'appointment-notes-input',
                rows: 3,
                maxlength: 2000,
                placeholder: 'Add notes for this appointment...'
            }).appendTo($modalBody);
        }

        const isPending = appointment.status === 'pending';
        const isApproved = appointment.status === 'approved';

        // Pending: Accept | Decline | Close
        // Approved: Cancel Session | Close
        $responseActions.toggle(isPending);
        $cancelButton.toggle(isApproved);

        $modal.attr('aria-hidden', 'false').css('display', 'flex');
    }

    function closeAppointmentModal() {
        selectedAppointment = null;
        $modal.attr('aria-hidden', 'true').css('display', 'none');
    }

    function setActionButtonsDisabled(disabled) {
        $approveButton.prop('disabled', disabled);
        $declineButton.prop('disabled', disabled);
        $cancelButton.prop('disabled', disabled);

        if (disabled) {
            $approveButton.text('Processing...');
            $declineButton.text('Processing...');
        } else {
            $approveButton.text('Accept');
            $declineButton.text('Decline');
            $cancelButton.text('Cancel Session');
        }
    }

    function respondToAppointment(action) {
        if (!selectedAppointment || !csrfToken) {
            alert('Unable to process appointment. Please refresh the page.');
            return;
        }

        const appointmentId = selectedAppointment.id;
        const actionLabel = action === 'approve' ? 'accept' : 'decline';

        if (!confirm(`Are you sure you want to ${actionLabel} this appointment?`)) {
            return;
        }

        const notes = $('#counselorAppointmentNotes').val()?.trim() || null;

        setActionButtonsDisabled(true);

        $.ajax({
            url: API.respond,
            method: 'POST',
            contentType: 'application/json',
            dataType: 'json',
            headers: {
                'X-CSRF-Token': csrfToken
            },
            data: JSON.stringify({
                appointment_id: appointmentId,
                action: action,
                counselor_notes: notes
            })
        })
        .done(function (response) {
            if (!response.success) {
                alert(response.message || 'Unable to process appointment.');
                return;
            }

            alert(response.message || 'Appointment updated successfully.');

            closeAppointmentModal();
            loadAppointments();
        })
        .fail(function (xhr) {
            alert(
                xhr.responseJSON?.message ||
                'Unable to process appointment.'
            );
        })
        .always(function () {
            setActionButtonsDisabled(false);
        });
    }

    function cancelAppointment() {
        if (!selectedAppointment || !csrfToken) {
            alert('Unable to cancel appointment. Please refresh the page.');
            return;
        }

        const appointmentId = selectedAppointment.id;

        if (!confirm('Are you sure you want to cancel this appointment?')) {
            return;
        }

        $cancelButton
            .prop('disabled', true)
            .text('Cancelling...');

        $.ajax({
            url: API.cancel,
            method: 'POST',
            contentType: 'application/json',
            dataType: 'json',
            headers: {
                'X-CSRF-Token': csrfToken
            },
            data: JSON.stringify({
                appointment_id: appointmentId
            })
        })
        .done(function (response) {
            if (!response.success) {
                alert(response.message || 'Unable to cancel appointment.');
                return;
            }

            alert(response.message || 'Appointment cancelled successfully.');

            closeAppointmentModal();
            loadAppointments();
        })
        .fail(function (xhr) {
            alert(
                xhr.responseJSON?.message ||
                'Unable to cancel appointment.'
            );
        })
        .always(function () {
            $cancelButton
                .prop('disabled', false)
                .text('Cancel Session');
        });
    }

    $('#btnPrevWeek').on('click', function () {
        currentWeekStart.setDate(currentWeekStart.getDate() - 7);
        renderCalendar();
    });

    $('#btnNextWeek').on('click', function () {
        currentWeekStart.setDate(currentWeekStart.getDate() + 7);
        renderCalendar();
    });

    $('#btnCloseAppointmentModal').on('click', closeAppointmentModal);

    $modal.on('click', function (event) {
        if (event.target === this) {
            closeAppointmentModal();
        }
    });

    $cancelButton.on('click', cancelAppointment);

    $approveButton.on('click', function () {
        respondToAppointment('approve');
    });

    $declineButton.on('click', function () {
        respondToAppointment('decline');
    });

    // Initialize calendar.
    loadCsrfToken()
        .done(function () {
            loadAppointments();
        })
        .fail(function (error) {
            console.error('Calendar initialization error:', error);

            $calendar.html(
                '<p class="error-state">Unable to initialize calendar. Please refresh the page.</p>'
            );
        });
});
