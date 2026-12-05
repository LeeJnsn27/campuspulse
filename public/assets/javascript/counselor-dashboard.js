
$(document).ready(function () {
    initializeEscalationsModal();
    initializeEscalationActions();
    initializeSchedulingModal();
    loadCounselorDashboard();
});

const COUNSELOR_API = {
    me: '/php/api/auth/me.php',
    alerts: '/php/api/counselor/alerts.php',
    analytics: '/php/api/counselor/analytics.php',
    appointments: '/php/api/appointments/list.php',
    claimAlert: '/php/api/counselor/claim-alert.php',
    scheduleEscalation: '/php/api/appointments/schedule-escalation.php',
    resolveAlert: '/php/api/counselor/resolve-alert.php'
};

const ALERT_PREVIEW_LIMIT = 5;
const ALERTS_PER_PAGE = 10;

let counselorCsrfToken = null;
let counselorUserId = null;
let counselorDisplayName = 'Counselor';

let activeEscalation = null;
let counselorAlerts = [];
let schedulingEscalation = null;

let allEscalationsPage = 1;
let allEscalationsTotalPages = 1;
let allEscalationsModalOpen = false;


/* =========================================
   DATE HELPERS
========================================= */

function parseDatabaseDate(value) {
    if (!value) return null;

    let normalized = String(value).replace(' ', 'T');

    normalized = normalized.replace(
        /([+-]\d{2})$/,
        '$1:00'
    );

    const date = new Date(normalized);

    return Number.isNaN(date.getTime()) ? null : date;
}

function escapeHtml(value) {
    return $('<div>').text(value ?? '').html();
}

function getLocalDateString(date = new Date()) {
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');

    return `${year}-${month}-${day}`;
}

function getNextFullHour() {
    const date = new Date();

    date.setMinutes(0, 0, 0);
    date.setHours(date.getHours() + 1);

    return date;
}

function addOneHourToTime(time) {
    if (!time || !/^\d{2}:\d{2}$/.test(time)) {
        return '';
    }

    const [hours, minutes] = time.split(':').map(Number);
    const totalMinutes = hours * 60 + minutes + 60;

    if (totalMinutes >= 24 * 60) {
        return '';
    }

    const endHours = Math.floor(totalMinutes / 60);
    const endMinutes = totalMinutes % 60;

    return (
        String(endHours).padStart(2, '0') +
        ':' +
        String(endMinutes).padStart(2, '0')
    );
}

function toOffsetDateTime(dateValue, timeValue) {
    const localDate = new Date(`${dateValue}T${timeValue}:00`);

    if (Number.isNaN(localDate.getTime())) {
        return null;
    }

    const offsetMinutes = -localDate.getTimezoneOffset();
    const sign = offsetMinutes >= 0 ? '+' : '-';
    const absoluteOffset = Math.abs(offsetMinutes);

    const offsetHours = String(
        Math.floor(absoluteOffset / 60)
    ).padStart(2, '0');

    const offsetRemainder = String(
        absoluteOffset % 60
    ).padStart(2, '0');

    return (
        `${dateValue}T${timeValue}:00` +
        `${sign}${offsetHours}:${offsetRemainder}`
    );
}

function formatAlertDate(value) {
    const date = parseDatabaseDate(value);

    if (!date) return 'Date unavailable';

    return date.toLocaleString('en-PH', {
        dateStyle: 'medium',
        timeStyle: 'short'
    });
}


/* =========================================
   DASHBOARD INITIALIZATION
========================================= */

function loadCounselorDashboard() {
    loadCsrfToken()
        .done(function () {
            loadCounselorAlerts();
            loadCounselorAnalytics();
            loadCounselorAppointments();
        })
        .fail(function (xhr, status, error) {
            console.error(
                'Unable to retrieve counselor session:',
                error || xhr.responseJSON?.message || xhr.statusText
            );

            $('#escalationsList').text(
                'Unable to verify counselor session.'
            );

            $('#kpiOpenAlerts').text('Unavailable');
            $('#kpiAvgMood').text('Unavailable');
            $('#kpiWeeklyCheckins').text('Unavailable');
            $('#kpiSessionsToday').text('Unavailable');
        });
}

