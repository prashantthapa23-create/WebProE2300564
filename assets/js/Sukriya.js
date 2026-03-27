/* ==========================================
   Sukriya.js
   Author: Sukriya Khatri
   Module: BIT210 - Web Programming
   Scope : Learner Enrolment, Mock Payment
           Validation & Course Review Handler
   ========================================== */

/**
 * validateEnrolmentForm()
 * Validates the learner enrolment form fields.
 * @returns {boolean}
 */
function validateEnrolmentForm() {
    const name  = document.getElementById('learnerName');
    const email = document.getElementById('learnerEmail');
    const phone = document.getElementById('learnerPhone');
    let isValid = true;

    clearFieldErrors();

    // Full name
    if (!name || name.value.trim().length < 3) {
        setFieldError(name, 'Full name must be at least 3 characters.');
        isValid = false;
    }

    // Email
    const emailRgx = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!email || !emailRgx.test(email.value.trim())) {
        setFieldError(email, 'Please enter a valid email address.');
        isValid = false;
    }

    // Phone: 10-12 digits
    if (!phone || !/^[0-9]{10,12}$/.test(phone.value.trim())) {
        setFieldError(phone, 'Phone number must be 10-12 digits.');
        isValid = false;
    }

    return isValid;
}

/**
 * validatePaymentFields()
 * Validates the mock credit card payment form.
 * In production this is replaced by a payment gateway SDK.
 * @returns {boolean}
 */
function validatePaymentFields() {
    const cardNum = document.getElementById('cardNumber');
    const expiry  = document.getElementById('cardExpiry');
    const cvv     = document.getElementById('cardCVV');
    const name    = document.getElementById('cardName');
    let valid     = true;

    clearFieldErrors();

    // Card name
    if (!name || name.value.trim().length < 3) {
        setFieldError(name, 'Please enter the name on the card.');
        valid = false;
    }

    // Card number: strip spaces then check 16 digits
    if (!cardNum || !/^[0-9]{16}$/.test(cardNum.value.replace(/\s/g, ''))) {
        setFieldError(cardNum, 'Card number must be exactly 16 digits.');
        valid = false;
    }

    // Expiry: MM/YY format and not in the past
    if (!expiry || !/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(expiry.value)) {
        setFieldError(expiry, 'Expiry date must be in MM/YY format.');
        valid = false;
    } else {
        const parts   = expiry.value.split('/');
        const expDate = new Date(2000 + parseInt(parts[1]), parseInt(parts[0]) - 1, 1);
        if (expDate < new Date()) {
            setFieldError(expiry, 'This card has expired.');
            valid = false;
        }
    }

    // CVV: exactly 3 digits
    if (!cvv || !/^[0-9]{3}$/.test(cvv.value)) {
        setFieldError(cvv, 'CVV must be exactly 3 digits.');
        valid = false;
    }

    return valid;
}

/**
 * formatCardNumber(input)
 * Formats the card number input to groups of 4 digits (e.g. 1234 5678 9012 3456).
 * Enhances the user experience during card entry.
 */
function formatCardNumber(input) {
    let value = input.value.replace(/\D/g, '').substring(0, 16);
    value     = value.replace(/(.{4})/g, '$1 ').trim();
    input.value = value;
}

/**
 * handleStarRating()
 * Listens for star radio input changes and updates the
 * visible rating label to provide user feedback.
 */
function handleStarRating() {
    const stars = document.querySelectorAll('.star-rating input[type="radio"]');
    const label = document.getElementById('ratingLabel');
    const ratingLabels = {
        '1': '★ Poor',
        '2': '★★ Fair',
        '3': '★★★ Good',
        '4': '★★★★ Very Good',
        '5': '★★★★★ Excellent'
    };

    stars.forEach(function (star) {
        star.addEventListener('change', function () {
            if (label) {
                label.textContent = 'Your rating: ' + ratingLabels[this.value] + ' (' + this.value + '/5)';
                label.className   = 'text-warning fw-semibold';
            }
        });
    });
}

/**
 * validateReviewForm()
 * Ensures a star rating is selected and feedback has enough text.
 * @returns {boolean}
 */
function validateReviewForm() {
    const selected = document.querySelector('.star-rating input:checked');
    const feedback = document.getElementById('feedbackText');
    let ok         = true;

    clearFieldErrors();

    if (!selected) {
        const ratingWrap = document.getElementById('starRatingWrap');
        if (ratingWrap) {
            ratingWrap.classList.add('border', 'border-danger', 'rounded', 'p-2');
        }
        alert('Please select a star rating before submitting your review.');
        ok = false;
    }

    if (feedback && feedback.value.trim().length < 10) {
        setFieldError(feedback, 'Your feedback must be at least 10 characters.');
        ok = false;
    }

    return ok;
}

/**
 * printReceipt()
 * Triggers the browser print dialog for the receipt page.
 * CSS @media print hides all non-receipt elements.
 */
function printReceipt() {
    window.print();
}

/**
 * filterCourses()
 * Live search for the course browsing page.
 * Filters course cards based on title or category text.
 */
function filterCourses() {
    const input   = document.getElementById('courseSearch');
    if (!input) return;
    const query   = input.value.toLowerCase();
    const cards   = document.querySelectorAll('.course-card-wrapper');

    cards.forEach(function (card) {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(query) ? '' : 'none';
    });
}

/* === Shared Helpers === */

function setFieldError(el, msg) {
    if (!el) return;
    el.classList.add('is-invalid');
    let fb = el.nextElementSibling;
    if (!fb || !fb.classList.contains('invalid-feedback')) {
        fb = document.createElement('div');
        fb.className = 'invalid-feedback';
        el.parentNode.insertBefore(fb, el.nextSibling);
    }
    fb.textContent = msg;
}

function clearFieldErrors() {
    document.querySelectorAll('.is-invalid').forEach(function (el) {
        el.classList.remove('is-invalid');
    });
    document.querySelectorAll('.invalid-feedback').forEach(function (el) {
        el.textContent = '';
    });
}

/* === DOM Ready === */
document.addEventListener('DOMContentLoaded', function () {
    // Initialise star rating
    handleStarRating();

    // Course search
    const courseSearch = document.getElementById('courseSearch');
    if (courseSearch) courseSearch.addEventListener('keyup', filterCourses);

    // Card number formatter
    const cardNumInput = document.getElementById('cardNumber');
    if (cardNumInput) cardNumInput.addEventListener('input', function () { formatCardNumber(this); });

    // Enrolment form
    const enrolForm = document.getElementById('enrolForm');
    if (enrolForm) {
        enrolForm.addEventListener('submit', function (e) {
            if (!validateEnrolmentForm()) e.preventDefault();
        });
    }

    // Payment form
    const payForm = document.getElementById('paymentForm');
    if (payForm) {
        payForm.addEventListener('submit', function (e) {
            if (!validatePaymentFields()) e.preventDefault();
        });
    }

    // Review form
    const reviewForm = document.getElementById('reviewForm');
    if (reviewForm) {
        reviewForm.addEventListener('submit', function (e) {
            if (!validateReviewForm()) e.preventDefault();
        });
    }
});
