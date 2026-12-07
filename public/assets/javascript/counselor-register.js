
$(document).ready(function () {

    $("#counselorRegisterForm").on("submit", function (event) {
        event.preventDefault();

        const token = $("#invitationToken").val();
        const displayName = $("#regName").val().trim();
        const password = $("#regPassword").val();
        const confirmPassword = $("#regConfirmPassword").val();

        const message = $("#registerMessage");
        const submitButton = $("#btnCounselorRegister");

        message.hide().text("");

        if (!displayName) {
            message.text("Please enter your full name.").show();
            return;
        }

        if (password.length < 8) {
            message.text("Password must contain at least 8 characters.").show();
            return;
        }

        if (password !== confirmPassword) {
            message.text("Passwords do not match.").show();
            return;
        }

        submitButton.prop("disabled", true).text("Creating Account...");

        $.ajax({
            url: "../../../php/api/auth/complete-counselor-registration.php",
            method: "POST",
            contentType: "application/json",
            dataType: "json",
            data: JSON.stringify({
                token: token,
                display_name: displayName,
                password: password,
                confirm_password: confirmPassword
            }),

            success: function (response) {
                if (response.success) {
                    message
                        .text("Your counselor account has been created successfully. Redirecting to sign in...")
                        .show();

                    $("#counselorRegisterForm").hide();

                    setTimeout(function () {
                        window.location.href = "login.php";
                    }, 2000);

                    return;
                }

                message.text(response.message || "Registration failed.").show();
                submitButton.prop("disabled", false).text("Create Counselor Account");
            },

            error: function (xhr) {
                let errorMessage = "Unable to complete registration. Please try again.";

                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                message.text(errorMessage).show();

                // An expired or used invitation is no longer usable.
                if (xhr.status === 410) {
                    window.location.href = "counselor-invite-expired.php";
                    return;
                }

                submitButton.prop("disabled", false).text("Create Counselor Account");
            }
        });
    });

});
