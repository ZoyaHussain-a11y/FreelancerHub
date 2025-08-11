<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Freelancer Hub - Contact Us</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="ContactUs.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="top-bar">
                <a href="home.html" class="logo">
                    <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
                </a>
                <div class="nav-links">
                    <a href="home.php" class="active">Home</a>
                </div>
            </div>
        </div>
    </header>

    <div class="container">
        <div class="content-wrapper">
            <div class="left-section">
                <div class="background-image"></div>
                <div class="overlay-text">
                    <h2>Get in Touch</h2>
                    <p>We're here to help with any questions you have!</p>
                </div>
            </div>
            <div class="right-section">
                <div class="form-container">
                    <div class="form-header">
                        <h1>Contact Us</h1>
                        <p class="subtitle">We'd love to hear from you! Fill out the form below and we'll get back to you as soon as possible.</p>
                    </div>
                    
                    <form id="contactForm" onsubmit="return validateForm()">
                        <div class="form-group">
                            <div class="input-group">
                                <label for="first-name">First Name</label>
                                <input type="text" id="first-name" name="firstName" placeholder="John" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <label for="last-name">Last Name</label>
                                <input type="text" id="last-name" name="lastName" placeholder="Doe" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="john.doe@example.com" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <label for="phone">Phone (Optional)</label>
                                <input type="tel" id="phone" name="phone" placeholder="1230-4567890">
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <label for="role">Your Role</label>
                                <select id="role" name="role" required>
                                    <option value="">Select your role</option>
                                    <option value="employer">I am a Employer</option>
                                    <option value="freelancer">I am a Freelancer</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <label for="category">Message Category</label>
                                <select id="category" name="category" required>
                                    <option value="">Select category</option>
                                    <option value="support">Technical Support</option>
                                    <option value="job-help">Job Posting Help</option>
                                    <option value="payment">Payment Query</option>
                                    <option value="report">Report Issue</option>
                                    <option value="job-app">Job Application</option>
                                    <option value="feature">Feature Request</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="input-group">
                                <label for="message">Your Message</label>
                                <textarea id="message" name="message" placeholder="Type your message here..." rows="5" required></textarea>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="buttons">
                                <button type="submit" class="submit-btn">
                                    Submit Message
                                </button>
                                <button type="reset" class="reset-btn">
                                    Clear Form
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        // Contact form functionality
        document.addEventListener('DOMContentLoaded', function() {
            // Form validation
            const contactForm = document.querySelector('.contact-form');
            
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Validate form fields
                    const name = document.querySelector('#name').value.trim();
                    const email = document.querySelector('#email').value.trim();
                    const message = document.querySelector('#message').value.trim();
                    
                    let isValid = true;
                    const errorMessages = [];

                    // Name validation
                    if (!name) {
                        errorMessages.push('Please enter your name');
                        isValid = false;
                    }

                    // Email validation
                    if (!email) {
                        errorMessages.push('Please enter your email');
                        isValid = false;
                    } else if (!isValidEmail(email)) {
                        errorMessages.push('Please enter a valid email address');
                        isValid = false;
                    }

                    // Message validation
                    if (!message) {
                        errorMessages.push('Please enter your message');
                        isValid = false;
                    }

                    // Display error messages
                    if (!isValid) {
                        const errorDiv = document.querySelector('.error-messages');
                        if (errorDiv) {
                            errorDiv.innerHTML = errorMessages.join('<br>');
                            errorDiv.style.display = 'block';
                        }
                        return;
                    }

                    // Show loading state
                    const submitBtn = contactForm.querySelector('.submit-btn');
                    const originalText = submitBtn.textContent;
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'Sending...';

                    // Simulate form submission
                    setTimeout(() => {
                        // Reset form
                        contactForm.reset();
                        
                        // Show success message
                        const successDiv = document.querySelector('.success-message');
                        if (successDiv) {
                            successDiv.style.display = 'block';
                            
                            // Hide success message after 3 seconds
                            setTimeout(() => {
                                successDiv.style.display = 'none';
                            }, 3000);
                        }

                        // Reset submit button
                        submitBtn.disabled = false;
                        submitBtn.textContent = originalText;
                    }, 2000);
                });
            }

            // Email validation function
            function isValidEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            // Real-time validation
            const formFields = contactForm.querySelectorAll('input, textarea');
            
            formFields.forEach(field => {
                field.addEventListener('input', function() {
                    const errorDiv = this.nextElementSibling;
                    
                    if (errorDiv && errorDiv.classList.contains('error-message')) {
                        errorDiv.style.display = 'none';
                    }

                    if (this.id === 'email' && !isValidEmail(this.value)) {
                        if (errorDiv) {
                            errorDiv.textContent = 'Please enter a valid email address';
                            errorDiv.style.display = 'block';
                        }
                    }
                });
            });

            // Reset button functionality
            const resetBtn = contactForm.querySelector('.reset-btn');
            
            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    contactForm.reset();
                    const errorDiv = document.querySelector('.error-messages');
                    if (errorDiv) {
                        errorDiv.style.display = 'none';
                    }
                });
            }

            // Form field focus styles
            const formInputs = contactForm.querySelectorAll('input, textarea');
            
            formInputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.classList.add('focused');
                });

                input.addEventListener('blur', function() {
                    if (!this.value) {
                        this.parentElement.classList.remove('focused');
                    }
                });
            });
        });
    </script>
</body>
</html>
