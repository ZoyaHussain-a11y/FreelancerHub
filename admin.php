<?php
include("db.php");
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

// Count active jobs
$jobs_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_jobs WHERE status = 'Active'");
$activeJobs = mysqli_fetch_assoc($jobs_result)['total'];

// Count freelancers
$freelancers_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_user WHERE role = 'Freelancer'");
$freelancers = mysqli_fetch_assoc($freelancers_result)['total'];

// Count employers
$employers_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_user WHERE role = 'Employer'");
$employers = mysqli_fetch_assoc($employers_result)['total'];

$freelancerName = $_SESSION['name'] ?? 'Admin';
$role = $_SESSION['role'] ?? 'Admin';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>FreelancerHub Admin Panel</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
  <link rel="stylesheet" href="home.css">
  <link rel="stylesheet" href="admin.css">
</head>
<body>

<header>
  <div class="container">
    <div class="top-bar">
      <a href="admin.php" class="logo">
        <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
      </a>
      <div class="user-info">
        <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($freelancerName) ?> (<?= htmlspecialchars($role) ?>)</span>
      </div>
 <div class="nav-links">
        <a href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</header>

<aside class="sidebar">
  <div class="logo">
    <i class="fas fa-code"></i>
  </div>
  <nav class="nav-menu">
    <ul>
      <li class="active"><a href="admin.php"><i class="fas fa-tachometer-alt"></i><span>Dashboard</span></a></li>
      <li><a href="jobsPostApproval.php"><i class="fas fa-briefcase"></i><span>Jobs post Approval</span></a></li>
      <li><a href="applicationsApproval.php"><i class="fas fa-briefcase"></i><span>Applications Approval</span></a></li>
      <li><a href="usersList.php"><i class="fas fa-user-tie"></i><span>Users</span></a></li>
    </ul>
  </nav>
</aside>

<main class="main-content">
  <section class="dashboard">
    <div class="dashboard-hero">
      <div class="hero-content">
        <h1>Welcome Back, Admin</h1>
        <p>Manage your platform with ease and efficiency</p>
        <div class="quick-stats">
          <div class="stat-tile">
            <div class="stat-icon"><i class="fas fa-briefcase"></i></div>
            <div class="stat-info">
              <h3>Active Jobs</h3>
              <p class="activeJobs-stat"><?= $activeJobs ?></p>
            </div>
          </div>
          <div class="stat-tile">
            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            <div class="stat-info">
              <h3>Freelancers</h3>
              <p class="freelancers-stat"><?= $freelancers ?></p>
            </div>
          </div>
          <div class="stat-tile">
            <div class="stat-icon"><i class="fas fa-building"></i></div>
            <div class="stat-info">
              <h3>Employers</h3>
              <p class="employers-stat"><?= $employers ?></p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="featured-sections">
      <div class="featured-card">
        <img src="https://images.unsplash.com/photo-1511367461989-f85a21fda167?w=800" alt="Top Jobs" class="featured-image">
        <div class="card-content">
          <h3>Top Jobs</h3>
          <p>View the most popular job listings</p>
          <a href="job-listings.php" class="view-more">View Details</a>
        </div>
      </div>
      <div class="featured-card">
        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=800" alt="Top Freelancers" class="featured-image">
        <div class="card-content">
          <h3>Top Freelancers</h3>
          <p>View the highest rated freelancers</p>
          <a href="freelancerss.php" class="view-more">View Details</a>
        </div>
      </div>
    </div>
    
  </section>
</main>

</body>
</html>
