<?php
include 'db_connection.php';
include 'functions.php';
session_start();

//checks if the user is an admin before allowing access to this page
if (!isset($_SESSION['role']) || strtolower($_SESSION['role']) !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $conn = db_connect();
    $user_id = $_GET['id'];
    
    //Calls the toggle function
    if (toggleUserStatus($conn, $user_id)) {
        // Redirect back to dashboard with success 
        header("Location: admin_dashboard.php?msg=status_updated");
    } else {
        // Handle error
        header("Location: admin_dashboard.php?error=update_failed");
    }
} else {
    header("Location: admin_dashboard.php");
}
exit();