function loadCsrfToken() {
    const deferred = $.Deferred();

    $.ajax({
        url: COUNSELOR_API.me,
        method: 'GET',
        dataType: 'json',
        cache: false
    })
    .done(function (response) {
        if (
            !response ||
            response.success !== true ||
            !response.data ||
            !response.data.csrf_token ||
            !response.data.user ||
            !response.data.user.id
        ) {
            counselorCsrfToken = null;
            counselorUserId = null;

            console.error(
                'Invalid counselor session response:',
                response
            );

            deferred.reject({
                responseJSON: {
                    message: 'Invalid counselor session response.'
                }
            });

            return;
        }

        const userId = Number(response.data.user.id);

        if (!Number.isSafeInteger(userId) || userId <= 0) {
            counselorCsrfToken = null;
            counselorUserId = null;

            deferred.reject({
                responseJSON: {
                    message: 'Invalid counselor user ID.'
                }
            });

            return;
        }

        counselorCsrfToken = response.data.csrf_token;
        counselorUserId = userId;

        counselorDisplayName =
            response.data.user.display_name || 'Counselor';

        deferred.resolve(response);
    })
    .fail(function (xhr) {
        counselorCsrfToken = null;
        counselorUserId = null;

        console.error(
            'Counselor session request failed:',
            xhr.responseJSON?.message || xhr.statusText
        );

        deferred.reject(xhr);
    });

    return deferred.promise();
}


/* =========================================
   CRISIS ALERTS
========================================= */

function loadCounselorAlerts() {
    return $.ajax({
        url: COUNSELOR_API.alerts,
        method: 'GET',
        data: {
            page: 1,
            per_page: ALERT_PREVIEW_LIMIT
        },
        dataType: 'json',
        cache: false,

        success: function (response) {
            if (!response.success) {
                $('#escalationsList').text(
                    'Unable to load escalations.'
                );

                console.error(response.message);
                return;
            }

            const alerts = response.data.alerts || [];

            cacheCounselorAlerts(alerts);
            renderCounselorAlerts(alerts);

            $('#kpiOpenAlerts').text(
                response.data.count ?? alerts.length
            );

            refreshActiveEscalationFromCache();
        },

        error: function (xhr) {
            console.error(
                'Unable to retrieve counselor alerts:',
                xhr.responseJSON?.message || xhr.statusText
            );

            $('#escalationsList').text(
                'Unable to load escalations.'
            );

            $('#kpiOpenAlerts').text('Unavailable');
        }
    });
}

function cacheCounselorAlerts(alerts) {
    alerts.forEach(function (alert) {
        const existingIndex = counselorAlerts.findIndex(function (item) {
            return Number(item.id) === Number(alert.id);
        });

        if (existingIndex >= 0) {
            counselorAlerts[existingIndex] = {
                ...counselorAlerts[existingIndex],
                ...alert
            };
        } else {
            counselorAlerts.push(alert);
        }
    });
}

function updateCachedAlert(updatedAlert) {
    if (!updatedAlert || !updatedAlert.id) return;

    const existingIndex = counselorAlerts.findIndex(function (item) {
        return Number(item.id) === Number(updatedAlert.id);
    });

    if (existingIndex >= 0) {
        counselorAlerts[existingIndex] = {
            ...counselorAlerts[existingIndex],
            ...updatedAlert
        };
    } else {
        counselorAlerts.push(updatedAlert);
    }
}

function refreshActiveEscalationFromCache() {
    if (!activeEscalation) return;

    const updatedAlert = counselorAlerts.find(function (item) {
        return Number(item.id) === Number(activeEscalation.id);
    });

    if (updatedAlert) {
        activeEscalation = updatedAlert;

        // Update the drawer contents only if it is open.
        if ($('#escalationDrawer').hasClass('active')) {
            renderEscalationDrawer(updatedAlert);
        }
    }
}

function getCounselorStatusLabel(status) {
    const labels = {
        open: 'Unclaimed',
        assigned: 'Claimed',
        in_progress: 'In progress',
        closed: 'Closed'
    };

    return labels[status] || 'Unknown';
}

function getAssignmentLabel(alert) {
    if (alert.assigned_counselor_name) {
        return `Assigned to: ${alert.assigned_counselor_name}`;
    }

    if (alert.counselor_status === 'open') {
        return 'Available to claim';
    }

    return 'No counselor information available';
}

