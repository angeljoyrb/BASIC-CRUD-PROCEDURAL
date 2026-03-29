<?php
session_start();
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache");
header("Expires: 0"); 

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'db_connection.php';
include 'functions.php';


if (isset($_GET['id'])) {
    $conn = db_connect();
    $target_id = $_GET['id']; // We get the ID from the URL
    $current_user_id = $_SESSION['user_id'];
    $role = $_SESSION['role'];


        // FIX: Pass $target_id to the function
        if (deleteUser($conn, $target_id)) {
            echo "<script>
            window.location.replace('admin_dashboard.php?msg=deleted_successfully');
             </script>";
        } else {
            // If the database query fails
            header("Location: admin_dashboard.php?error=db_error");
        exit();
        }
    }

exit();