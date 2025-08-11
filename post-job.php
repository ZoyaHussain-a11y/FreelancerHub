<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("db.php");

    $title = $_POST['job_title'];
    $job_type = $_POST['job_type'];
    $category = $_POST['job_category'];
    $location_type = $_POST['location'];
    $start_date = $_POST['start_date'];
    $description = $_POST['job_description'];
    $experience_level = $_POST['experience'];
    $project_duration = $_POST['project_duration'];
    $preferred_location = $_POST['preferred_location'];
    $min_budget = $_POST['min_budget'];
    $max_budget = $_POST['max_budget'];
    $payment_terms = $_POST['payment_terms'];
    $posted_by = $_SESSION['id'];

    $query = "INSERT INTO tbl_jobs 
        (title, job_type, category, location_type, start_date, description, experience_level, project_duration, preferred_location, min_budget, max_budget, payment_terms, posted_by, date_posted, status)
        VALUES 
        ('$title', '$job_type', '$category', '$location_type', '$start_date', '$description', '$experience_level', '$project_duration', '$preferred_location', '$min_budget', '$max_budget', '$payment_terms', '$posted_by', NOW(), 'ForApproval')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Job posted successfully!'); window.location.href='job-listings.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }

    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post a Job - Freelancer Hub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="post-job.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="top-bar">
                <a href="home.php" class="logo">
                    <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
                </a>
                <div class="nav-links">
                    <a href="employers.php">Home</a>
                    <a href="jobs.php">My Jobs</a>
                    <a href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </header>

    <div class="hero-section">
        <div class="hero-content">
            <h1>Post Your Dream Project</h1>
            <p class="hero-subtitle">Connect with talented freelancers worldwide</p>
        </div>
    </div>

    <div class="post-job-container">
        <form class="post-job-form" method="post" action="">
            <div class="form-section">
                <div class="section-header">
                    <h3 class="section-title">Basic Information</h3>
                    <p class="section-description">Enter essential job details</p>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Job Title</label>
                        <input type="text" name="job_title" required>
                    </div>
                    <div class="form-group">
                        <label>Job Type</label>
                        <select name="job_type" required>
                            <option value="">Select Type</option>
                            <option value="full-time">Full-Time</option>
                            <option value="part-time">Part-Time</option>
                            <option value="freelance">Freelance</option>
                            <option value="contract">Contract</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="job-category">Category</label>
                    <select id="job-category" name="job_category" required>
                        <option value="">Select Category</option>
                        <optgroup label="Technology & Development">
                            <option value="web-development">Web Development</option>
                            <option value="mobile-apps">Mobile App Development</option>
                            <option value="software-engineering">Software Engineering</option>
                            <option value="programming">Programming</option>
                        </optgroup>
                        <optgroup label="Design & Creative">
                            <option value="web-design">Web Design</option>
                            <option value="graphic-design">Graphic Design</option>
                            <option value="ui-ux">UI/UX Design</option>
                            <option value="3d-design">3D Design</option>
                        </optgroup>
                        <optgroup label="Writing & Content">
                            <option value="content-writing">Content Writing</option>
                            <option value="technical-writing">Technical Writing</option>
                            <option value="copywriting">Copywriting</option>
                            <option value="blog-writing">Blog Writing</option>
                        </optgroup>
                        <optgroup label="Marketing & Sales">
                            <option value="digital-marketing">Digital Marketing</option>
                            <option value="social-media">Social Media Management</option>
                            <option value="seo">SEO Optimization</option>
                            <option value="sales">Sales & Business Development</option>
                        </optgroup>
                        <optgroup label="Data & Analytics">
                            <option value="data-analysis">Data Analysis</option>
                            <option value="data-science">Data Science</option>
                            <option value="business-intelligence">Business Intelligence</option>
                            <option value="machine-learning">Machine Learning</option>
                        </optgroup>
                    </select>
                </div>
            </div>

            <div class="form-section">
                <div class="section-header">
                    <h3 class="section-title">Job Details</h3>
                    <p class="section-description">Provide detailed information</p>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Location Type</label>
                        <select name="location" required>
                            <option value="remote">Remote</option>
                            <option value="onsite">On-site</option>
                            <option value="hybrid">Hybrid</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="job_description" rows="5" required></textarea>
                </div>
                <div class="form-group">
                    <label>Experience Level</label>
                    <div class="experience-levels">
                        <label><input type="radio" name="experience" value="entry" required> Entry</label>
                        <label><input type="radio" name="experience" value="intermediate"> Intermediate</label>
                        <label><input type="radio" name="experience" value="expert"> Expert</label>
                    </div>
                </div>
            </div>

            <div class="form-section">
                <div class="section-header">
                    <h3 class="section-title">Budget & Timeline</h3>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Project Duration</label>
                        <select name="project_duration" required>
                            <option value="1-2 weeks">1-2 weeks</option>
                            <option value="2-4 weeks">2-4 weeks</option>
                            <option value="1-2 months">1-2 months</option>
                            <option value="2+ months">2+ months</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Preferred Freelancer Location</label>
                        <select name="preferred_location" required>
                            <option value="anywhere">Any Location</option>
                            <option value="north-america">North America</option>
                            <option value="europe">Europe</option>
                            <option value="asia">Asia</option>
                            <option value="australia">Australia</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Budget ($)</label>
                    <div class="budget-range">
                        <input type="number" name="min_budget" placeholder="Min" required>
                        <span>to</span>
                        <input type="number" name="max_budget" placeholder="Max" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Payment Terms</label>
                    <select name="payment_terms" required>
                        <option value="hourly">Hourly</option>
                        <option value="fixed">Fixed Price</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="submit-btn">Post Job</button>
        </form>
    </div>
</body>
</html>
