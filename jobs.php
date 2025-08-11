<?php
session_start();
include("db.php");

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Employer') {
    header("Location: login.php");
    exit();
}

$employerId = $_SESSION['id'];
$employerName = $_SESSION['name'] ?? 'employer';
$role = $_SESSION['role'] ?? 'Employer';

// Delete job
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_job'])) {
    $jobId = intval($_POST['job_id']);
    $deleteQuery = "DELETE FROM tbl_jobs WHERE id = $jobId AND posted_by = $employerId";
    mysqli_query($conn, $deleteQuery);
    header("Location: jobs.php");
    exit();
}

// Toggle job status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['toggle_status'])) {
    $jobId = intval($_POST['job_id']);
    $currentStatus = $_POST['current_status'];
    $newStatus = $currentStatus === 'Active' ? 'Paused' : 'Active';
    $updateQuery = "UPDATE tbl_jobs SET status = '$newStatus' WHERE id = $jobId AND posted_by = $employerId";
    mysqli_query($conn, $updateQuery);
    header("Location: jobs.php");
    exit();
}

// Update job
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_job'])) {
    $jobId = intval($_POST['job_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $min_budget = floatval($_POST['min_budget']);
    $max_budget = floatval($_POST['max_budget']);
    $start_date = mysqli_real_escape_string($conn, $_POST['start_date']);
    $project_duration = mysqli_real_escape_string($conn, $_POST['project_duration']);

    $updateQuery = "UPDATE tbl_jobs SET 
        title = '$title',
        description = '$description',
        category = '$category',
        min_budget = $min_budget,
        max_budget = $max_budget,
        start_date = '$start_date',
        project_duration = '$project_duration'
        WHERE id = $jobId AND posted_by = $employerId";

    if (mysqli_query($conn, $updateQuery)) {
        header("Location: jobs.php?success=1");
        exit();
    } else {
        header("Location: jobs.php?error=1");
        exit();
    }
}

// Fetch employer's jobs
$query = "SELECT * FROM tbl_jobs WHERE posted_by = $employerId ORDER BY date_posted DESC";
$result = mysqli_query($conn, $query);
$jobs = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Jobs - Freelancer Hub</title>
    <link rel="stylesheet" href="jobs.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
<header>
    <div class="container">
        <div class="top-bar">
            <a href="home.php" class="logo">
                <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
            </a>
            <div class="user-info">
                <span><i class="fas fa-user-circle"></i> <?= htmlspecialchars($employerName) ?> (<?= htmlspecialchars($role) ?>)</span>
            </div>
            <div class="nav-links">
                <a href="employers.php">Home</a>
                <a href="post-job.php">Post Job</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>
<main class="container">
<h1 class="page-title">Manage Your Posted Jobs</h1>
<?php if (empty($jobs)): ?>
    <p>No jobs posted yet.</p>
<?php else: ?>
    <?php foreach ($jobs as $job): ?>
        <div class="job-card">
            <div class="job-header">
                <div class="job-title"><?= htmlspecialchars($job['title']) ?></div>
                <div>Status: <strong><?= $job['status'] ?></strong></div>
            </div>
            <div style="flex: 1;">
                <p><?= nl2br(htmlspecialchars($job['description'])) ?></p>
                <p><strong>Category:</strong> <?= $job['category'] ?> | <strong>Budget:</strong> $<?= $job['min_budget'] ?> - $<?= $job['max_budget'] ?></p>
                <p><strong>Start Date:</strong> <?= $job['start_date'] ?> | <strong>Duration:</strong> <?= $job['project_duration'] ?></p>
            </div>
            <div class="job-actions">
                <form method="POST">
                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                    <button type="button" class="btn-edit" onclick="toggleEditForm(<?= $job['id'] ?>)"><i class="fas fa-edit"></i> Edit</button>
                </form>
                <form method="POST" onsubmit="return confirm('Are you sure you want to delete this job?');">
                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                    <button class="btn-delete" name="delete_job">Delete</button>
                </form>
                <form method="POST">
                    <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                    <input type="hidden" name="current_status" value="<?= $job['status'] ?>">
                    <button class="btn-toggle" name="toggle_status">
                        <?= $job['status'] === 'Active' ? 'Pause' : 'Activate' ?>
                    </button>
                </form>
            </div>
            <form method="POST" class="edit-form" id="edit-form-<?= $job['id'] ?>" onsubmit="return confirm('Are you sure you want to save these changes?');">
                <input type="hidden" name="job_id" value="<?= $job['id'] ?>">
                <div class="form-group">
                    <label for="title-<?= $job['id'] ?>">Title:</label>
                    <input type="text" id="title-<?= $job['id'] ?>" name="title" value="<?= htmlspecialchars($job['title']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="description-<?= $job['id'] ?>">Description:</label>
                    <textarea id="description-<?= $job['id'] ?>" name="description" required><?= htmlspecialchars($job['description']) ?></textarea>
                </div>
                <div class="form-group">
                    <label for="category-<?= $job['id'] ?>">Category:</label>
                    <select id="category-<?= $job['id'] ?>" name="category" required>
                        <option value="" disabled>Choose category</option>
                        <option value="Web Development" <?= $job['category'] === 'Web Development' ? 'selected' : '' ?>>Web Development</option>
                        <option value="Design" <?= $job['category'] === 'Design' ? 'selected' : '' ?>>Design</option>
                        <option value="Writing" <?= $job['category'] === 'Writing' ? 'selected' : '' ?>>Writing</option>
                        <option value="Marketing" <?= $job['category'] === 'Marketing' ? 'selected' : '' ?>>Marketing</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Budget Range:</label>
                    <input type="number" name="min_budget" value="<?= $job['min_budget'] ?>" min="0" required placeholder="Min Budget">
                    <input type="number" name="max_budget" value="<?= $job['max_budget'] ?>" min="0" required placeholder="Max Budget">
                </div>
                <div class="form-group">
                    <label for="start_date-<?= $job['id'] ?>">Start Date:</label>
                    <input type="date" id="start_date-<?= $job['id'] ?>" name="start_date" value="<?= $job['start_date'] ?>" required>
                </div>
                <div class="form-group">
                    <label for="duration-<?= $job['id'] ?>">Duration:</label>
                    <input type="text" id="duration-<?= $job['id'] ?>" name="project_duration" value="<?= $job['project_duration'] ?>" required placeholder="Duration (e.g., 2 weeks)">
                </div>
                <div class="form-group">
                    <button class="btn-edit" name="update_job">Save Changes</button>
                </div>
            </form>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</main>
<script>
function toggleEditForm(id) {
    const form = document.getElementById(`edit-form-${id}`);
    form.style.display = (form.style.display === 'none' || form.style.display === '') ? 'block' : 'none';
}
</script>
</body>
</html>
