<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Employer') {
    header("Location: login.php");
    exit();
}

include("db.php");

$employer_id = $_SESSION['id'];
$employerName = $_SESSION['name'] ?? 'Employer';
$role = $_SESSION['role'] ?? 'Employer';

$total_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_jobs WHERE posted_by = $employer_id");
$total_jobs = mysqli_fetch_assoc($total_result)['total'];

$pending_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_jobs WHERE posted_by = $employer_id AND status = 'ForApproval'");
$pending_jobs = mysqli_fetch_assoc($pending_result)['total'];

$approved_result = mysqli_query($conn, "SELECT COUNT(*) as total FROM tbl_jobs WHERE posted_by = $employer_id AND status = 'Approved'");
$approved_jobs = mysqli_fetch_assoc($approved_result)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Employer Dashboard - FreelancerHub</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <style>
    :root {
      --primary: #0682a5;
      --secondary: #223056;
      --light: #f4f6f8;
      --white: #ffffff;
      --shadow: rgba(0, 0, 0, 0.08);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Inter', sans-serif;
    }

    body {
      background-color: var(--light);
      color: var(--secondary);
    }

    header {
      background-color: #fff;
      box-shadow: 0 2px 6px rgba(0,0,0,0.05);
      padding: 1rem 0;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logo {
      display: flex;
      align-items: center;
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--primary);
    }

    .logo i {
      margin-right: 10px;
    }

    .nav-links {
      display: flex;
      gap: 1.5rem;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--secondary);
      font-weight: 600;
    }

    .nav-links a.active {
      border-bottom: 2px solid var(--primary);
    }

    .page-title {
      font-size: 2rem;
      text-align: center;
      margin: 2rem 0 1.5rem;
      color: var(--primary);
    }

    .quick-stats {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2rem;
      margin-bottom: 3rem;
      padding: 0 1rem;
    }

    .stat-tile {
      background-color: var(--white);
      border-radius: 12px;
      padding: 2rem;
      box-shadow: 0 4px 15px var(--shadow);
      display: flex;
      align-items: center;
      gap: 1.2rem;
      transition: transform 0.2s ease;
    }

    .stat-tile:hover {
      transform: translateY(-4px);
    }

    .stat-icon {
      width: 60px;
      height: 60px;
      background-color: #e8f8fc;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 50%;
    }

    .stat-icon i {
      font-size: 1.8rem;
      color: var(--primary);
    }

    .stat-info h3 {
      font-size: 1rem;
      font-weight: 600;
      margin-bottom: 0.5rem;
      color: var(--secondary);
    }

    .stat-info p {
      font-size: 1.8rem;
      font-weight: bold;
      color: #333;
      margin: 0;
    }

    @media screen and (max-width: 500px) {
      .top-bar {
        flex-direction: column;
        gap: 1rem;
      }
      .nav-links {
        justify-content: center;
        flex-wrap: wrap;
      }
    }
  </style>
</head>
<body>

<header>
  <div class="container">
    <div class="top-bar">
      <a href="employers.php" class="logo">
        <i class="fas fa-code"></i> Freelancer<span style="color:#223056;">Hub</span>
      </a>
           <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($employerName) ?> (<?= htmlspecialchars($role) ?>)</span>
            </div>
      <div class="nav-links">
        <a href="post-job.php">Post Job</a>
        <a href="jobs.php" class="active">My Jobs</a>
        <a href="logout.php">Logout</a>
      </div>
    </div>
  </div>
</header>

<main>
  <div class="container">
    <h1 class="page-title">Employer Dashboard</h1>

    <div class="quick-stats">
      <div class="stat-tile">
        <div class="stat-icon"><i class="fas fa-layer-group"></i></div>
        <div class="stat-info">
          <h3>Total Jobs Posted</h3>
          <p><?= $total_jobs ?></p>
        </div>
      </div>

      <div class="stat-tile">
        <div class="stat-icon"><i class="fas fa-clock"></i></div>
        <div class="stat-info">
          <h3>Jobs Pending Approval</h3>
          <p><?= $pending_jobs ?></p>
        </div>
      </div>

      <div class="stat-tile">
        <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
        <div class="stat-info">
          <h3>Approved Jobs</h3>
          <p><?= $approved_jobs ?></p>
        </div>
      </div>
    </div>
  </div>
</main>

</body>
</html>
