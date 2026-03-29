<?php
// Database Connection
function db_connect() {
    $servername = "localhost";
    $username = "root";
    $password = "AJRB128@ajrb";
    $dbname = "user_db";
   
    $conn = mysqli_connect($servername, $username, $password, $dbname);
    
    if (!$conn) 
        { die("Connection failed: " . mysqli_connect_error()); 
    }
    return $conn;
}


// Redirect based on role
function redirect_by_role($role) {
    //To prevent any issues with case sensitivity or extra spaces
    $clean_role = strtolower(trim($role));
    if ($clean_role === 'admin') {
        header("Location: admin_dashboard.php");
    } else {
        header("Location: user_dashboard.php");
    }
    exit();
}

// Function to get user by ID
function getUserById($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $sql = "SELECT * FROM users WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);
    
    // Return the user as an associative array 
    return mysqli_fetch_assoc($result);
}

//Update user information in the database
function updateUserInfoad($conn, $id, $fname, $lname, $email, $gender, $role, $address) {
 
    $id = mysqli_real_escape_string($conn, $id);
    $fname = mysqli_real_escape_string($conn, $fname);
    $lname = mysqli_real_escape_string($conn, $lname);
    $email = mysqli_real_escape_string($conn, $email);
    $gender = mysqli_real_escape_string($conn, $gender);
    $role = mysqli_real_escape_string($conn, $role);
    $address = mysqli_real_escape_string($conn, $address);

    $sql = "UPDATE users SET 
            first_name = '$fname', 
            last_name = '$lname', 
            email = '$email', 
            gender = '$gender',
            role = '$role', 
            address = '$address'
            WHERE id = '$id'";

    return mysqli_query($conn, $sql);
}
//To update user information in the database 
function updateUserInfous($conn, $id, $fname, $lname, $email, $gender, $address) {
 
    $id = mysqli_real_escape_string($conn, $id);
    $fname = mysqli_real_escape_string($conn, $fname);
    $lname = mysqli_real_escape_string($conn, $lname);
    $email = mysqli_real_escape_string($conn, $email);
    $gender = mysqli_real_escape_string($conn, $gender);
    $address = mysqli_real_escape_string($conn, $address);

    $sql = "UPDATE users SET 
            first_name = '$fname', 
            last_name = '$lname', 
            email = '$email', 
            gender = '$gender',
            address = '$address'
            WHERE id = '$id'";

    return mysqli_query($conn, $sql);
}


function updatePassword($conn, $id, $new_password) {
    $id = mysqli_real_escape_string($conn, $id);
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password = '$hashed_password' WHERE id = '$id'";
    
    return mysqli_query($conn, $sql);
}

// Function to handle status toggling 
function toggleUserStatus($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    //Change status to active if inactive and vice versa
    $query = "UPDATE users SET status = IF(status='active', 'inactive', 'active') WHERE id = '$id'";
    return mysqli_query($conn, $query);
}

// Function to delete user account
function deleteUser($conn, $id) {
    $id = mysqli_real_escape_string($conn, $id);
    $query = "DELETE FROM users WHERE id = '$id'";
    return mysqli_query($conn, $query);
}
?>