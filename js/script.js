document.addEventListener('DOMContentLoaded', () => {
    // DOM Elements
    const form = document.getElementById('registrationForm');
    const fullNameInput = document.getElementById('fullName');
    const emailInput = document.getElementById('email');
    const phoneInput = document.getElementById('phone');
    const departmentSelect = document.getElementById('department');
    const academicYearSelect = document.getElementById('academicYear');
    const studentIdInput = document.getElementById('studentId');
    const submitBtn = document.getElementById('submitBtn');
    const btnText = submitBtn.querySelector('.btn-text');
    const spinner = submitBtn.querySelector('.spinner');
    const formAlert = document.getElementById('formAlert');
    
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const navLinks = document.getElementById('navLinks');
    const navItems = document.querySelectorAll('.nav-item');

    // Validation Regex Patterns
    const patterns = {
        fullName: /^[a-zA-Z\s]{3,50}$/,
        email: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
        phone: /^[0-9]{10}$/,
        studentId: /^[a-zA-Z0-9\/-]{4,20}$/
    };

    // Initialize Event Listeners
    initNavigation();
    initFormValidation();

    // Mobile Navigation Toggle
    function initNavigation() {
        if (mobileMenuBtn && navLinks) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenuBtn.classList.toggle('active');
                navLinks.classList.toggle('active');
            });

            // Close menu when clicking a link
            navItems.forEach(item => {
                item.addEventListener('click', () => {
                    mobileMenuBtn.classList.remove('active');
                    navLinks.classList.remove('active');
                });
            });
        }
    }

    // Form Field Validation Handlers
    function initFormValidation() {
        // Blur / Input Listeners for Real-time feedback
        fullNameInput.addEventListener('input', () => validateFullName());
        emailInput.addEventListener('input', () => validateEmail());
        phoneInput.addEventListener('input', () => validatePhone());
        departmentSelect.addEventListener('change', () => validateDepartment());
        academicYearSelect.addEventListener('change', () => validateAcademicYear());
        studentIdInput.addEventListener('input', () => validateStudentId());

        // Form Submit Handler
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            // Run all validations
            const isValidName = validateFullName();
            const isValidEmail = validateEmail();
            const isValidPhone = validatePhone();
            const isValidDepartment = validateDepartment();
            const isValidYear = validateAcademicYear();
            const isValidStudentId = validateStudentId();

            const isFormValid = isValidName && isValidEmail && isValidPhone && 
                                isValidDepartment && isValidYear && isValidStudentId;

            if (isFormValid) {
                simulateFormSubmission();
            } else {
                showAlert('Please correct the highlighted errors before submitting.', 'danger');
            }
        });
    }

    // Individual Field Validators
    function validateFullName() {
        const value = fullNameInput.value.trim();
        if (value === '') {
            return setError(fullNameInput, 'fullNameError', 'Full name is required.');
        } else if (!patterns.fullName.test(value)) {
            return setError(fullNameInput, 'fullNameError', 'Name must contain only letters (min 3 characters).');
        }
        return setSuccess(fullNameInput, 'fullNameError');
    }

    function validateEmail() {
        const value = emailInput.value.trim();
        if (value === '') {
            return setError(emailInput, 'emailError', 'Email address is required.');
        } else if (!patterns.email.test(value)) {
            return setError(emailInput, 'emailError', 'Enter a valid email address.');
        }
        return setSuccess(emailInput, 'emailError');
    }

    function validatePhone() {
        const value = phoneInput.value.trim();
        if (value === '') {
            return setError(phoneInput, 'phoneError', 'Phone number is required.');
        } else if (!patterns.phone.test(value)) {
            return setError(phoneInput, 'phoneError', 'Enter a valid 10-digit phone number.');
        }
        return setSuccess(phoneInput, 'phoneError');
    }

    function validateDepartment() {
        if (departmentSelect.value === '') {
            return setError(departmentSelect, 'departmentError', 'Please select a department.');
        }
        return setSuccess(departmentSelect, 'departmentError');
    }

    function validateAcademicYear() {
        if (academicYearSelect.value === '') {
            return setError(academicYearSelect, 'academicYearError', 'Please select your academic year.');
        }
        return setSuccess(academicYearSelect, 'academicYearError');
    }

    function validateStudentId() {
        const value = studentIdInput.value.trim();
        if (value === '') {
            return setError(studentIdInput, 'studentIdError', 'Student ID / Roll No. is required.');
        } else if (!patterns.studentId.test(value)) {
            return setError(studentIdInput, 'studentIdError', 'Enter a valid ID (4-20 alphanumeric characters).');
        }
        return setSuccess(studentIdInput, 'studentIdError');
    }

    // Helper UI Functions
    function setError(inputElement, errorSpanId, message) {
        inputElement.classList.add('is-invalid');
        inputElement.classList.remove('is-valid');
        const errorSpan = document.getElementById(errorSpanId);
        if (errorSpan) {
            errorSpan.textContent = message;
        }
        return false;
    }

    function setSuccess(inputElement, errorSpanId) {
        inputElement.classList.remove('is-invalid');
        inputElement.classList.add('is-valid');
        const errorSpan = document.getElementById(errorSpanId);
        if (errorSpan) {
            errorSpan.textContent = '';
        }
        return true;
    }

    function showAlert(message, type) {
        formAlert.textContent = message;
        formAlert.className = `alert alert-${type}`;
        formAlert.classList.remove('hidden');
        
        // Scroll to alert smoothly if out of view
        formAlert.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function hideAlert() {
        formAlert.classList.add('hidden');
    }

    // Simulate Client-Side Async Handling (Pre-PHP Phase)
    function simulateFormSubmission() {
        hideAlert();
        setLoadingState(true);

        setTimeout(() => {
            setLoadingState(false);
            showAlert('Frontend validation successful! Ready for Phase 3 integration.', 'success');
            
            // Reset form fields state visual
            form.reset();
            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.classList.remove('is-valid', 'is-invalid');
            });
        }, 1200);
    }

    function setLoadingState(isLoading) {
        if (isLoading) {
            submitBtn.disabled = true;
            btnText.textContent = 'Processing...';
            spinner.classList.remove('hidden');
        } else {
            submitBtn.disabled = false;
            btnText.textContent = 'Complete Registration';
            spinner.classList.add('hidden');
        }
    }
});