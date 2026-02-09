<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'connects.php';
session_start();

if (isset($_POST['btnsubmit'])) {
    $rname = test_input($_POST['rname']);
    $rnumber = test_input($_POST['rnumber']);
    $upassword = test_input($_POST['upassword']); // Storing plain text password
    $email = test_input($_POST['email']);
    $address = test_input($_POST['address']);
    $city = test_input($_POST['city']);

    $mysqli = connectdb();

    // Check if the mobile number already exists
    $checkQuery = "SELECT * FROM recipient WHERE rnumber = ?";
    $stmt = $mysqli->prepare($checkQuery);
    $stmt->bind_param("s", $rnumber);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo '<script>alert("Mobile/ID already exists. Please choose another ID!"); window.history.back();</script>';
    } else {
        $insertQuery = "INSERT INTO recipient (rname, rnumber, upassword, email, address, city) VALUES (?, ?, ?, ?, ?, ?)";
        $insertStmt = $mysqli->prepare($insertQuery);
        $insertStmt->bind_param("ssssss", $rname, $rnumber, $upassword, $email, $address, $city);

        if ($insertStmt->execute()) {
            $_SESSION['USERID'] = $rnumber;
            echo '<script>alert("Registration successfully done!"); window.location.href="rec_login.html";</script>';
        } else {
            echo '<script>alert("Error during registration. Please try again."); window.history.back();</script>';
        }

        $insertStmt->close();
    }

    $stmt->close();
    $mysqli->close();
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}
?>
