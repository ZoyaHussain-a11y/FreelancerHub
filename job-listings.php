
<?php
include("db.php");
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Freelancer') {
    header("Location: login.php");
    exit();
}
$freelancerId = $_SESSION['id'] ?? 0;

// Fetch only Active jobs
$jobs = [];
$query = "SELECT * FROM tbl_jobs WHERE status='Active' ORDER BY date_posted DESC";
$result = mysqli_query($conn, $query);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $jobs[] = $row;
    }
}

$appliedJobs = [];
$appQuery = "SELECT job_id FROM tbl_job_applications WHERE freelancer_id = $freelancerId";
$appResult = mysqli_query($conn, $appQuery);
if ($appResult) {
    while ($row = mysqli_fetch_assoc($appResult)) {
        $appliedJobs[] = $row['job_id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Job Listings - Freelancer Hub</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="job-listings.css">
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

<div class="hero-section">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1 class="hero-title">Find Your Perfect Freelance Job</h1>
    <p class="hero-subtitle">Browse through our curated list of freelance opportunities and find the perfect job for your skills</p>
  </div>
</div>

<div class="browse-container">
  <div class="search-bar">
    <input type="text" placeholder="Search jobs by title or skills..." id="job-search">
    <button class="search-btn">
      <i class="fas fa-search"></i>
    </button>
  </div>

  <div class="jobs-grid">
    <?php if (empty($jobs)): ?>
      <p>No job listings found.</p>
    <?php else: ?>
      <?php foreach ($jobs as $job): ?>
        <div class="job-card">
          <div class="job-header">
            <h3><?= htmlspecialchars($job['title']) ?></h3>
            <span class="job-type"><?= htmlspecialchars($job['job_type']) ?></span>
          </div>
          <div class="job-details">
            <p class="company-name">Category: <?= htmlspecialchars($job['category']) ?></p>
            <p class="job-description"><?= htmlspecialchars($job['description']) ?></p>
            <div class="job-meta">
              <span class="location"><?= htmlspecialchars($job['location_type']) ?> (<?= htmlspecialchars($job['preferred_location']) ?>)</span>
              <span class="experience"><?= htmlspecialchars($job['experience_level']) ?></span>
            </div>
            <div class="skills">
              <?php foreach (explode(',', $job['required_skills']) as $skill): ?>
                <span class="skill-tag"><?= htmlspecialchars(trim($skill)) ?></span>
              <?php endforeach; ?>
            </div>
            <div class="job-footer">
              <span class="budget">$<?= $job['min_budget'] ?> - $<?= $job['max_budget'] ?></span>
              <span class="deadline">Deadline: <?= $job['project_duration'] ?></span>
            </div>
          </div>
          <?php if (in_array($job['id'], $appliedJobs)): ?>
            <button class="apply-btn applied" disabled>Applied</button>
          <?php else: ?>
            <a href="apply.php?job_id=<?= $job['id'] ?>" class="apply-btn">Apply Now</a>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script>
  const searchInput = document.getElementById('job-search');
  const jobCards = document.querySelectorAll('.job-card');

  searchInput.addEventListener('input', function() {
    const searchTerm = this.value.toLowerCase();
    jobCards.forEach(card => {
      const title = card.querySelector('h3').textContent.toLowerCase();
      const description = card.querySelector('.job-description').textContent.toLowerCase();
      const skills = Array.from(card.querySelectorAll('.skill-tag')).map(tag => tag.textContent.toLowerCase());
      const matches = title.includes(searchTerm) || description.includes(searchTerm) || skills.some(skill => skill.includes(searchTerm));
      card.style.display = matches ? 'block' : 'none';
    });
  });
</script>

</body>
</html>