function renderCounselorAlerts(alerts) {
    const $list = $('#escalationsList');

    $list.empty();

    if (!alerts.length) {
        $list.append(
            $('<p>')
                .css('color', 'var(--text-muted)')
                .text('No active escalations.')
        );

        return;
    }

    alerts.forEach(function (alert) {
        const $card = $('<div>')
            .addClass('escalation-item')
            .css({
                padding: '12px',
                marginBottom: '10px',
                border: '1px solid var(--border-color)',
                borderRadius: '10px',
                cursor: 'pointer'
            })
            .attr('role', 'button')
            .attr('tabindex', '0')
            .attr('data-alert-id', alert.id);

        const $heading = $('<div>')
            .css({
                display: 'flex',
                justifyContent: 'space-between',
                gap: '10px',
                marginBottom: '6px'
            });

        $heading.append(
            $('<strong>').text('Alert #' + alert.id)
        );

        $heading.append(
            $('<span>')
                .css({
                    fontSize: '0.72rem',
                    color: 'var(--text-muted)'
                })
                .text(formatAlertDate(alert.created_at))
        );

        $card.append($heading);

        $card.append(
            $('<div>')
                .css({
                    fontSize: '0.82rem',
                    color: 'var(--text-muted)'
                })
                .text(formatTriggerCategory(alert.trigger_category))
        );

        $card.append(
            $('<div>')
                .css({
                    fontSize: '0.72rem',
                    marginTop: '6px',
                    color: 'var(--text-muted)'
                })
                .text('Student-confirmed support request')
        );

        $card.append(
            $('<div>')
                .css({
                    fontSize: '0.72rem',
                    marginTop: '6px'
                })
                .text(
                    `${getCounselorStatusLabel(alert.counselor_status)} · ${getAssignmentLabel(alert)}`
                )
        );

        $list.append($card);
    });
}

function formatTriggerCategory(category) {
    if (!category) return 'Unspecified concern';

    return String(category)
        .replace(/[_-]+/g, ' ')
        .replace(/\b\w/g, function (character) {
            return character.toUpperCase();
        });
}


/* =========================================
   ALL ESCALATIONS MODAL
========================================= */

function initializeEscalationsModal() {
    const $modal = $('<div>', {
        id: 'allEscalationsModal',
        class: 'modal-backdrop all-escalations-backdrop',
        'aria-hidden': 'true'
    });

    const $panel = $('<div>', {
        class: 'modal-panel all-escalations-panel'
    });

    const $header = $('<div>', {
        class: 'all-escalations-header'
    });

    const $headingGroup = $('<div>');

    $('<h2>', {
        text: 'All Active Escalations'
    }).appendTo($headingGroup);

    $('<p>', {
        id: 'allEscalationsCount',
        class: 'all-escalations-count',
        text: 'Loading escalations...'
    }).appendTo($headingGroup);

    const $closeButton = $('<button>', {
        id: 'btnCloseAllEscalations',
        type: 'button',
        class: 'btn',
        text: 'Close'
    });

    $header.append($headingGroup, $closeButton);

    const $list = $('<div>', {
        id: 'allEscalationsList',
        class: 'all-escalations-list'
    });

    const $pagination = $('<div>', {
        class: 'all-escalations-pagination'
    });

    const $previousButton = $('<button>', {
        id: 'btnPreviousEscalations',
        type: 'button',
        class: 'btn',
        text: 'Previous'
    });

    const $pageLabel = $('<span>', {
        id: 'allEscalationsPageLabel',
        text: 'Page 1 of 1'
    });

    const $nextButton = $('<button>', {
        id: 'btnNextEscalations',
        type: 'button',
        class: 'btn',
        text: 'Next'
    });

    $pagination.append(
        $previousButton,
        $pageLabel,
        $nextButton
    );

    $panel.append(
        $header,
        $list,
        $pagination
    );

    $modal.append($panel);

    $('body').append($modal);

    $('#btnViewAllEscalations').on('click', function () {
        openAllEscalationsModal();
    });

    $closeButton.on('click', closeAllEscalationsModal);

    $modal.on('click', function (event) {
        if (event.target === this) {
            closeAllEscalationsModal();
        }
    });

    $previousButton.on('click', function () {
        if (allEscalationsPage > 1) {
            loadAllEscalations(allEscalationsPage - 1);
        }
    });

    $nextButton.on('click', function () {
        if (allEscalationsPage < allEscalationsTotalPages) {
            loadAllEscalations(allEscalationsPage + 1);
        }
    });
}

function openAllEscalationsModal() {
    allEscalationsModalOpen = true;
    allEscalationsPage = 1;

    $('#allEscalationsModal')
        .css('display', 'flex')
        .attr('aria-hidden', 'false');

    loadAllEscalations(1);
}

