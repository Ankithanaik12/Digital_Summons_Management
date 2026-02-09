<?php 
include 'connects.php';
session_start();

if(isset($_POST['btnsubmit'])) {

    // IMAGE UPLOAD SECTION
    $target_dir = "uploads/";
    $originalName = basename($_FILES["fileToUpload"]["name"]);
    $imageFileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

    // Generate unique image name using timestamp and uniqid
    $uniqueName = time() . '_' . uniqid() . '.' . $imageFileType;
    $target_file = $target_dir . $uniqueName;
    $uploadOk = 1;

    // Validate image
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check === false){
        echo "<script>alert('File is not an image.'); window.history.back();</script>";
        $uploadOk = 0;
    }

    // Check file size (5MB limit)
    if ($_FILES["fileToUpload"]["size"] > 5000000) {
        echo "<script>alert('File too large (max 5MB).'); window.history.back();</script>";
        $uploadOk = 0;
    }

    // Allow only specific formats
    if(!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
        echo "<script>alert('Only JPG, JPEG, PNG & GIF allowed.'); window.history.back();</script>";
        $uploadOk = 0;
    }

    // Upload image if everything is fine
    if ($uploadOk == 1 && move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {

        // PROCESS FORM DATA
        function test_input($data) {
            return htmlspecialchars(stripslashes(trim($data)));
        }

        $aid= test_input($_POST['aid']);
       $adate= test_input($_POST['adate']);
	    $message= test_input($_POST['message']);
      $imagepath = $target_file; // store image path in DB

        // DB connection
        $mysqli = connectdb();

        // Check if phone number already exists
        $sql = "SELECT * FROM ackn WHERE aid = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $aid);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows > 0) {
            echo '<script>alert("Mobile/ID already exists."); window.history.back();</script>';
        } else {
            // Insert data into DB
            $query = "INSERT INTO ackn(aid,adate,message,imagepath) VALUES (?, ?, ?,?)";
            $statement = $mysqli->prepare($query);
            $statement->bind_param('ssss',$aid,$adate,$message,$imagepath);

            if($statement->execute()) {
                $_SESSION['USERID'] = $id;
                echo '<script>alert("Registration successfully done!"); window.location="userregistration.html";</script>';
            } else {
                echo '<script>alert("Error in registration. Try again."); window.history.back();</script>';
            }

            $statement->close();
        }

        $stmt->close();
    } else {
        echo '<script>alert("Error uploading image."); window.history.back();</script>';
    }
}
?>
