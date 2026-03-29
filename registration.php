<?php
session_start();

header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

if (isset($_SESSION['role'])) {
    $dashboard = (strtolower($_SESSION['role']) === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php';
    header("Location: $dashboard");
    exit();
}

include 'db_connection.php';
// include 'functions.php'; // Ensure this doesn't conflict with local logic

$errors = []; 
$first_name = $last_name = $email = $gender = $role = $address = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST'){

    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $role = $_POST['role'] ?? 'user';
    $address = $_POST['address'] ?? '';

    // Validation
    if (empty($first_name) || empty($last_name) || empty($gender) || empty($role) || 
        empty($email) || empty($address) || empty($password) || empty($confirm_password)) {
        $errors[] = "All fields are required.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email format is invalid.";
    }
    if (!empty($password) && strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters.";
    }
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match."; 
    }

    // Check if email exists
    if (empty($errors)){
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $check_sql);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) > 0) {
            $errors[] = "Email is already registered.";
        }
        mysqli_stmt_close($stmt);
    }

    // Insert User
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $status = 'active'; // This is the 8th variable

        $sql = "INSERT INTO users (first_name, last_name, email, password, gender, role, address, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = mysqli_prepare($conn, $sql);
        
        // FIXED: Added $stmt, 'ssssssss', and the $status variable
        mysqli_stmt_bind_param($stmt, 'ssssssss', 
            $first_name, 
            $last_name, 
            $email, 
            $hashed_password, 
            $gender, 
            $role, 
            $address, 
            $status
        );
        
        if (mysqli_stmt_execute($stmt)) {
            echo "<script>window.location.replace('login.php');</script>";
            exit();
        } else {
            $errors[] = "Database Error: " . mysqli_error($conn);
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management System </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</script>
</head>
<body>
        <div class="container-fluid p-0">
            <div class="row w-100 shadow-lg rounded overflow-hidden bg-white">
            <div class="col-md-5 bg-primary text-white d-flex flex-column justify-content-center align-items-center p-5 text-center">
            <h1 class="fw-bold">Already have an account?</h1>
            <a href="login.php" class="btn btn-outline-light rounded-pill px-5 py-2 fw-bold fs-5 "style = "background-color: white; color: black">Login</a>
        </div>
        <div class="col-md-7 p-5">
            <h2>Register Your Account</h2>
            <?php if (!empty($errors)): ?>
                <div style="color: red; margin-bottom: 15px;">
                <?php foreach ($errors as $error): ?>
                <p style="margin: 0;">• <?php echo $error; ?></p>
            <?php endforeach; ?>
        </div>

            <?php endif; ?>
            <form method = "post">
                <div style ="display:flex;gap:10px; margin-bottom: 10px">
                <div style = "flex:1">
                <label>First Name </label>
                <input type="text" name="first_name" value="<?php echo htmlspecialchars($first_name ?? ''); ?>" style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
            </div>
        <div style = "flex:1">
            <label>Gender</label>
            <select name="gender" style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
            <option value="" disabled <?php echo empty($gender) ? 'selected' : ''; ?>></option>
            <option value="Male" <?php echo ($gender ?? '') === 'Male' ? 'selected' : ''; ?>>Male</option>
            <option value="Female" <?php echo ($gender ?? '') === 'Female' ? 'selected' : ''; ?>>Female</option>
            <option value="Other" <?php echo ($gender ?? '') === 'Other' ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>
</div>
        <div style ="display:flex;gap:10px; margin-bottom: 10px">
            <div style = "flex:1">
            <label>Last Name </label>
            <input type="text" name="last_name" value="<?php echo htmlspecialchars($last_name ?? ''); ?>" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
        </div>

         <div style = "flex:1">
            <label>Role</label>
            <select name="role" style="width: 100%; padding: 12px; margin-bottom: 10px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
            <option value="" disabled <?php echo empty($role) ? 'selected' : ''; ?>></option>
            <option value="user" <?php echo ($role ?? '') === 'user' ? 'selected' : ''; ?>>User</option>
            <option value="admin">Admin</option>
            </select>
        </div>

</div>  

        <div style ="display:flex;gap:10px; margin-bottom: 10px">
            <div style = "flex:1">      
            <label>Email </label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
            <div style = "flex:1">
            <label>Address </label>
            <input type="text" name="address" value="<?php echo htmlspecialchars($address ?? ''); ?>" style="width: 100%; padding : 12px; margin-bottom: 15px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
        </div>
</div>            
     </div>      
            <label>Password </label>
            <input type="password" name="password" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
            <label>Confirm Password</label>  
            <input type="password" name="confirm_password" style="width: 100%; padding: 12px; margin-bottom: 15px; border: 1px solid #dddfe2; border-radius: 6px; box-sizing: border-box;">
            <button type="submit" style="width: 100%; background-color: #0088ff; color: white; border: none; padding: 12px; border-radius: 6px; font-weight: bold; font-size: 20px; cursor: pointer;">Register
            </button>
    </form>

        </div>
</div>
</body>
</html>