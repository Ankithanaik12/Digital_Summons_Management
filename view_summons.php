<?php
include 'connects.php';
session_start();

if (!isset($_SESSION['USERID'])) {
    header("Location: login.php"); // Redirect if not logged in
    exit();
}

$conn = connectdb();

// Fetch all summons for this recipient
$stmt = $conn->prepare("SELECT * FROM summondb WHERE rnumber = ?");
$stmt->bind_param("s", $_SESSION['USERID']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<div class="card mb-4 p-3 shadow-sm">';
        echo '<h5><strong>Summons ID:</strong> ' . $row["sid"] . '</h5>';
        echo '<p><strong>Hearing Date:</strong> ' . $row["hear_date"] . '</p>';
        echo '<embed src="' . $row["filepath"] . '" type="application/pdf" width="100%" height="500px" />';
        echo '</div>';
		echo '<div class="col-lg-12">';
              echo '<fieldset>';
              echo '<li><a href="recipientdashboard.php">Back</a></li>';
                echo '</fieldset>';
             echo '</div>';
    }
} else {
    echo "<p>No summons available for your account.</p>";
	echo '<div class="col-lg-12">';
              echo '<fieldset>';
              echo '<li><a href="recipientdashboard.php">Back</a></li>';
                echo '</fieldset>';
             echo '</div>';
}

$stmt->close();
$conn->close();
?>
