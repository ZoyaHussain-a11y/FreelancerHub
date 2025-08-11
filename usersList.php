<?php
include("db.php");
session_start();
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'Admin') {
    header("Location: login.php");
    exit();
}
// INSERT
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $password = $_POST['password']; // Basic hash for demo (use bcrypt in production)

    $query = "INSERT INTO tbl_user (name, email, password, role) VALUES ('$name', '$email', '$password', '$role')";
    mysqli_query($conn, $query);
    header("Location: usersList.php");
    exit;
}

// UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    $query = "UPDATE tbl_user SET name='$name', email='$email', role='$role' WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: usersList.php");
    exit;
}

// DELETE
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $query = "DELETE FROM tbl_user WHERE id=$id";
    mysqli_query($conn, $query);
    header("Location: usersList.php");
    exit;
}

// GET users
$users = [];
$result = mysqli_query($conn, "SELECT * FROM tbl_user ORDER BY id DESC");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $users[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Management</title>

    <style>

/* Header */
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

/* Top Bar */
.top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 0;
    border-bottom: 1px solid rgba(6, 130, 165, 0.1);
}

/* Logo Styling */
.logo {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none !important;
    border: none !important;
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

/* User Info */
.user-info {
    font-weight: 600;
    font-size: 0.95rem;
    color: #223056;
}

/* Nav Links */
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
    text-decoration: none;
    border: none;
}

.nav-links a:hover {
    color: var(--primary-color);
}

.nav-links a.active {
    border-bottom: 2px solid var(--primary-color);
    padding-bottom: 4px;
}
        body { font-family: Arial; padding: 20px; background: #f5f5f5; }
        table { border-collapse: collapse; width: 100%; background: #fff; }
        th, td { padding: 10px; border: 1px solid #ccc; }
        h2 { margin-bottom: 10px; }
        .form-box { background: #fff; padding: 15px; margin-bottom: 20px; border: 1px solid #ddd; }
        input[type="text"], input[type="email"], input[type="password"], select {
            padding: 8px; width: 100%; margin-bottom: 10px; border: 1px solid #ccc;
        }
        button { padding: 8px 15px; cursor: pointer; border: none; }
        .add-btn { background: #2ecc71; color: white; }
        .edit-btn { background: #3498db; color: white; }
        .delete-btn { background: #e74c3c; color: white; }
        .form-inline { display: flex; gap: 10px; align-items: center; }
        
    </style>
</head>
<body>
<header>
  <div class="container">
    <div class="top-bar">
      <a href="admin.php" class="logo">
        <span><span class="logo-symbol">&lt;/&gt;</span>Freelancer<span class="hub">Hub</span></span>
      </a>
 <div class="nav-links">
        <a href="admin.php">Home</a>
      </div>
    </div>
  </div>
</header>
<h2 style="color:#0682a5; text-align:center;">User Management</h2>

<!-- Add User -->
<div class="form-box">
    <form method="POST">
        <h3>Add New User</h3>
        <input type="text" name="name" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="Admin">Admin</option>
            <option value="Employer">Employer</option>
            <option value="Freelancer">Freelancer</option>
        </select>
        <button type="submit" name="add" class="add-btn">Add User</button>
    </form>
</div>

<!-- Edit User (inline form) -->
<?php if (isset($_GET['edit'])): 
    $edit_id = $_GET['edit'];
    $edit_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM tbl_user WHERE id=$edit_id"));
?>
<div class="form-box">
    <form method="POST">
        <h3>Edit User</h3>
        <input type="hidden" name="id" value="<?= $edit_user['id'] ?>">
        <input type="text" name="name" value="<?= $edit_user['name'] ?>" required>
        <input type="email" name="email" value="<?= $edit_user['email'] ?>" required>
        <select name="role" required>
            <option value="Admin" <?= $edit_user['role'] == 'Admin' ? 'selected' : '' ?>>Admin</option>
            <option value="Employer" <?= $edit_user['role'] == 'Employer' ? 'selected' : '' ?>>Employer</option>
            <option value="Freelancer" <?= $edit_user['role'] == 'Freelancer' ? 'selected' : '' ?>>Freelancer</option>
        </select>
        <button type="submit" name="update" class="edit-btn">Update</button>
        <a href="usersList.php">Cancel</a>
    </form>
</div>
<?php endif; ?>

<!-- User Table -->
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['name']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><?= $user['role'] ?></td>
            <td>
                <a href="usersList.php?edit=<?= $user['id'] ?>" class="edit-btn">Edit</a>
                <a href="usersList.php?delete=<?= $user['id'] ?>" class="delete-btn" onclick="return confirm('Delete this user?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>
