<?php
include("db.php");
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}

$freelancerName = $_SESSION['name'] ?? 'Admin';
$role = $_SESSION['role'] ?? 'Admin';

// Handle Approve or Reject action
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $appId = intval($_POST['application_id']);

    if (isset($_POST['approve'])) {
        $updateQuery = "UPDATE tbl_job_applications SET status='Approved' WHERE id=$appId";
        mysqli_query($conn, $updateQuery);
    } elseif (isset($_POST['reject'])) {
        $updateQuery = "UPDATE tbl_job_applications SET status='Rejected' WHERE id=$appId";
        mysqli_query($conn, $updateQuery);
    }
}

// Fetch pending job applications
$applications = [];
$query = "SELECT tbl_job_applications.*, tbl_jobs.title AS job_title 
          FROM tbl_job_applications 
          INNER JOIN tbl_jobs ON tbl_job_applications.job_id = tbl_jobs.id 
          WHERE tbl_job_applications.status='ForApproval' 
          ORDER BY tbl_job_applications.applied_at DESC";

$result = mysqli_query($conn, $query);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $applications[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Approve Applications - Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #0682a5;
            --secondary-color: #223056;
            --accent-color: #0f172a;
            --light-color: #f7fafc;
            --dark-color: #1a202c;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: #f9f9f9;
            color: var(--dark-color);
        }

        a {
            text-decoration: none;
            color: var(--primary-color);
        }

        header {
            background: linear-gradient(135deg, white, var(--light-color));
            box-shadow: 0 2px 10px rgba(6, 130, 165, 0.1);
            position: sticky;
            top: 0;
            z-index: 100;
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
            padding: 15px 0;
            border-bottom: 1px solid rgba(6, 130, 165, 0.1);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            text-decoration: none;
        }

        .logo i {
            font-size: 1.5rem;
            color: #4596a4;
        }

        .logo span {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
        }

        .logo span span {
            color: #4596a4;
        }

        .user-info {
            font-weight: 600;
            font-size: 0.95rem;
            color: #223056;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            font-weight: 600;
            color: #2d3748;
            padding: 8px 0;
            position: relative;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: #0682a5;
        }

        .nav-links a:hover::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(135deg, #0682a5, #223056);
        }

        .hero-section {
            background: #333;
            color: #fff;
            padding: 40px;
            text-align: center;
        }

        .application-card {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin: 2rem auto;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            max-width: 1000px;
        }

        .application-card h3 {
            margin: 0 0 10px;
        }

        .meta {
            font-size: 14px;
            color: #555;
            margin-bottom: 10px;
        }

        .action-btns {
            margin-top: 15px;
        }

        .approve-btn, .reject-btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-right: 10px;
        }

        .approve-btn {
            background-color: #2ecc71;
            color: white;
        }

        .reject-btn {
            background-color: #e74c3c;
            color: white;
        }
    </style>
</head>
<body>

<!-- Styled Header -->
<header>
    <div class="container">
        <div class="top-bar">
            <a href="home.html" class="logo">
                <i class="fas fa-code"></i>
                <span>Freelancer<span>Hub</span></span>
            </a>
            <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($freelancerName) ?> (<?= htmlspecialchars($role) ?>)</span>
            </div>
            <div class="nav-links">
                <a href="admin.php">Home</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>

<!-- Centered Hero Section -->
<div class="hero-section">
    <h1>Pending Job Applications</h1>
    <p>Approve or reject applications submitted by freelancers</p>
</div>

<!-- Applications List -->
<div class="container">
    <?php if (empty($applications)): ?>
        <p>No pending job applications.</p>
    <?php else: ?>
        <?php foreach ($applications as $app): ?>
            <div class="application-card">
                <h3><?= htmlspecialchars($app['job_title']) ?></h3>
                <div class="meta">
                    <strong>Freelancer ID:</strong> <?= $app['freelancer_id'] ?> |
                    <strong>Applied on:</strong> <?= $app['applied_at'] ?>
                </div>
                <p><strong>Cover Letter:</strong><br><?= nl2br(htmlspecialchars($app['cover_letter'])) ?></p>
                <?php if (!empty($app['resume'])): ?>
                    <p><strong>Resume:</strong> <a href="<?= $app['resume'] ?>" target="_blank">View Resume</a></p>
                <?php endif; ?>

                <form method="post" class="action-btns">
                    <input type="hidden" name="application_id" value="<?= $app['id'] ?>">
                    <button type="submit" name="approve" class="approve-btn">Approve</button>
                    <button type="submit" name="reject" class="reject-btn" onclick="return confirm('Reject this application?');">Reject</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
