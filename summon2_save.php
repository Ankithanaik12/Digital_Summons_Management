<?php 
include 'connects.php';
session_start();

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if (isset($_POST['btnsubmit'])) {
    $target_dir = "uploads/";
    $originalName = basename($_FILES["fileToUpload"]["name"]);
    $fileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // Allow only PDF
    if ($fileType !== "pdf") {
        echo "<script>alert('Only PDF files are allowed.'); window.history.back();</script>";
        exit();
    }

    // Limit file size (max 5MB)
    if ($_FILES["fileToUpload"]["size"] > 5000000) {
        echo "<script>alert('File too large (max 5MB).'); window.history.back();</script>";
        exit();
    }

    // Create unique file name
    $uniqueName = time() . '_' . uniqid() . '.pdf';
    $target_file = $target_dir . $uniqueName;

    // Move file
    if (!move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "<script>alert('Failed to upload PDF file.'); window.history.back();</script>";
        exit();
    }

    // Get form data
    $sid       = test_input($_POST['sid']);
    $hear_date = test_input($_POST['hear_date']);
    $cid    = test_input($_POST['cid']);
    $rnumber   = test_input($_POST['rnumber']);
    $filepath  = $target_file;

    $mysqli = connectdb();

    // Get CID from case name
    $caseQuery = $mysqli->prepare("SELECT cid FROM casedb WHERE cid= ?");
    $caseQuery->bind_param("s", $cid);
    $caseQuery->execute();
    $caseResult = $caseQuery->get_result();

    if ($caseRow = $caseResult->fetch_assoc()) {
        $cid = $caseRow['cid'];
    } else {
        echo "<script>alert('Invalid case name selected.'); window.history.back();</script>";
        exit();
    }
    $caseQuery->close();

    // Insert into summondb
    $query = "INSERT INTO summondb(sid, cid, rnumber, hear_date, filepath) VALUES (?, ?, ?, ?, ?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssss', $sid, $cid,  $rnumber, $hear_date, $filepath);

    if ($stmt->execute()) {
        echo "<script>alert('Summons uploaded successfully!'); window.location='officierdashboard.php';</script>";
    } else {
        echo "<script>alert('Error saving summons to database.'); window.history.back();</script>";
    }

    $stmt->close();
    $mysqli->close();
}
?>