function closeAllEscalationsModal() {
    allEscalationsModalOpen = false;

    $('#allEscalationsModal')
        .hide()
        .attr('aria-hidden', 'true');
}

function loadAllEscalations(page) {
    const $list = $('#allEscalationsList');

    $list.empty().append(
        $('<p>')
            .addClass('all-escalations-loading')
            .text('Loading escalations...')
    );

    $('#btnPreviousEscalations, #btnNextEscalations')
        .prop('disabled', true);

    $.ajax({
        url: COUNSELOR_API.alerts,
        method: 'GET',
        data: {
            page: page,
            per_page: ALERTS_PER_PAGE
        },
        dataType: 'json',
        cache: false,

        success: function (response) {
            if (!response.success) {
                $list.empty().text('Unable to load escalations.');
                console.error(response.message);
                return;
            }

            const alerts = response.data.alerts || [];
            const pagination = response.data.pagination || {};

            allEscalationsPage = pagination.current_page || page;

            allEscalationsTotalPages = Math.max(
                1,
                pagination.total_pages || 1
            );

            cacheCounselorAlerts(alerts);
            renderAllEscalations(alerts);

            $('#allEscalationsCount').text(
                `${pagination.total ?? response.data.count ?? 0} active escalations`
            );

            updateEscalationsPagination(pagination);
            refreshActiveEscalationFromCache();
        },

        error: function (xhr) {
            console.error(
                'Unable to retrieve all escalations:',
                xhr.responseJSON?.message || xhr.statusText
            );

            $list.empty().text('Unable to load escalations.');

            $('#allEscalationsCount').text(
                'Unable to retrieve total count.'
            );

            $('#btnPreviousEscalations, #btnNextEscalations')
                .prop('disabled', true);
        }
    });
}

function renderAllEscalations(alerts) {
    const $list = $('#allEscalationsList');

    $list.empty();

    if (!alerts.length) {
        $list.append(
            $('<p>')
                .addClass('all-escalations-empty')
                .text('There are no active escalations.')
        );

        return;
    }

    alerts.forEach(function (alert) {
        const $card = $('<div>')
            .addClass('all-escalation-item escalation-item')
            .attr({
                role: 'button',
                tabindex: '0',
                'data-alert-id': alert.id
            });

        const $heading = $('<div>')
            .addClass('all-escalation-heading');

        $('<strong>')
            .text('Alert #' + alert.id)
            .appendTo($heading);

        $('<span>')
            .text(formatAlertDate(alert.created_at))
            .appendTo($heading);

        $card.append($heading);

        $('<div>')
            .addClass('all-escalation-category')
            .text(formatTriggerCategory(alert.trigger_category))
            .appendTo($card);

        $('<div>')
            .addClass('all-escalation-description')
            .text('Student-confirmed support request')
            .appendTo($card);

        $('<div>')
            .addClass('all-escalation-description')
            .text(
                `${getCounselorStatusLabel(alert.counselor_status)} · ${getAssignmentLabel(alert)}`
            )
            .appendTo($card);

        $list.append($card);
    });
}

function updateEscalationsPagination(pagination) {
    const currentPage = pagination.current_page || 1;
    const totalPages = Math.max(1, pagination.total_pages || 1);

    allEscalationsPage = currentPage;
    allEscalationsTotalPages = totalPages;

    $('#allEscalationsPageLabel').text(
        `Page ${currentPage} of ${totalPages}`
    );

    $('#btnPreviousEscalations').prop(
        'disabled',
        !pagination.has_previous
    );

    $('#btnNextEscalations').prop(
        'disabled',
        !pagination.has_next
    );
}


/* =========================================
   ALERT DETAIL DRAWER
========================================= */

$(document).on('click', '.escalation-item', function () {
    const alertId = Number($(this).attr('data-alert-id'));

    openEscalationDrawer(alertId);
});

$(document).on('keydown', '.escalation-item', function (event) {
    if (event.key !== 'Enter' && event.key !== ' ') return;

    event.preventDefault();

    const alertId = Number($(this).attr('data-alert-id'));

    openEscalationDrawer(alertId);
});

