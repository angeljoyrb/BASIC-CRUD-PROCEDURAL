<?php
session_start();
include 'db_connection.php';
include 'functions.php';

// Only proceed if a user is logged in
if (isset($_SESSION['user_id'])) {
    $conn = db_connect();
    $user_id = $_SESSION['user_id'];
    $sql = "DELETE FROM users WHERE id = '$user_id'";
    
    if (mysqli_query($conn, $sql)) {
        session_unset();
        session_destroy();

        echo "<script>
            alert('Your account has been successfully deleted.');
            window.location.replace('login.php');
        </script>";
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($conn);
    }
} else {
    header("Location: login.php");
    exit();
}
?>