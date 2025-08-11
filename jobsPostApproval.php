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
    $jobId = intval($_POST['job_id']);

    if (isset($_POST['approve'])) {
        $updateQuery = "UPDATE tbl_jobs SET status='Approved' WHERE id=$jobId";
        mysqli_query($conn, $updateQuery);
    } elseif (isset($_POST['reject'])) {
        $deleteQuery = "DELETE FROM tbl_jobs WHERE id=$jobId";
        mysqli_query($conn, $deleteQuery);
    }
}

// Fetch jobs with status = 'ForApproval'
$jobs = [];
$query = "SELECT * FROM tbl_jobs WHERE status='ForApproval' ORDER BY date_posted DESC";
$result = mysqli_query($conn, $query);

if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $jobs[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Approve Job Posts - Admin</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap">
    <link rel="stylesheet" href="home.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .job-card { background: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .job-header h3 { margin: 0; font-size: 20px; }
        .job-type { background: #3498db; color: white; padding: 2px 10px; border-radius: 4px; font-size: 12px; margin-left: 10px; }
        .job-meta, .skills, .job-footer { margin-top: 10px; }
        .skill-tag { background: #eee; padding: 5px 8px; border-radius: 4px; margin-right: 5px; font-size: 12px; display: inline-block; }
        .container { max-width: 1100px; margin: auto; padding: 20px; }
        .action-btns { margin-top: 15px; }
        .approve-btn, .reject-btn {
            padding: 8px 15px; border: none; border-radius: 4px;
            cursor: pointer; font-weight: bold; margin-right: 10px;
        }
        .approve-btn { background-color: #2ecc71; color: white; }
        .reject-btn { background-color: #e74c3c; color: white; }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="top-bar">
            <a href="home.html" class="logo">
                <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
            </a>
 <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($freelancerName) ?> (<?= htmlspecialchars($role) ?>)</span>
            </div>
            <div class="nav-links">
                <a href="admin.php" class="active">Home</a>
                
            </div>
        </div>
    </div>
</header>

<div class="hero-section" style="background:#333;color:#fff;padding:40px;text-align:center;">
    <h1>Pending Job Approvals</h1>
    <p>Approve or reject job posts submitted by employers</p>
</div>

<div class="container">
    <?php if (empty($jobs)): ?>
        <p>No job posts are awaiting approval.</p>
    <?php else: ?>
        <?php foreach ($jobs as $job): ?>
            <div class="job-card">
                <div class="job-header">
                    <h3><?= htmlspecialchars($job['title']) ?></h3>
                    <span class="job-type"><?= htmlspecialchars($job['job_type']) ?></span>
                </div>
                <div class="job-details">
                    <p><strong>Description:</strong> <?= nl2br(htmlspecialchars($job['description'])) ?></p>
                    <p><strong>Location:</strong> <?= htmlspecialchars($job['location_type']) ?> | <?= htmlspecialchars($job['preferred_location']) ?></p>
                    <p><strong>Experience:</strong> <?= htmlspecialchars($job['experience_level']) ?></p>
                    <p><strong>Category:</strong> <?= htmlspecialchars($job['category']) ?></p>
                    <p><strong>Budget:</strong> $<?= $job['min_budget'] ?> - $<?= $job['max_budget'] ?></p>
                    <p><strong>Start:</strong> <?= $job['start_date'] ?> | <strong>Duration:</strong> <?= $job['project_duration'] ?></p>
                </div>

                <form method="post" class="action-btns">
                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                    <button type="submit" name="approve" class="approve-btn">Approve Job Post</button>
                    <button type="submit" name="reject" class="reject-btn" onclick="return confirm('Are you sure you want to reject this job?');">Reject</button>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

</body>
</html>
