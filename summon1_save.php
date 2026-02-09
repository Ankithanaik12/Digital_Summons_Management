<?php 
include 'connects.php';
session_start();

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if(isset($_POST['btnsubmit'])) {
    $target_dir = "uploads/";
    $originalName = basename($_FILES["fileToUpload"]["name"]);
    $fileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    $uniqueName = time() . '_' . uniqid() . '.' . $fileType;
    $target_file = $target_dir . $uniqueName;
    $uploadOk = 1;

    if ($fileType != "pdf") {
        echo "<script>alert('Only PDF files are allowed.'); window.history.back();</script>";
        $uploadOk = 0;
    }

    if ($_FILES["fileToUpload"]["size"] > 5000000) {
        echo "<script>alert('File too large (max 5MB).'); window.history.back();</script>";
        $uploadOk = 0;
    }

    if ($uploadOk == 1 && move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        $sid       = test_input($_POST['sid']);
        $hear_date = test_input($_POST['hear_date']);
        $cname     = test_input($_POST['cname']);
        $rnumber   = test_input($_POST['rnumber']);
        $filepath  = $target_file;
        $cid = isset($_POST['cid']) ? test_input($_POST['cid']) : 'CID123';

        $mysqli = connectdb();

        $sql = "SELECT * FROM summondb WHERE sid = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $sid);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            echo '<script>alert("Summons ID already exists."); window.history.back();</script>';
        } else {
            $query = "INSERT INTO summondb(sid, cid, cname, rnumber, hear_date, filepath) VALUES (?, ?, ?, ?, ?, ?)";
            $statement = $mysqli->prepare($query);
            $statement->bind_param('ssssss', $sid, $cid, $cname, $rnumber, $hear_date, $filepath);

            if($statement->execute()) {
                echo '<script>alert("PDF uploaded and summons saved!"); window.location="officierdashboard.php";</script>';
            } else {
                echo '<script>alert("Error in saving summons. Try again."); window.history.back();</script>';
            }
            $statement->close();
        }
        $stmt->close();
    } else {
        echo '<script>alert("Error uploading PDF."); window.history.back();</script>';
    }
}
?>