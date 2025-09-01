
$(document).ready(function () {


    $.ajaxSetup({
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
    });
  
    let filesArray = [];

    $("#license-upload").on("change", function (e) {
        const newFiles = Array.from(e.target.files);

        newFiles.forEach((file) => {
            filesArray.push(file);
            const fileId = Date.now() + Math.random();
            file._fileId = fileId;

            if (file.type.startsWith("image/")) {
                const reader = new FileReader();
                reader.onload = function (event) {
                    if ($("#first-license-preview").hasClass("hidden")) {
                        // First image preview in label
                        $("#first-license-preview")
                            .attr("src", event.target.result)
                            .removeClass("hidden");

                        $("#remove-first-image")
                            .attr("data-id", fileId)
                            .removeClass("hidden");

                        $("#license-upload-message").text(
                            "Tap on Image again to select another image or file. You can still add more images or PDFs."
                        );
                    } else {
                        // Other images as usual
                        const imgTag = `
                            <div class="relative flex justify-center w-full max-w-full max-h-[400px] group">
                                <img src="${event.target.result}" class="w-full rounded-lg border border-gray-300 shadow" />
                                <button data-id="${fileId}" class="remove-file absolute top-2 right-2 bg-red-500 text-white rounded-full px-3 py-1  transition">
                                    <span class="text-2xl font-bold text-white">&times;</span>
                                </button>
                            </div>`;
                        $("#license-preview").append(imgTag);
                    }
                };
                reader.readAsDataURL(file);
            } else if (file.type === "application/pdf") {
                // PDF logic stays same
                const pdfTag = `
                    <div class="relative w-full max-w-[500px] group">
                        <div class="flex items-center justify-between p-4 bg-red-100 text-red-600 border border-gray-300 rounded-lg shadow">
                            <div class="flex items-center">
                                <svg class="w-8 h-8 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4" />
                                </svg>
                                <span>${file.name}</span>
                            </div>
                        </div>
                        <button data-id="${fileId}" class="remove-file absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 opacity-0 group-hover:opacity-100 transition">
                            &times;
                        </button>
                    </div>`;
                $("#license-preview").append(pdfTag);
            }
        });

        updateInputFiles();
    });

    // Remove other files (no change)
    $(document).on("click", ".remove-file", function () {
        const id = $(this).data("id");

        filesArray = filesArray.filter((f) => f._fileId !== id);

        $(this).parent().remove();

        // If no images left, reset first preview
        const hasImage = filesArray.some((f) => f.type.startsWith("image/"));
        if (!hasImage) {
            $("#first-license-preview").addClass("hidden").attr("src", "");
            $("#remove-first-image").addClass("hidden").removeAttr("data-id");
        }

        updateInputFiles();
    });

    // Remove first image
    $("#remove-first-image").on("click", function (e) {
        e.preventDefault();

        const id = $(this).data("id");

        filesArray = filesArray.filter((f) => f._fileId !== id);

        $("#first-license-preview").addClass("hidden").attr("src", "");
        $("#remove-first-image").addClass("hidden").removeAttr("data-id");

        updateInputFiles();
    });

    function updateInputFiles() {
        const dt = new DataTransfer();
        filesArray.forEach((file) => dt.items.add(file));
        document.getElementById("license-upload").files = dt.files;
    }
    $("#profile-picture-upload").on("change", function (e) {
        const file = e.target.files[0];

        if (file && file.type.startsWith("image/")) {
            const reader = new FileReader();

            reader.onload = function (e) {
                $("#preview-image")
                    .attr("src", e.target.result)
                    .removeClass("hidden");
                $("#upload-info").addClass("hidden");
                $("#cancel-upload").removeClass("hidden");
            };

            reader.readAsDataURL(file);
        } else {
            showToast("warning","Please select a valid image file.");
        }
    });
    $("#cancel-upload").on("click", function (e) {
        e.preventDefault();

        // Reset the input file
        $("#profile-picture-upload").val("");

        // Hide preview and cancel button, show upload info
        $("#preview-image").addClass("hidden").attr("src", "");
        $("#upload-info").removeClass("hidden");
        $("#cancel-upload").addClass("hidden");
    });

    // Add this function near the top of your register.js
    let userRole = "";

    let currentStep = 1;
    const totalSteps = $(".form-step").length;
    let userContact = "";

    function goToStep(stepNumber) {
        if (stepNumber > 0 && stepNumber <= totalSteps) {
            currentStep = stepNumber;
            showStep(currentStep);
            updateProgressBar();
        }
    }

    function updateProgressBar() {
        const progressPercentage = ((currentStep - 1) / (totalSteps - 1)) * 100;
        $("#progress").css("width", progressPercentage + "%");

        $(".step").each(function (index) {
            const stepNum = index + 1;
            const $stepCircle = $(this).find(".step-circle");

            if (stepNum < currentStep) {
                $stepCircle
                    .addClass("bg-primary text-white")
                    .removeClass("bg-gray-300 text-gray-500");
                $stepCircle.html(
                    `<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>`
                );
            } else if (stepNum === currentStep) {
                $stepCircle
                    .addClass("bg-primary text-white")
                    .removeClass("bg-gray-300 text-gray-500");
                $stepCircle.html(stepNum);
            } else {
                $stepCircle
                    .addClass("bg-gray-300 text-gray-500")
                    .removeClass("bg-primary text-white");
                $stepCircle.html(stepNum);
            }
        });

        if (currentStep === totalSteps) {
            const $lastStepCircle = $(
                ".step[data-step='" + totalSteps + "'] .step-circle"
            );
            $lastStepCircle.addClass("bg-primary text-white");
            $lastStepCircle.find("svg").removeClass("hidden");
            $lastStepCircle.find("span").remove();
        }
    }

    function showStep(step) {
        $(".form-step").hide();
        $(`.form-step[data-step="${step}"]`).show();

        if (step === 2) {
            // Start timer on step 2
            startTimer(600);
        }
    }
    function goToNextStep() {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
            updateProgressBar();
        }
    }

    
$('#multi-step-form').on("click", "#resend-code", function (e) {
    e.preventDefault(); // Prevent the link from navigating
    const $link = $(this);

    // Optional: Prevent spamming by disabling the link while a request is in progress
    if ($link.hasClass('disabled')) {
        return;
    }
    $link.addClass('disabled').text('Sending...');

    // AJAX call to the resend endpoint
    $.ajax({
        url: '/register/verify-code/resend', // The route we created
        method: 'POST',
        data: {
            contact: userContact // Use the globally stored user email
        },
        success: function(response) {
            if (response.success) {
                showToast("success",response.message); // Notify the user
                startTimer(600); // Restart the timer
            }
        },
        error: function(xhr) {
            const message = xhr.responseJSON.message || 'An error occurred.';
            showToast("error",`Error: ${message}`);
        },
        complete: function() {
            // Re-enable the link after the request is complete
            $link.removeClass('disabled').text('Resend');
        }
    });
});


    $(".next-btn").on("click", function (e) {
        e.preventDefault();
        const $button = $(this);

        // --- Logic for Step 1: Registration ---
        // --- Step 1: Registration Details ---
        if (currentStep === 1) {
          const selectedRole = $('#role-value').val();
    if (!selectedRole) {
        showToast("warning",'Please select your role to continue.');
        return;
    }
            $(".error-message").text("");
         $button
  .prop("disabled", true)
  .addClass("flex justify-center items-center") // make button flex
  .html("<div class='animate-spin rounded-full w-6 h-6 border-t-2 border-b-2 border-white'></div>");


            $.ajax({
                url: "/register/step1",
                method: "POST",
                data: {
                    name: $("#full-name").val(),
                    role: $("#role-value").val(), // <-- SEND THE ROLE
                    contact: $("#contact").val(),
                    password: $("#password").val(),
                    password_confirmation: $("#confirm-password").val(),
                },
                success: function (response) {
                    if (response.success) {
                        userContact = $("#contact").val(); // Still save contact for drivers
                        userRole = response.role; // <-- STORE THE ROLE
                        // Handle the next step based on the server's response
                        goToNextStep();
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        // Add error handling for the new role field
                        const findErrorContainer = (selector) => {
                    return $(selector).closest('.relative:not(.mt-1)').find('.error-message');
                };
                
                // You can keep this error handling logic, but it needs to find the new role button
                if (errors.role) findErrorContainer('#role-button').text(errors.role[0]);
                if (errors.name) findErrorContainer('#full-name').text(errors.name[0]);
                if (errors.contact) findErrorContainer('#contact').text(errors.contact[0]);
                if (errors.password) {
                    findErrorContainer('#password').text(errors.password[0]);
                }
                    } else {
                        showToast("error","An unexpected server error occurred.");
                    }
                },
                complete: function () {
                    $button.prop("disabled", false).text("Sign Up");
                },
            });
        }
        // --- Logic for Step 2: Verification Code ---
        else if (currentStep === 2) {
            $("#verification-error").text("");
            $button.prop("disabled", true).text("Verifying...");

             const otpCode = $(".otp-input").map(function () { return $(this).val(); }).get().join("");
    $.ajax({
        url: '/register/verify-code',
        method: 'POST',
        data: {
            contact: userContact,
            code: otpCode,
        },
                success: function (response) {
        if (response.success) { // <-- ADD THIS CHECK
        if (userRole === "driver") {
            goToNextStep();
        } else {
            goToStep(5);
        }
    }
                },
               error: function(xhr) {
            let message = 'An unknown error occurred.';
            if (xhr.status === 422) {
                const errors = xhr.responseJSON.errors;
                if (errors && errors.code) {
                    // This will display "The code field is required."
                    message = errors.code[0];
                } else {
                    // Fallback for other 422 errors
                    message = xhr.responseJSON.message || 'Validation failed.';
                }
            }
            $('#verification-error').text(message);
        },
                complete: function () {
                    $button.prop("disabled", false).text("Verify Code");
                },
            });
        } else if (currentStep === 3) {
            if ($("#profile-picture-upload")[0].files.length === 0) {
                showToast("warning","Please upload a profile picture to continue.");
                return; // Stop the function
            }
            goToNextStep(); // If validation passes, simply go to the next step
        }
        // --- Logic for Step 4: Driving License & Final Submission ---
        else if (currentStep === 4) {
            // 1. Client-side validation: Check if license files were selected
            if (filesArray.length === 0) {
                // Using your global filesArray for licenses
                showToast("warning","Please upload your driving license to continue.");
                return; // Stop the function if no license is uploaded
            }

            // 2. Give user feedback
            $button.prop("disabled", true).text("Registering...");

            // 3. Create a FormData object to hold all data and files
            const formData = new FormData();
            formData.append("contact", userContact); // The email from step 1

            // 4. Append the profile picture file from Step 3's input
            const profilePictureFile = $("#profile-picture-upload")[0].files[0];
            if (profilePictureFile) {
                formData.append("profile_picture", profilePictureFile);
            }

            // 5. Append all the license files from the global filesArray
            filesArray.forEach((file, index) => {
                formData.append(`license[${index}]`, file);
            });

            // 6. Perform the AJAX call to the final registration endpoint
            $.ajax({
                url: "/register/complete", // The final endpoint we created
                method: "POST",
                data: formData,
                processData: false, // Important: Don't let jQuery process the data
                contentType: false, // Important: Let the browser set the multipart/form-data header

                success: function (response) {
                    if (response.success) {
                        // If successful, move to the final success screen (Step 5)
                        goToNextStep();
                    }
                },
                error: function (xhr) {
                    console.error(xhr.responseText); // Log the full error for debugging
                    let errorMessages =
                        "Registration failed. Please correct the following errors:";

                    if (xhr.status === 422) {
                        // 422 is a validation error from Laravel
                        const errors = xhr.responseJSON.errors;
                        for (const key in errors) {
                            // Format the error key for better readability (e.g., 'license.0' -> 'license 0')
                            const formattedKey = key
                                .replace("_", " ")
                                .replace(/\./g, " ");
                            errorMessages += `\n- ${formattedKey}: ${errors[key][0]}`;
                        }
                    } else {
                        // For 500 errors or other issues
                        errorMessages =
                            xhr.responseJSON.message ||
                            "An unexpected server error occurred. Please try again later.";
                    }
                    showToast("error",errorMessages); // Display the error message(errorMessages);
                },
                complete: function () {
                    // Re-enable the button whether the request succeeded or failed
                    $button.prop("disabled", false).text("Register");
                },
            });
        }

        // --- Default logic for other steps (3, 4) ---
        else {
            goToNextStep();
        }
    });

    $(".cancel-btn").on("click", function () {
        currentStep = 1;
        showStep(currentStep);
        updateProgressBar();
    });

    $("#start-over-btn").on("click", function () {
        // Get the URL from the button's data attribute
        const redirectUrl = $(this).data("redirect-url");

        // Redirect to the URL provided by the server
        window.location.href = redirectUrl;
    });

  

    






    // OTP input auto-focus
    $(".otp-input").on("keyup", function (e) {
        if (this.value.length === this.maxLength) {
            $(this).next(".otp-input").focus();
        } else if (e.key === "Backspace" && this.value.length === 0) {
            $(this).prev(".otp-input").focus();
        }
    });

    // Timer function
    let timerInterval;
   function startTimer(duration) {
    let timer = duration;
    let minutes, seconds;
    const display = $("#timer");

    clearInterval(timerInterval); // Clear any previous timer

    // UNCOMMENT THIS LINE: Immediately re-enable the link when the timer starts/restarts.
    $("#resend-code").removeClass("text-gray-400 cursor-not-allowed disabled").addClass("text-primary hover:text-primary").text('Resend');

    timerInterval = setInterval(function () {
        minutes = parseInt(timer / 60, 10);
        seconds = parseInt(timer % 60, 10);

        minutes = minutes < 10 ? "0" + minutes : minutes;
        seconds = seconds < 10 ? "0" + seconds : seconds;

        display.text(minutes + ":" + seconds + "s");

        // While timer is running, add the disabled class.
        $("#resend-code").addClass("text-gray-400 cursor-not-allowed disabled").removeClass("text-primary hover:text-primary");

        if (--timer < 0) {
            clearInterval(timerInterval);
            display.text("00:00s");
            
            // When timer finishes, explicitly REMOVE the 'disabled' class.
            $("#resend-code")
                .addClass("text-primary hover:text-primary")
                .removeClass("text-gray-400 cursor-not-allowed disabled");
        }
    }, 1000);
}

    // Initial setup
    showStep(currentStep);
    updateProgressBar();

    // Customize progress bar circle elements
    $(".step .step-circle").addClass(
        "w-10 h-10 rounded-full bg-gray-300 text-gray-500 flex items-center justify-center text-lg font-semibold transition-all duration-500 ease-in-out"
    );

    // ... The rest of your code from register.js ...
});