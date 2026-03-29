<?php
session_start();
//To prevent the browser from caching this page
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// If the user is already logged in, they have no business being on the registration page
if (isset($_SESSION['role'])) {
    $dashboard = (strtolower($_SESSION['role']) === 'admin') ? 'admin_dashboard.php' : 'user_dashboard.php';
    header("Location: $dashboard");
    exit();
}

include 'db_connection.php';
include 'functions.php';

$errors =[];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conn = db_connect();
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = "All fields are required.";
    } else {
        $sql = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $sql);
        $user = mysqli_fetch_assoc($result);

        if ($user) {
            //checks if the account is inactive
            if ($user['status'] === 'inactive' || $user['status'] === 'Inactive') {
                $errors[] = "Access denied. Account is inactive.";
            }
            else if (password_verify($password, $user['password'])) {
                mysqli_query($conn, "UPDATE users SET login_attempts = 0 WHERE id = " . $user['id']);
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'];
                $_SESSION['role'] = $user['role'];
                
                redirect_by_role($user['role']);
            } else {
                //Handle failed login attempt
                $max_limit = 3;
                $attempts = $user['login_attempts'] + 1;
                
                for ($i = 1; $i <= $max_limit; $i++) {
                    if ($attempts >= $max_limit) {
                        mysqli_query($conn, "UPDATE users SET login_attempts = $attempts, status = 'inactive' WHERE id = " . $user['id']);
                        $errors[] = "Account deactivated";
                        break;
                } else {
                    mysqli_query($conn, "UPDATE users SET login_attempts = $attempts WHERE id = " . $user['id']);
                    $remaining = $max_limit - $attempts;
                    $errors[] = "Invalid password";
                    break;
                }
            }
         }
        } else {
            $errors[] = "No account found with that email.";
        }
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</script>
</head>
<body style  = "background-color:#f0f2f5; margin:0">
    <div class =  "login-container" style = "display: flex; justify-content: center;align-items: center; min-height: 90vh; width: 100%; font-family: Arial, sans-serif">
        <div class = "login-box" style = "display: flex; flex-direction: column; background-color: #ffffff; padding: 20px; border-radius: 20px; box-shadow: 0 4px 8px rgba(0, 0, 0, .1), 0 8px 16px rgba(0, 0, 0, .1); width: 400px; border: 1px solid #dddfe2;">
            <h2 class = "login-title" style = "text-align: center; margin-bottom: 20px;">Login to Your Account</h2>

    <?php foreach ($errors as $error) 
        echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        <div style = "margin-bottom: 15px;">
            <input type="email" id="email" name="email" placeholder="Email Address" style = "width: 95%; padding: 8px; margin-top: 10px; border-radius: 20px;border: 1px solid #ccc; border-radius: 4px;">
             <input type="password" id="password" name="password" placeholder="Password" style = "width: 95%; padding: 8px; margin-top: 10px; border-radius: 20px;border: 1px solid #ccc; border-radius: 4px;">
             <button type="submit" style = "margin-top: 10px; width: 100%; padding: 10px; background-color: #0088ff; color: white; border: none; border-radius: 20px; cursor: pointer;">Login</button>
        
    </div> 

    </form>

</div>
</body>
</html>