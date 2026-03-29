<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Proxies

if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';
include 'functions.php';


$conn = db_connect();
$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_user'])) {
    $id = $_POST['id'];
    $fname = $_POST['first_name'];
    $lname = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $address = $_POST['address'];   
    $role = $_POST['role'];

    // Part 9: Validate input 
    if (!empty($fname) && !empty($lname) && !empty($email)) {
        // Call function from functions.php 
        if (updateUserInfoad($conn, $id, $fname, $lname, $email,$gender,$role, $address)) {
            echo "<script>
                alert('User updated successfully!');
                window.location.replace('admin_dashboard.php');
            </script>";
            exit();
        } else {
            $message = "<div style='color: red; margin-bottom: 10px;'>Error updating user.</div>";
        }
    }
}

// Get the ID from the URL and fetch user data 
if (isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $user = getUserById($conn, $user_id);

    // If user doesn't exist, go back
    if (!$user) {
        header("Location: admin_dashboard.php");
        exit();
    }
} else {
    header("Location: admin_dashboard.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="header-container">
        <h2>Edit User Details</h2>
        <a href="admin_dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <div class="main-content">
        <div class="form-container">
            <form action="admin_edituser.php" method="POST">
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>"> 

                <div class="form-group">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" value="<?php echo htmlspecialchars($user['first_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="<?php echo htmlspecialchars($user['last_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="form-group">
                    <div style="flex: 1;">
                        <label>Gender</label>
                        <select name="gender" class="form-control" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
                            <option value="Male" <?php echo ($user['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($user['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($user['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="admin"<?php echo (strtolower($user['role']) === 'admin') ? 'selected' : ''; ?>>
            Admin</option>
                        <option value="user" <?php echo (strtolower($user['role']) === 'user') ? 'selected' : ''; ?>>User</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($user['address']); ?>" required>
                </div>

                <button type="submit" name="update_user" class="save-btn">Update User Info</button>
            </form>
        </div>
    </div>
</body>
</html>