function openEscalationDrawer(alertId) {
    const alert = counselorAlerts.find(function (item) {
        return Number(item.id) === alertId;
    });

    if (!alert) return;

    activeEscalation = alert;

    renderEscalationDrawer(alert);

    // Use the CSS active class to show the drawer.
    // Do not force display:flex here.
    $('#escalationDrawer')
        .addClass('active')
        .attr('aria-hidden', 'false');
}

function renderEscalationDrawer(alert) {
    const $content = $('#drawerContent');

    $content.empty();

    const details = [
        ['Alert ID', '#' + alert.id],
        ['Concern', formatTriggerCategory(alert.trigger_category)],
        ['Notification status', alert.notification_status],
        ['Counselor status', getCounselorStatusLabel(alert.counselor_status)],
        ['Assigned counselor', alert.assigned_counselor_name || 'Not yet assigned'],
        ['Assigned date', alert.assigned_at ? formatAlertDate(alert.assigned_at) : 'Not yet assigned'],
        ['Consent date', formatAlertDate(alert.consented_at)],
        ['Created', formatAlertDate(alert.created_at)]
    ];

    details.forEach(function (detail) {
        const $item = $('<div>').css({
            marginBottom: '14px'
        });

        $item.append(
            $('<div>')
                .css({
                    fontSize: '0.72rem',
                    color: 'var(--text-muted)',
                    marginBottom: '3px'
                })
                .text(detail[0])
        );

        $item.append(
            $('<strong>').text(detail[1] || 'Not available')
        );

        $content.append($item);
    });

    updateEscalationActions(alert);
}

function updateEscalationActions(alert) {
    const status = alert.counselor_status;
    const assignedCounselorId = Number(alert.assigned_counselor_id);

    const isAssignedToCurrentCounselor =
        counselorUserId !== null &&
        assignedCounselorId === counselorUserId;

    $('#btnClaimEscalation')
        .hide()
        .prop('disabled', false)
        .text('Claim Escalation');

    $('#btnOpenFollowupModal')
        .hide()
        .prop('disabled', false)
        .text('Schedule Emergency Session');

    $('#btnMarkResolved')
        .hide()
        .prop('disabled', false)
        .text('Close Escalation');

    if (status === 'open') {
        $('#btnClaimEscalation').show();
        return;
    }

    if (status === 'assigned' && isAssignedToCurrentCounselor) {
        $('#btnOpenFollowupModal').show();
        return;
    }

    if (status === 'in_progress' && isAssignedToCurrentCounselor) {
        $('#btnMarkResolved').show();
    }
}


/* =========================================
   DRAWER AND ESCALATION ACTIONS
========================================= */

function closeEscalationDrawer() {
    $('#escalationDrawer')
        .removeClass('active')
        .attr('aria-hidden', 'true');

    activeEscalation = null;
}

function initializeEscalationActions() {
    // Close button.
    $('#btnCloseDrawer').on('click', function () {
        closeEscalationDrawer();
    });

    // Close when clicking the backdrop outside the drawer panel.
    $('#escalationDrawer').on('click', function (event) {
        if (event.target === this) {
            closeEscalationDrawer();
        }
    });

    $('#btnClaimEscalation').on('click', claimActiveEscalation);
    $('#btnMarkResolved').on('click', closeActiveEscalation);

    $('#btnOpenFollowupModal').on('click', function () {
        if (!activeEscalation) return;

        if (
            activeEscalation.counselor_status !== 'assigned' ||
            Number(activeEscalation.assigned_counselor_id) !== counselorUserId
        ) {
            alert('Only the assigned counselor can schedule this session.');
            return;
        }

        openSchedulingModal();
    });
}


/* =========================================
   CLAIM ESCALATION
========================================= */

