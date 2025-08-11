<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Freelancer') {
    header("Location: login.php");
    exit();
}

$freelancerName = $_SESSION['name'] ?? 'Freelancer';
$role = $_SESSION['role'] ?? 'Freelancer';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $freelancer_id = $_SESSION['id'];
    $job_id = $_POST['job_id'];
    $first_name = mysqli_real_escape_string($conn, $_POST['first_name']);
    $last_name = mysqli_real_escape_string($conn, $_POST['last_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $experience = mysqli_real_escape_string($conn, $_POST['experience']);
    $skills = mysqli_real_escape_string($conn, $_POST['skills']);
    $cover_letter = mysqli_real_escape_string($conn, $_POST['cover_letter']);

    $resume_path = '';
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $targetDir = "uploads/resumes/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);
        $filename = uniqid() . "_" . basename($_FILES['resume']['name']);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES['resume']['tmp_name'], $targetFile)) {
            $resume_path = $targetFile;
        } else {
            echo "<script>alert('Resume upload failed.');</script>";
        }
    }

    $sql = "INSERT INTO tbl_job_applications (job_id, freelancer_id, first_name, last_name, email, phone, experience, skills, cover_letter, status, resume, applied_at)
            VALUES ('$job_id', '$freelancer_id', '$first_name', '$last_name', '$email', '$phone', '$experience', '$skills', '$cover_letter', 'ForApproval', '$resume_path', NOW())";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Application submitted successfully'); window.location.href='job-listings.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Apply for Job - Freelancer Hub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="home.css" />
    <link rel="stylesheet" href="apply.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>
<body>

<header>
  <div class="container">
    <div class="top-bar">
      <a href="freelancerss.php" class="logo">
        <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
      </a>
      <div class="nav-links">
        <a href="freelancerss.php">Home</a>
        <a href="logout.php">Log Out</a>
      </div>
    </div>
  </div>
</header>

<div class="apply-page">
  <div class="apply-content">
    
    <!-- Left Section -->
    <div class="left-section">
      <div class="apply-hero">
        <h1 class="apply-title">Apply for Job</h1>
        <p class="apply-subtitle">Submit your application for the job position</p>
      </div>
      <div class="apply-image">
        <img src="images/contactt.jpg" alt="Professional workspace" class="apply-image-content" />
      </div>
    </div>

    <!-- Right Section -->
    <div class="right-section">
      <form class="apply-form" method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="job_id" value="<?= isset($_GET['job_id']) ? htmlspecialchars($_GET['job_id']) : '1' ?>" />

        <!-- Personal Info -->
        <div class="form-section">
          <div class="section-header">
            <h3 class="section-title">Personal Information</h3>
            <p class="section-description">Enter your personal details</p>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="first_name">First Name</label>
              <input type="text" name="first_name" id="first_name" required>
            </div>
            <div class="form-group">
              <label for="last_name">Last Name</label>
              <input type="text" name="last_name" id="last_name" required>
            </div>
          </div>
          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required>
          </div>
          <div class="form-group">
            <label for="phone">Phone</label>
            <input type="tel" name="phone" id="phone" required>
          </div>
        </div>

        <!-- Experience -->
        <div class="form-section">
          <div class="section-header">
            <h3 class="section-title">Professional Information</h3>
            <p class="section-description">Provide your experience and skills</p>
          </div>
          <div class="form-group">
            <label for="experience">Years of Experience</label>
            <select name="experience" id="experience" required>
              <option value="">Select Experience</option>
              <option value="0">Less than 1 year</option>
              <option value="1">1-2 years</option>
              <option value="2">2-3 years</option>
              <option value="3">3+ years</option>
            </select>
          </div>
          <div class="form-group">
            <label for="skills">Skills</label>
            <input type="text" name="skills" id="skills" placeholder="e.g., HTML, CSS, PHP" required>
          </div>
        </div>

        <!-- Cover Letter -->
        <div class="form-section">
          <div class="section-header">
            <h3 class="section-title">Cover Letter</h3>
            <p class="section-description">Tell us why you're a great fit</p>
          </div>
          <div class="form-group">
            <label for="cover_letter">Cover Letter</label>
            <textarea name="cover_letter" id="cover_letter" rows="6" required></textarea>
          </div>
        </div>

        <!-- Resume Upload -->
        <div class="form-section">
          <div class="section-header">
            <h3 class="section-title">Attachments</h3>
            <p class="section-description">Upload your resume</p>
          </div>
          <div class="form-group">
            <label for="resume">Resume (PDF, DOC, DOCX)</label>
            <input type="file" name="resume" id="resume" accept=".pdf,.doc,.docx" required>
          </div>
        </div>

        <!-- Terms and Submit -->
        <div class="form-section">
          <div class="form-group form-checkbox">
            <input type="checkbox" id="terms" required>
            <label for="terms">I agree to the Terms & Conditions</label>
          </div>
          <button type="submit" class="submit-btn">Submit Application</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
