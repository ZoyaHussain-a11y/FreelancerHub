<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Freelancer') {
    header("Location: login.php");
    exit();
}

$freelancerId = $_SESSION['id'];
$freelancerName = $_SESSION['name'] ?? 'Freelancer';
$role = $_SESSION['role'] ?? 'Freelancer';

$applicationsQuery = mysqli_query($conn, "
    SELECT a.id, a.status, j.title AS job_title, j.job_type
    FROM tbl_job_applications a
    JOIN tbl_jobs j ON a.job_id = j.id
    WHERE a.freelancer_id = $freelancerId
    ORDER BY a.id DESC
");

if (!$applicationsQuery) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="en">    
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>My Applications - FreelancerHub</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="home.css">
    <style>
        main {
            padding: 2rem 0;
        }
        .page-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 2rem;
        }
        .freelancers-list {
            display: grid;
            gap: 1.5rem;
            max-width: 800px;
            margin: 0 auto;
        }
        .application-card {
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 1.5rem;
            background-color: #fff;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .application-info {
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }
        .job-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #223056;
        }
        .job_type {
            font-size: 0.95rem;
            color: #555;
        }
        .application-status {
            font-weight: 600;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            text-transform: capitalize;
        }
       .status-forapproval {
    background-color: #e7f1ff;
    color: #0d6efd; /* Bootstrap primary blue */
}

        .status-approved {
            background-color: #d4edda;
            color: #155724;
        }
        .status-rejected {
            background-color: #f8d7da;
            color: #721c24;
        }
        .no-apps {
            text-align: center;
            font-size: 1.1rem;
            color: #777;
        }
    </style>
</head>
<body>

<!-- Header -->
<header>
    <div class="container">
        <div class="top-bar">
            <a href="freelancerss.php" class="logo">
                <i class="fas fa-code"></i>
                <span>Freelancer<span>Hub</span></span>
            </a>
            <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($freelancerName) ?> (<?= htmlspecialchars($role) ?>)</span>
            </div>
            <div class="nav-links">
                <a href="job-listings.php">Job Listings</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>

<!-- Main Section -->
<main>
    <div class="container">
        <h1 class="page-title" style="text-align: center; color:#0682a5;">My Job Applications</h1>

        <div class="freelancers-list">
            <?php if (mysqli_num_rows($applicationsQuery) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($applicationsQuery)): ?>
                    <div class="application-card">
                        <div class="application-info">
                            <div class="job-title"><?= htmlspecialchars($row['job_title']) ?></div>
                            <div class="job_type"><?= htmlspecialchars($row['job_type']) ?></div>
                        </div>
                        <div class="application-status status-<?= strtolower($row['status']) ?>">
                            <?= htmlspecialchars($row['status']) ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="no-apps">No applications submitted yet.</p>
            <?php endif; ?>
        </div>
    </div>
</main>

</body>
</html>