function claimActiveEscalation() {
    if (!activeEscalation || !counselorCsrfToken) {
        alert('Counselor session is unavailable. Please reload the page.');
        return;
    }

    if (activeEscalation.counselor_status !== 'open') {
        alert('This escalation is no longer available to claim.');
        return;
    }

    const alertId = Number(activeEscalation.id);
    const $button = $('#btnClaimEscalation');

    $button
        .prop('disabled', true)
        .text('Claiming...');

    $.ajax({
        url: COUNSELOR_API.claimAlert,
        method: 'POST',
        contentType: 'application/json',
        dataType: 'json',

        headers: {
            'X-CSRF-Token': counselorCsrfToken
        },

        data: JSON.stringify({
            alert_id: alertId
        }),

        success: function (response) {
            if (!response.success) {
                alert(
                    response.message ||
                    'Unable to claim this escalation.'
                );

                $button
                    .prop('disabled', false)
                    .text('Claim Escalation');

                return;
            }

            const updatedAlert = {
                ...(activeEscalation || {}),
                ...(response.data?.alert || {}),
                id: alertId,
                counselor_status: 'assigned',
                assigned_counselor_id: counselorUserId,
                assigned_counselor_name: counselorDisplayName
            };

            updateCachedAlert(updatedAlert);

            activeEscalation = updatedAlert;
            renderEscalationDrawer(updatedAlert);

            loadCounselorAlerts();

            if (allEscalationsModalOpen) {
                loadAllEscalations(allEscalationsPage);
            }
        },

        error: function (xhr) {
            console.error(
                'Unable to claim escalation:',
                xhr.responseJSON?.message || xhr.statusText
            );

            alert(
                xhr.responseJSON?.message ||
                'Unable to claim this escalation.'
            );

            $button
                .prop('disabled', false)
                .text('Claim Escalation');
        }
    });
}


/* =========================================
   CLOSE ESCALATION
========================================= */

function closeActiveEscalation() {
    if (!activeEscalation || !counselorCsrfToken) {
        alert('Counselor session is unavailable. Please reload the page.');
        return;
    }

    if (
        activeEscalation.counselor_status !== 'in_progress' ||
        Number(activeEscalation.assigned_counselor_id) !== counselorUserId
    ) {
        alert('Only the assigned counselor can close this escalation.');
        return;
    }

    const alertId = Number(activeEscalation.id);
    const $button = $('#btnMarkResolved');

    if (!confirm('Close this escalation?')) {
        return;
    }

    $button
        .prop('disabled', true)
        .text('Closing...');

    $.ajax({
        url: COUNSELOR_API.resolveAlert,
        method: 'POST',
        contentType: 'application/json',
        dataType: 'json',

        headers: {
            'X-CSRF-Token': counselorCsrfToken
        },

        data: JSON.stringify({
            alert_id: alertId
        }),

        success: function (response) {
            if (!response.success) {
                alert(
                    response.message ||
                    'Unable to close escalation.'
                );

                $button
                    .prop('disabled', false)
                    .text('Close Escalation');

                return;
            }

            closeEscalationDrawer();

            loadCounselorAlerts();

            if (allEscalationsModalOpen) {
                loadAllEscalations(allEscalationsPage);
            }

            loadCounselorAppointments();
        },

        error: function (xhr) {
            console.error(
                'Unable to close escalation:',
                xhr.responseJSON?.message || xhr.statusText
            );

            alert(
                xhr.responseJSON?.message ||
                'Unable to close this escalation.'
            );

            $button
                .prop('disabled', false)
                .text('Close Escalation');
        }
    });
}


/* =========================================
   SCHEDULE EMERGENCY SESSION
========================================= */

function initializeSchedulingModal() {
    $('#btnCancelFollowup').on('click', closeSchedulingModal);

    $('#followupModal').on('click', function (event) {
        if (event.target === this) {
            closeSchedulingModal();
        }
    });

    $('#followupTime').on('change', function () {
        const endTime = addOneHourToTime($(this).val());

        $('#followupEndTime').val(endTime);
    });

    $('#followupForm').on('submit', submitEmergencySession);
}

function openSchedulingModal() {
    if (!activeEscalation) {
        alert('No escalation is currently selected.');
        return;
    }

    if (!counselorCsrfToken || !counselorUserId) {
        alert('Counselor session is unavailable. Please reload the page.');
        return;
    }

    // Save a separate copy before closing the drawer.
    schedulingEscalation = {
        ...activeEscalation
    };

    // Close the drawer without clearing the saved scheduling escalation.
    closeEscalationDrawer();

    const today = getLocalDateString();
    const defaultStart = getNextFullHour();

    const startDate = getLocalDateString(defaultStart);

    const startTime =
        String(defaultStart.getHours()).padStart(2, '0') +
        ':' +
        String(defaultStart.getMinutes()).padStart(2, '0');

    const endTime = addOneHourToTime(startTime);

    $('#followupDate')
        .attr('min', today)
        .val(startDate);

    $('#followupTime').val(startTime);
    $('#followupEndTime').val(endTime);

    $('#followupAnonBox').text(
        `Emergency session for Alert #${schedulingEscalation.id} — ` +
        formatTriggerCategory(schedulingEscalation.trigger_category)
    );

    $('#followupModal')
        .css('display', 'flex')
        .attr('aria-hidden', 'false');
}

