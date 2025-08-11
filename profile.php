<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Freelancer Hub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="profile.css">
    <script src="profile.js"></script>
</head>
<body>
    <!-- Main Site Header -->
    <header>
        <div class="container">
            <div class="top-bar">
                <div class="logo">
                    <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
                </div>
                <div class="nav-links">
                    <a href="home.php">Home</a>
                </div>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="profile-wrapper">
                <div class="profile-header">
                    <h1>My Profile</h1>
                    <button class="edit-btn" id="editProfile">
                        <i class="fas fa-edit"></i> Edit Profile
                    </button>
                </div>

                <div class="profile-content">
                    <!-- Personal Information -->
                    <div class="profile-section">
                        <h2>Personal Information</h2>
                        <div class="profile-fields">
                            <div class="field-group">
                                <label>Full Name</label>
                                <div class="field-value" id="fullName">John Doe</div>
                                <input type="text" id="fullNameInput" class="edit-input" style="display: none;">
                            </div>
                            <div class="field-group">
                                <label>Email Address</label>
                                <div class="field-value" id="email">john.doe@example.com</div>
                                <input type="email" id="emailInput" class="edit-input" style="display: none;">
                            </div>
                            <div class="field-group">
                                <label>Phone Number</label>
                                <div class="field-value" id="phone">(555) 123-4567</div>
                                <input type="tel" id="phoneInput" class="edit-input" style="display: none;">
                            </div>
                            <div class="field-group">
                                <label>Location</label>
                                <div class="field-value" id="location">New York, NY</div>
                                <input type="text" id="locationInput" class="edit-input" style="display: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Professional Information -->
                    <div class="profile-section">
                        <h2>Professional Information</h2>
                        <div class="profile-fields">
                            <div class="field-group">
                                <label>Job Title</label>
                                <div class="field-value" id="jobTitle">Software Developer</div>
                                <input type="text" id="jobTitleInput" class="edit-input" style="display: none;">
                            </div>
                            <div class="field-group">
                                <label>Years of Experience</label>
                                <div class="field-value" id="experience">5 years</div>
                                <input type="number" id="experienceInput" class="edit-input" style="display: none;">
                            </div>
                            <div class="field-group">
                                <label>Skills</label>
                                <div class="field-value" id="skills">JavaScript, React, Node.js</div>
                                <input type="text" id="skillsInput" class="edit-input" style="display: none;">
                            </div>
                        </div>
                    </div>

                    <!-- Account Settings -->
                    <div class="profile-section">
                        <h2>Account Settings</h2>
                        <div class="profile-fields">
                            <div class="field-group">
                                <label>Password</label>
                                <div class="field-value">••••••••</div>
                                <input type="password" id="passwordInput" class="edit-input" style="display: none;">
                                <button class="change-password" style="display: none;">Change Password</button>
                            </div>
                        </div>
                    </div>

                    <!-- Save/Cancel Buttons -->
                    <div class="action-buttons" style="margin-top: 2rem; background-color: #f8f9fa; padding: 0.5rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);">
                        <button class="btn save-changes" id="saveChanges">Save</button>
                        <button class="btn cancel-changes" id="cancelChanges">Cancel</button>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script>
        // Profile editing functionality
        document.addEventListener('DOMContentLoaded', function() {
            const editBtn = document.getElementById('editProfile');
            const saveBtn = document.getElementById('saveChanges');
            const cancelBtn = document.getElementById('cancelChanges');
            const actionButtons = document.querySelector('.action-buttons');
            const editInputs = document.querySelectorAll('.edit-input');
            const fieldValues = document.querySelectorAll('.field-value');

            // Toggle edit mode
            editBtn.addEventListener('click', function() {
                actionButtons.style.display = 'flex';
                editInputs.forEach(input => input.style.display = 'block');
                fieldValues.forEach(value => value.style.display = 'none');
                editBtn.style.display = 'none';
            });

            // Save changes
            saveBtn.addEventListener('click', function() {
                // Update field values with input values
                fieldValues.forEach((value, index) => {
                    const input = editInputs[index];
                    if (input.value.trim()) {
                        value.textContent = input.value;
                    }
                    value.style.display = 'block';
                });
                
                // Hide edit mode elements
                editInputs.forEach(input => input.style.display = 'none');
                actionButtons.style.display = 'none';
                editBtn.style.display = 'block';

                // Show success message
                alert('Profile updated successfully!');
            });

            // Cancel changes
            cancelBtn.addEventListener('click', function() {
                // Hide edit mode elements
                editInputs.forEach(input => input.style.display = 'none');
                actionButtons.style.display = 'none';
                fieldValues.forEach(value => value.style.display = 'block');
                editBtn.style.display = 'block';
            });

            // Input validation
            editInputs.forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.borderColor = '#4596a4';
                    } else {
                        this.style.borderColor = '#ddd';
                    }
                });
            });
        });
    </script>
</body>
</html>
