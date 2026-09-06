<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>College Workshop Registration</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <header class="navbar">
        <div class="container nav-container">
            <a href="#" class="brand-logo">Edu<span>Pulse</span></a>
            <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle navigation menu">
                <span class="hamburger-icon"></span>
            </button>
            <nav class="nav-links" id="navLinks">
                <a href="#about" class="nav-item">About</a>
                <a href="#schedule" class="nav-item">Schedule</a>
                <a href="#register" class="btn-nav nav-item">Register Now</a>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero-section">
            <div class="container hero-container">
                <div class="hero-content">
                    <span class="badge">Annual Technical Workshop 2026</span>
                    <h1>Full-Stack Web Development BootCamp</h1>
                    <p>Master modern web architectures, API integration, and cloud deployment in an intensive 2-day hands-on workshop led by industry experts.</p>
                    <div class="hero-actions">
                        <a href="#register" class="btn btn-primary">Reserve Your Seat</a>
                        <a href="#schedule" class="btn btn-secondary">View Agenda</a>
                    </div>
                </div>
            </div>
        </section>

        <section id="about" class="details-section">
            <div class="container">
                <div class="section-title">
                    <h2>Event Details</h2>
                    <p>Everything you need to know about the upcoming session</p>
                </div>
                <div class="grid grid-3">
                    <div class="card detail-card">
                        <div class="card-icon">&#128197;</div>
                        <h3>Date & Time</h3>
                        <p>October 24–25, 2026</p>
                        <p class="subtext">09:00 AM – 04:00 PM IST</p>
                    </div>
                    <div class="card detail-card">
                        <div class="card-icon">&#128205;</div>
                        <h3>Location</h3>
                        <p>Main Campus Auditorium</p>
                        <p class="subtext">Block B, Tech Wing</p>
                    </div>
                    <div class="card detail-card">
                        <div class="card-icon">&#127891;</div>
                        <h3>Prerequisites</h3>
                        <p>Basic Programming Concepts</p>
                        <p class="subtext">Bring your own laptop</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="schedule" class="schedule-section">
            <div class="container">
                <div class="section-title">
                    <h2>Workshop Schedule</h2>
                    <p>Two days packed with learning and hands-on building</p>
                </div>
                <div class="grid grid-2">
                    <div class="card schedule-card">
                        <span class="day-badge">Day 1</span>
                        <h3>Frontend Architecture & Design Systems</h3>
                        <ul class="timeline">
                            <li><strong>09:00 AM:</strong> Keynote & Environment Setup</li>
                            <li><strong>11:00 AM:</strong> Semantic HTML5 & Modern CSS Layouts</li>
                            <li><strong>01:00 PM:</strong> Networking Lunch</li>
                            <li><strong>02:00 PM:</strong> Asynchronous JavaScript & State Management</li>
                        </ul>
                    </div>
                    <div class="card schedule-card">
                        <span class="day-badge">Day 2</span>
                        <h3>Backend Services & Cloud Deployment</h3>
                        <ul class="timeline">
                            <li><strong>09:00 AM:</strong> RESTful API Design with PHP & Databases</li>
                            <li><strong>11:00 AM:</strong> Authentication & Security Best Practices</li>
                            <li><strong>01:00 PM:</strong> Networking Lunch</li>
                            <li><strong>02:00 PM:</strong> Live Project Deployment & Q&A</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section id="register" class="registration-section">
            <div class="container form-container">
                <div class="form-wrapper">
                    <div class="form-header">
                        <h2>Register for the Workshop</h2>
                        <p>Fill out the form below to secure your spot. Seats are limited!</p>
                    </div>

                    <!-- Global Form Alert Container -->
                    <div id="formAlert" class="alert hidden" role="alert"></div>

                    <form id="registrationForm" class="registration-form" method="POST" action="php/register.php" novalidate>
                        <div class="form-group">
                            <label for="fullName">Full Name <span class="required-asterisk">*</span></label>
                            <input type="text" id="fullName" name="fullName" placeholder="e.g. John Doe" required>
                            <span class="error-message" id="fullNameError"></span>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address <span class="required-asterisk">*</span></label>
                            <input type="email" id="email" name="email" placeholder="e.g. john@example.com" required>
                            <span class="error-message" id="emailError"></span>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number <span class="required-asterisk">*</span></label>
                                <input type="tel" id="phone" name="phone" placeholder="e.g. 9876543210" required>
                                <span class="error-message" id="phoneError"></span>
                            </div>
                            <div class="form-group">
                                <label for="department">Department <span class="required-asterisk">*</span></label>
                                <select id="department" name="department" required>
                                    <option value="" disabled selected>Select Department</option>
                                    <option value="Computer Engineering">Computer Engineering</option>
                                    <option value="Information Technology">Information Technology</option>
                                    <option value="Electronics & Telecommunication">Electronics & Telecommunication</option>
                                    <option value="Mechanical Engineering">Mechanical Engineering</option>
                                    <option value="Other">Other</option>
                                </select>
                                <span class="error-message" id="departmentError"></span>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="academicYear">Academic Year <span class="required-asterisk">*</span></label>
                                <select id="academicYear" name="academicYear" required>
                                    <option value="" disabled selected>Select Year</option>
                                    <option value="First Year">First Year</option>
                                    <option value="Second Year">Second Year</option>
                                    <option value="Third Year">Third Year</option>
                                    <option value="Final Year">Final Year</option>
                                </select>
                                <span class="error-message" id="academicYearError"></span>
                            </div>
                            <div class="form-group">
                                <label for="studentId">Student ID / Roll No. <span class="required-asterisk">*</span></label>
                                <input type="text" id="studentId" name="studentId" placeholder="e.g. CS2026001" required>
                                <span class="error-message" id="studentIdError"></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Prior Coding Experience <span class="required-asterisk">*</span></label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="experience" value="Beginner" checked> Beginner
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="experience" value="Intermediate"> Intermediate
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="experience" value="Advanced"> Advanced
                                </label>
                            </div>
                        </div>

                        <button type="submit" id="submitBtn" class="btn btn-submit">
                            <span class="btn-text">Complete Registration</span>
                            <span class="spinner hidden"></span>
                        </button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 EduPulse Workshop Portal. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>