function closeSchedulingModal() {
    $('#followupModal')
        .hide()
        .attr('aria-hidden', 'true');

    const form = $('#followupForm')[0];

    if (form) {
        form.reset();
    }

    schedulingEscalation = null;
}

function submitEmergencySession(event) {
    event.preventDefault();

    const escalation = schedulingEscalation;

    if (!escalation) {
        console.error('No escalation was saved for scheduling.');

        alert(
            'The selected escalation is no longer available. ' +
            'Close this window and open the escalation again.'
        );

        return;
    }

    if (!counselorCsrfToken || !counselorUserId) {
        console.error('Counselor session values are missing:', {
            userIdAvailable: Boolean(counselorUserId),
            csrfTokenAvailable: Boolean(counselorCsrfToken)
        });

        alert('Counselor session is unavailable. Please reload the page.');
        return;
    }

    if (
        escalation.counselor_status !== 'assigned' ||
        Number(escalation.assigned_counselor_id) !== counselorUserId
    ) {
        alert('Only the assigned counselor can schedule this session.');
        return;
    }

    const date = $('#followupDate').val();
    const startTime = $('#followupTime').val();
    const endTime = $('#followupEndTime').val();

    if (!date || !startTime || !endTime) {
        alert('Please select a date, start time, and end time.');
        return;
    }

    if (endTime <= startTime) {
        alert('The end time must be later than the start time.');
        return;
    }

    const startsAt = toOffsetDateTime(date, startTime);
    const endsAt = toOffsetDateTime(date, endTime);

    if (!startsAt || !endsAt) {
        alert('The selected date or time is invalid.');
        return;
    }

    const startDateTime = new Date(`${date}T${startTime}:00`);
    const endDateTime = new Date(`${date}T${endTime}:00`);

    if (
        Number.isNaN(startDateTime.getTime()) ||
        Number.isNaN(endDateTime.getTime()) ||
        startDateTime <= new Date() ||
        endDateTime <= startDateTime
    ) {
        alert('Please select a valid future session time.');
        return;
    }

    const alertId = Number(escalation.id);
    const $button = $('#btnSubmitFollowup');

    $button
        .prop('disabled', true)
        .text('Scheduling...');

    $.ajax({
        url: COUNSELOR_API.scheduleEscalation,
        method: 'POST',
        contentType: 'application/json',
        dataType: 'json',

        headers: {
            'X-CSRF-Token': counselorCsrfToken
        },

        data: JSON.stringify({
            alert_id: alertId,
            starts_at: startsAt,
            ends_at: endsAt,
            reason: 'Emergency counseling session'
        }),

        success: function (response) {
            if (!response.success) {
                alert(
                    response.message ||
                    'Unable to schedule the emergency session.'
                );

                $button
                    .prop('disabled', false)
                    .text('Schedule Session');

                return;
            }

            const updatedAlert = {
                ...escalation,
                ...(response.data?.alert || {}),
                id: alertId,
                counselor_status: 'in_progress',
                assigned_counselor_id: counselorUserId,
                assigned_counselor_name: counselorDisplayName
            };

            closeSchedulingModal();

            updateCachedAlert(updatedAlert);

            loadCounselorAlerts();

            if (allEscalationsModalOpen) {
                loadAllEscalations(allEscalationsPage);
            }

            loadCounselorAppointments();

            alert(
                response.message ||
                'Emergency session successfully scheduled.'
            );
        },

        error: function (xhr) {
            console.error(
                'Unable to schedule emergency session:',
                xhr.responseJSON?.message || xhr.statusText
            );

            alert(
                xhr.responseJSON?.message ||
                'Unable to schedule the emergency session.'
            );

            $button
                .prop('disabled', false)
                .text('Schedule Session');
        }
    });
}


/* =========================================
   CAMPUS MOOD ANALYTICS
========================================= */

function loadCounselorAnalytics() {
    $.ajax({
        url: COUNSELOR_API.analytics,
        method: 'GET',
        dataType: 'json',
        cache: false,

        success: function (response) {
            if (!response.success) {
                console.error(response.message);
                setAnalyticsUnavailable();
                return;
            }

            const data = response.data;

            $('#kpiOpenAlerts').text(data.open_alerts ?? 0);

            $('#kpiAvgMood').text(
                data.average_mood === null
                    ? 'Insufficient data'
                    : data.average_mood + ' / 5'
            );

            $('#kpiWeeklyCheckins').text(
                data.weekly_checkins ?? 0
            );

            renderMoodTrend(data.mood_trend || []);
        },

        error: function (xhr) {
            console.error(
                'Unable to retrieve counselor analytics:',
                xhr.responseJSON?.message || xhr.statusText
            );

            setAnalyticsUnavailable();
        }
    });
}

