
$(document).ready(function () {
    const API_URL = '/php/api/counselor/student.php';

    const ITEMS_PER_PAGE = 5;
    const STUDENTS_PER_PAGE = 10;

    let students = [];
    let historyData = null;
    let activeTab = 'mood';
    let currentStudentPage = 1;

    const historyPages = {
        mood: 1,
        sessions: 1,
        alerts: 1
    };

    const $tableBody = $('#studentsTableBody');
    const $searchInput = $('#studentSearchInput');
    const $riskFilter = $('#studentRiskFilter');
    const $drawer = $('#studentHistoryDrawer');
    const $drawerContent = $('#studentDrawerContent');
    const $directoryPagination = $('#studentDirectoryPagination');

    // HELPERS

    function escapeHtml(value) {
        return $('<div>').text(value ?? '').html();
    }

    function formatDate(value) {
        if (!value) return 'No record';

        const date = new Date(value);

        if (Number.isNaN(date.getTime())) return 'No record';

        return date.toLocaleString('en-PH', {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: 'numeric',
            minute: '2-digit'
        });
    }

    function formatLabel(value) {
        if (!value) return 'Not specified';

        return String(value)
            .replace(/_/g, ' ')
            .replace(/\b\w/g, letter => letter.toUpperCase());
    }

    function renderEmptyRow(message) {
        $tableBody.html(`
            <tr>
                <td colspan="5" class="student-table-message">
                    ${escapeHtml(message)}
                </td>
            </tr>
        `);
    }

    // STUDENT DIRECTORY

    function renderStudents() {
        const search = $searchInput.val().trim().toLowerCase();
        const selectedRisk = $riskFilter.val();

        // Apply filters to the complete student list.
        const filteredStudents = students.filter(student => {
            const anonymousId = String(
                student.anonymous_id || ''
            ).toLowerCase();

            const primaryFocus = formatLabel(
                student.primary_focus
            ).toLowerCase();

            const matchesSearch =
                anonymousId.includes(search) ||
                primaryFocus.includes(search);

            const matchesRisk =
                selectedRisk === 'ALL' ||
                student.risk_level === selectedRisk;

            return matchesSearch && matchesRisk;
        });

        if (filteredStudents.length === 0) {
            currentStudentPage = 1;

            renderEmptyRow('No students found.');
            $directoryPagination.empty();

            return;
        }

        const totalPages = Math.ceil(
            filteredStudents.length / STUDENTS_PER_PAGE
        );

        // Keep the current page within the available range.
        currentStudentPage = Math.min(
            currentStudentPage,
            totalPages
        );

        const startIndex =
            (currentStudentPage - 1) * STUDENTS_PER_PAGE;

        const pageStudents = filteredStudents.slice(
            startIndex,
            startIndex + STUDENTS_PER_PAGE
        );

        const rows = pageStudents.map(student => {
            const risk = escapeHtml(student.risk_level || 'LOW');

            return `
                <tr
                    class="student-row"
                    data-student-id="${Number(student.student_id)}"
                    style="cursor: pointer;"
                >
                    <td>${escapeHtml(student.anonymous_id)}</td>

                    <td>
                        <span class="risk-badge risk-${risk.toLowerCase()}">
                            ${risk}
                        </span>
                    </td>

                    <td>
                        ${escapeHtml(formatLabel(student.latest_mood))}
                    </td>

                    <td>
                        ${escapeHtml(formatLabel(student.primary_focus))}
                    </td>

                    <td>
                        ${escapeHtml(formatDate(student.last_checkin))}
                    </td>
                </tr>
            `;
        }).join('');

        $tableBody.html(rows);

        renderStudentDirectoryPagination(
            filteredStudents.length,
            totalPages
        );
    }

    function renderStudentDirectoryPagination(totalStudents, totalPages) {
        const start =
            (currentStudentPage - 1) * STUDENTS_PER_PAGE + 1;

        const end = Math.min(
            currentStudentPage * STUDENTS_PER_PAGE,
            totalStudents
        );

        $directoryPagination.html(`
            <div class="student-directory-pagination">
                <span class="student-directory-page-info">
                    Showing ${start}-${end} of ${totalStudents} students
                    <small>
                        Page ${currentStudentPage} of ${totalPages}
                    </small>
                </span>

                <div class="student-pagination-controls">
                    <button
                        type="button"
                        class="student-page-btn"
                        id="btnPreviousStudents"
                        ${currentStudentPage <= 1 ? 'disabled' : ''}
                    >
                        Previous
                    </button>

                    <button
                        type="button"
                        class="student-page-btn"
                        id="btnNextStudents"
                        ${currentStudentPage >= totalPages ? 'disabled' : ''}
                    >
                        Next
                    </button>
                </div>
            </div>
        `);
    }

    function loadStudents() {
        renderEmptyRow('Loading students...');
        $directoryPagination.empty();

        $.ajax({
            url: API_URL,
            method: 'GET',
            dataType: 'json',
            cache: false
        })
        .done(function (response) {
            if (
                !response.success ||
                !Array.isArray(response.data?.students)
            ) {
                renderEmptyRow('Unable to load student records.');
                return;
            }

            students = response.data.students;
            currentStudentPage = 1;

            renderStudents();
        })
        .fail(function (xhr) {
            console.error(
                'Student directory error:',
                xhr.responseJSON?.message || xhr.statusText
            );

            renderEmptyRow('Failed to load student records.');
        });
    }

    // DIRECTORY SEARCH AND FILTER

    $searchInput.on('input', function () {
        currentStudentPage = 1;
        renderStudents();
    });

    $riskFilter.on('change', function () {
        currentStudentPage = 1;
        renderStudents();
    });

    // DIRECTORY PAGINATION

    $directoryPagination.on(
        'click',
        '#btnPreviousStudents',
        function () {
            if (currentStudentPage > 1) {
                currentStudentPage--;
                renderStudents();
            }
        }
    );

    $directoryPagination.on(
        'click',
        '#btnNextStudents',
        function () {
            currentStudentPage++;
            renderStudents();
        }
    );

    $tableBody.on('click', '.student-row', function () {
        const studentId = Number($(this).data('student-id'));

        if (studentId > 0) {
            openStudentDrawer(studentId);
        }
    });

    // HISTORY DRAWER

    function openStudentDrawer(studentId) {
        historyData = null;
        activeTab = 'mood';

        historyPages.mood = 1;
        historyPages.sessions = 1;
        historyPages.alerts = 1;

        $drawerContent.html(`
            <p class="student-loading">
                Loading student history...
            </p>
        `);

        $drawer.addClass('active').attr('aria-hidden', 'false');

        $.ajax({
            url: API_URL,
            method: 'GET',
            data: {
                student_id: studentId
            },
            dataType: 'json',
            cache: false
        })
        .done(function (response) {
            if (!response.success || !response.data) {
                $drawerContent.html(`
                    <p>Unable to retrieve student history.</p>
                `);
                return;
            }

            historyData = response.data;
            renderStudentHistory();
        })
        .fail(function (xhr) {
            console.error(
                'Student history error:',
                xhr.responseJSON?.message || xhr.statusText
            );

            $drawerContent.html(`
                <p>Failed to load student history.</p>
            `);
        });
    }

    function getActiveHistory() {
        if (!historyData) return [];

        switch (activeTab) {
            case 'mood':
                return historyData.mood_history || [];

            case 'sessions':
                return historyData.session_history || [];

            case 'alerts':
                return historyData.alert_history || [];

            default:
                return [];
        }
    }

    // HISTORY PAGINATION

    function renderPagination(items, tab) {
        const totalPages = Math.max(
            1,
            Math.ceil(items.length / ITEMS_PER_PAGE)
        );

        const currentPage = Math.min(
            historyPages[tab],
            totalPages
        );

        historyPages[tab] = currentPage;

        if (items.length === 0) return '';

        return `
            <div class="student-pagination">
                <span>
                    Page ${currentPage} of ${totalPages}
                    <small>(${items.length} records)</small>
                </span>

                <div class="student-pagination-controls">
                    <button
                        type="button"
                        class="student-page-btn"
                        data-page-action="previous"
                        data-page-tab="${tab}"
                        ${currentPage <= 1 ? 'disabled' : ''}
                    >
                        Previous
                    </button>

                    <button
                        type="button"
                        class="student-page-btn"
                        data-page-action="next"
                        data-page-tab="${tab}"
                        ${currentPage >= totalPages ? 'disabled' : ''}
                    >
                        Next
                    </button>
                </div>
            </div>
        `;
    }

    // MOOD HISTORY

    function renderMoodHistory(items) {
        if (items.length === 0) {
            return `
                <p class="student-empty-history">
                    No mood records available.
                </p>
            `;
        }

        const start =
            (historyPages.mood - 1) * ITEMS_PER_PAGE;

        const pageItems = items.slice(
            start,
            start + ITEMS_PER_PAGE
        );

        let html = '<div class="student-history-list">';

        pageItems.forEach(mood => {
            html += `
                <div class="student-history-item">
                    <strong>
                        ${escapeHtml(formatLabel(mood.mood_category))}
                    </strong>

                    <span>
                        Score: ${Number(mood.mood_score)}/5
                    </span>

                    <small>
                        ${escapeHtml(formatDate(mood.recorded_at))}
                    </small>
                </div>
            `;
        });

        html += '</div>';
        html += renderPagination(items, 'mood');

        return html;
    }

    // CHAT SESSION HISTORY

    function renderSessionHistory(items) {
        if (items.length === 0) {
            return `
                <p class="student-empty-history">
                    No chat sessions available.
                </p>
            `;
        }

        const start =
            (historyPages.sessions - 1) * ITEMS_PER_PAGE;

        const pageItems = items.slice(
            start,
            start + ITEMS_PER_PAGE
        );

        let html = '<div class="student-history-list">';

        pageItems.forEach(session => {
            html += `
                <div class="student-history-item">
                    <strong>
                        Session #${Number(session.id)}
                    </strong>

                    <span>
                        Status: ${escapeHtml(formatLabel(session.status))}
                    </span>

                    <small>
                        Started: ${escapeHtml(formatDate(session.started_at))}
                    </small>

                    <small>
                        Last Updated: ${escapeHtml(formatDate(session.updated_at))}
                    </small>

                    ${
                        session.conversation_summary
                            ? `
                                <p class="student-session-summary">
                                    ${escapeHtml(session.conversation_summary)}
                                </p>
                            `
                            : ''
                    }
                </div>
            `;
        });

        html += '</div>';
        html += renderPagination(items, 'sessions');

        return html;
    }

    // CRISIS ALERT HISTORY

    function renderAlertHistory(items) {
        if (items.length === 0) {
            return `
                <p class="student-empty-history">
                    No crisis alerts recorded.
                </p>
            `;
        }

        const start =
            (historyPages.alerts - 1) * ITEMS_PER_PAGE;

        const pageItems = items.slice(
            start,
            start + ITEMS_PER_PAGE
        );

        let html = '<div class="student-history-list">';

        pageItems.forEach(alert => {
            html += `
                <div class="student-history-item">
                    <strong>
                        ${escapeHtml(formatLabel(alert.trigger_category))}
                    </strong>

                    <span>
                        Notification: ${escapeHtml(formatLabel(alert.status))}
                    </span>

                    <span>
                        Counselor Review: ${escapeHtml(formatLabel(alert.counselor_status))}
                    </span>

                    <span>
                        Consent: ${alert.consent_given ? 'Granted' : 'Not granted'}
                    </span>

                    <small>
                        Created: ${escapeHtml(formatDate(alert.created_at))}
                    </small>

                    <small>
                        Reviewed: ${escapeHtml(formatDate(alert.reviewed_at))}
                    </small>
                </div>
            `;
        });

        html += '</div>';
        html += renderPagination(items, 'alerts');

        return html;
    }

    // HISTORY TAB RENDERING

    function renderActiveTab() {
        if (!historyData) return;

        const items = getActiveHistory();

        let content = '';

        switch (activeTab) {
            case 'mood':
                content = renderMoodHistory(items);
                break;

            case 'sessions':
                content = renderSessionHistory(items);
                break;

            case 'alerts':
                content = renderAlertHistory(items);
                break;
        }

        $drawerContent
            .find('#studentHistoryTabContent')
            .html(content);
    }

    function renderStudentHistory() {
        const student = historyData.student;

        const tabs = [
            {
                id: 'mood',
                label: 'Mood History'
            },
            {
                id: 'sessions',
                label: 'Chat Sessions'
            },
            {
                id: 'alerts',
                label: 'Crisis Alerts'
            }
        ];

        let html = `
            <div class="student-history-header">
                <div>
                    <h2>${escapeHtml(student.anonymous_id)}</h2>

                    <p>
                        Risk Level:

                        <span class="risk-badge risk-${escapeHtml(
                            student.risk_level || 'LOW'
                        ).toLowerCase()}">
                            ${escapeHtml(student.risk_level || 'LOW')}
                        </span>
                    </p>
                </div>
            </div>

            <nav
                class="student-history-tabs"
                aria-label="Student history sections"
            >
        `;

        tabs.forEach(tab => {
            html += `
                <button
                    type="button"
                    class="student-history-tab ${activeTab === tab.id ? 'active' : ''}"
                    data-history-tab="${tab.id}"
                >
                    ${tab.label}
                </button>
            `;
        });

        html += `
            </nav>

            <div
                id="studentHistoryTabContent"
                class="student-history-tab-content"
            ></div>
        `;

        $drawerContent.html(html);

        renderActiveTab();
    }

    // TAB NAVIGATION

    $drawerContent.on(
        'click',
        '.student-history-tab',
        function () {
            activeTab = $(this).data('history-tab');

            $drawerContent
                .find('.student-history-tab')
                .removeClass('active');

            $(this).addClass('active');

            renderActiveTab();
        }
    );

    // HISTORY PAGINATION CONTROLS

    $drawerContent.on(
        'click',
        '.student-page-btn',
        function () {
            const tab = $(this).data('page-tab');
            const action = $(this).data('page-action');

            if (!historyData || !historyPages[tab]) return;

            const items = tab === 'mood'
                ? historyData.mood_history || []
                : tab === 'sessions'
                    ? historyData.session_history || []
                    : historyData.alert_history || [];

            const totalPages = Math.max(
                1,
                Math.ceil(items.length / ITEMS_PER_PAGE)
            );

            if (
                action === 'previous' &&
                historyPages[tab] > 1
            ) {
                historyPages[tab]--;
            }

            if (
                action === 'next' &&
                historyPages[tab] < totalPages
            ) {
                historyPages[tab]++;
            }

            renderActiveTab();
        }
    );

    // CLOSE HISTORY DRAWER

    function closeStudentDrawer() {
        $drawer
            .removeClass('active')
            .attr('aria-hidden', 'true');
    }

    $('#btnCloseStudentDrawer').on(
        'click',
        closeStudentDrawer
    );

    $drawer.on('click', function (event) {
        if (event.target === this) {
            closeStudentDrawer();
        }
    });

    $(document).on('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            $drawer.hasClass('active')
        ) {
            closeStudentDrawer();
        }
    });

    // INITIALIZE

    loadStudents();
});
