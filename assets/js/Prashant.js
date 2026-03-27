/* ==========================================
   Prashant.js
   Author: Prashant Thapa (e2300564)
   Module: BIT210 - Web Programming
   Scope : Provider Registration & Login
           Client-side Validation + File Preview
   ========================================== */

/**
 * validateRegistrationForm()
 * Validates all registration form fields before submission.
 * Uses regex for email and contact number format checking.
 * @returns {boolean} true if all validations pass
 */
function validateRegistrationForm() {
    const orgName   = document.getElementById('orgName');
    const email     = document.getElementById('email');
    const contact   = document.getElementById('contact');
    const profile   = document.getElementById('orgProfile');
    const password  = document.getElementById('password');
    const confirm   = document.getElementById('confirmPassword');
    let isValid     = true;

    // Clear all previous error states
    clearAllErrors();

    // Organisation Name - required, min 3 chars
    if (!orgName || orgName.value.trim().length < 3) {
        showError(orgName, 'Organisation name must be at least 3 characters.');
        isValid = false;
    }

    // Email - regex validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email.value.trim())) {
        showError(email, 'Please enter a valid email address.');
        isValid = false;
    }

    // Contact number - 10 to 12 digits
    const contactRegex = /^[0-9]{10,12}$/;
    if (!contact || !contactRegex.test(contact.value.trim())) {
        showError(contact, 'Contact number must be 10-12 digits, numbers only.');
        isValid = false;
    }

    // Organisation profile - min 20 characters
    if (!profile || profile.value.trim().length < 20) {
        showError(profile, 'Please provide at least 20 characters describing your organisation.');
        isValid = false;
    }

    // Password - min 8 chars, must contain letter and number
    const pwdRegex = /^(?=.*[A-Za-z])(?=.*\d).{8,}$/;
    if (!password || !pwdRegex.test(password.value)) {
        showError(password, 'Password must be at least 8 characters with letters and numbers.');
        isValid = false;
    }

    // Confirm password match
    if (confirm && password && confirm.value !== password.value) {
        showError(confirm, 'Passwords do not match.');
        isValid = false;
    }

    // Scroll to first error
    if (!isValid) {
        const firstError = document.querySelector('.is-invalid');
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    return isValid;
}

/**
 * validateLoginForm()
 * Validates email and password fields on the login form.
 * @returns {boolean}
 */
function validateLoginForm() {
    const email    = document.getElementById('email');
    const password = document.getElementById('password');
    let isValid    = true;

    clearAllErrors();

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRegex.test(email.value.trim())) {
        showError(email, 'Please enter a valid email address.');
        isValid = false;
    }

    if (!password || password.value.trim() === '') {
        showError(password, 'Password is required.');
        isValid = false;
    }

    return isValid;
}

/**
 * previewDocuments()
 * Reads selected file names and displays them as a list
 * so the user can confirm what they are uploading.
 */
function previewDocuments() {
    const input   = document.getElementById('docUpload');
    const preview = document.getElementById('filePreview');
    if (!input || !preview) return;

    preview.innerHTML = '';

    if (input.files.length === 0) {
        preview.innerHTML = '<li class="list-group-item text-muted small">No files selected.</li>';
        return;
    }

    Array.from(input.files).forEach(function (file) {
        const li       = document.createElement('li');
        li.className   = 'list-group-item d-flex justify-content-between align-items-center py-2';
        const sizeKB   = (file.size / 1024).toFixed(1);
        const icon     = file.name.endsWith('.pdf') ? 'bi-file-earmark-pdf text-danger' : 'bi-file-earmark text-primary';
        li.innerHTML   = '<span><i class="bi ' + icon + ' me-2"></i>' + file.name + '</span>' +
                         '<span class="badge bg-secondary">' + sizeKB + ' KB</span>';
        preview.appendChild(li);
    });
}

/* === Helpers === */

/**
 * showError(element, message)
 * Applies Bootstrap is-invalid styling and sets feedback text.
 */
function showError(element, message) {
    if (!element) return;
    element.classList.add('is-invalid');
    // Try to find the next sibling .invalid-feedback
    let feedback = element.nextElementSibling;
    if (!feedback || !feedback.classList.contains('invalid-feedback')) {
        // Create one if it doesn't exist
        feedback = document.createElement('div');
        feedback.className = 'invalid-feedback';
        element.parentNode.insertBefore(feedback, element.nextSibling);
    }
    feedback.textContent = message;
}

/**
 * clearAllErrors()
 * Removes all validation error states from the form.
 */
function clearAllErrors() {
    document.querySelectorAll('.is-invalid').forEach(function (el) {
        el.classList.remove('is-invalid');
    });
    document.querySelectorAll('.invalid-feedback').forEach(function (el) {
        el.textContent = '';
    });
}

/* === Event Listeners (DOM Ready) === */
document.addEventListener('DOMContentLoaded', function () {

    // Registration form
    const regForm = document.getElementById('registrationForm');
    if (regForm) {
        const docInput = document.getElementById('docUpload');
        if (docInput) docInput.addEventListener('change', previewDocuments);

        regForm.addEventListener('submit', function (e) {
            if (!validateRegistrationForm()) e.preventDefault();
        });
    }

    // Login form
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            if (!validateLoginForm()) e.preventDefault();
        });
    }

    // Learner registration form
    const learnerRegForm = document.getElementById('learnerRegForm');
    if (learnerRegForm) {
        learnerRegForm.addEventListener('submit', function (e) {
            if (!validateRegistrationForm()) e.preventDefault();
        });
    }
});