function setAnalyticsUnavailable() {
    $('#kpiOpenAlerts').text('Unavailable');
    $('#kpiAvgMood').text('Unavailable');
    $('#kpiWeeklyCheckins').text('Unavailable');

    $('#moodTrendSvg').hide();

    $('#moodTrendPlaceholder')
        .text('Mood analytics are currently unavailable.')
        .show();
}


/* =========================================
   MOOD TREND SVG
========================================= */

function renderMoodTrend(trend) {
    const $placeholder = $('#moodTrendPlaceholder');
    const $svg = $('#moodTrendSvg');

    $('#moodTrendLine').attr('points', '');
    $('#moodTrendPoints').empty();
    $('#moodTrendLabels').empty();

    const validEntries = trend.filter(function (entry) {
        return entry.average_mood !== null &&
            Number.isFinite(Number(entry.average_mood));
    });

    if (!validEntries.length) {
        $svg.hide();

        $placeholder
            .text('Not enough aggregated mood data to display a trend.')
            .show();

        return;
    }

    const xStart = 40;
    const xEnd = 570;
    const yTop = 20;
    const yBottom = 155;

    const points = [];

    trend.forEach(function (entry, index) {
        const x = xStart +
            (index * (xEnd - xStart) / Math.max(trend.length - 1, 1));

        const mood = entry.average_mood === null
            ? null
            : Number(entry.average_mood);

        if (mood !== null && Number.isFinite(mood)) {
            const y = yBottom -
                ((mood - 1) / 4) * (yBottom - yTop);

            points.push({
                x: x,
                y: y,
                mood: mood,
                date: entry.date
            });
        }

        const date = new Date(entry.date + 'T00:00:00');

        const label = Number.isNaN(date.getTime())
            ? ''
            : date.toLocaleDateString('en-PH', {
                weekday: 'short'
            });

        const svgText = document.createElementNS(
            'http://www.w3.org/2000/svg',
            'text'
        );

        $(svgText)
            .attr({
                x: x,
                y: 174,
                'text-anchor': 'middle',
                fill: 'currentColor',
                'font-size': '10'
            })
            .text(label);

        $('#moodTrendLabels').append(svgText);
    });

    if (points.length >= 2) {
        const linePoints = points.map(function (point) {
            return point.x + ',' + point.y;
        }).join(' ');

        $('#moodTrendLine').attr('points', linePoints);
    }

    points.forEach(function (point) {
        const circle = document.createElementNS(
            'http://www.w3.org/2000/svg',
            'circle'
        );

        $(circle)
            .attr({
                cx: point.x,
                cy: point.y,
                r: 4,
                fill: 'currentColor'
            })
            .appendTo('#moodTrendPoints');
    });

    $placeholder.hide();
    $svg.show();
}


/* =========================================
   APPOINTMENTS
========================================= */

function loadCounselorAppointments() {
    $.ajax({
        url: COUNSELOR_API.appointments,
        method: 'GET',
        dataType: 'json',
        cache: false,

        success: function (response) {
            if (!response.success) {
                console.error(response.message);
                $('#kpiSessionsToday').text('Unavailable');
                return;
            }

            const appointments = response.data.appointments || [];

            updateSessionsToday(appointments);
        },

        error: function (xhr) {
            console.error(
                'Unable to retrieve counselor appointments:',
                xhr.responseJSON?.message || xhr.statusText
            );

            $('#kpiSessionsToday').text('Unavailable');
        }
    });
}

function updateSessionsToday(appointments) {
    const today = new Date();

    const todayCount = appointments.filter(function (appointment) {
        if (['declined', 'cancelled'].includes(appointment.status)) {
            return false;
        }

        const start = parseDatabaseDate(appointment.starts_at);

        return start &&
            start.getFullYear() === today.getFullYear() &&
            start.getMonth() === today.getMonth() &&
            start.getDate() === today.getDate();
    }).length;

    $('#kpiSessionsToday').text(todayCount);
}
