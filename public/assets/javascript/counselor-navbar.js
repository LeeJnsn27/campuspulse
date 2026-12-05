
$(document).ready(function () {
    let counselorCsrfToken = null;

    const COUNSELOR_API = {
        me: '/php/api/auth/me.php',
        logout: '/php/api/auth/logout.php'
    };

    // Load counselor information
    $.ajax({
        url: COUNSELOR_API.me,
        method: 'GET',
        dataType: 'json',
        cache: false
    })
    .done(function (response) {
        if (!response.success || !response.data?.user) {
            console.error('Unable to retrieve counselor information.');
            return;
        }

        counselorCsrfToken = response.data.csrf_token;

        const displayName = (response.data.user.display_name || 'Counselor').trim();

        // Remove professional titles only when determining the avatar initial.
        const firstName = displayName
            .replace(/^(?:(?:dr|engr|eng|atty|prof|mr|mrs|ms)\.?\s+)+/i, '')
            .split(/\s+/)[0] || 'Counselor';

        const initial = firstName.charAt(0).toUpperCase();

        // Consistent color based on the first letter.
        const avatarColors = [
            '#E57373', '#F06292', '#BA68C8', '#9575CD',
            '#7986CB', '#64B5F6', '#4FC3F7', '#4DB6AC',
            '#81C784', '#AED581', '#FFD54F', '#FFB74D',
            '#FF8A65', '#A1887F', '#90A4AE'
        ];

        const letterIndex = Math.max(0, initial.charCodeAt(0) - 65);
        const avatarColor = avatarColors[letterIndex % avatarColors.length];

        // Display the complete name, including professional titles.
        $('#counselorFirstName').text(displayName);

        // Display the first-name initial in the avatar.
        $('#counselorAvatar')
            .text(initial)
            .css({
                backgroundColor: avatarColor,
                color: '#FFFFFF',
                display: 'flex',
                alignItems: 'center',
                justifyContent: 'center',
                fontWeight: '600'
            });
    })
    .fail(function (xhr) {
        console.error(
            'Unable to retrieve counselor information:',
            xhr.responseJSON?.message || xhr.statusText
        );
    });

    // Sign out
    $('#btnSignOut').on('click', function () {
        const $button = $(this);

        if (!counselorCsrfToken) {
            alert('Unable to sign out. Authentication token is unavailable.');
            return;
        }

        $button.prop('disabled', true).text('Signing out...');

        $.ajax({
            url: COUNSELOR_API.logout,
            method: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-Token': counselorCsrfToken
            }
        })
        .done(function (response) {
            if (!response.success) {
                alert(response.message || 'Logout failed.');
                $button.prop('disabled', false).text('Sign Out');
                return;
            }

            window.location.href = '../auth/login.php';
        })
        .fail(function (xhr) {
            console.error(
                'Logout error:',
                xhr.responseJSON?.message || xhr.statusText
            );

            alert(xhr.responseJSON?.message || 'Unable to sign out.');

            $button.prop('disabled', false).text('Sign Out');
        });
    });
});
