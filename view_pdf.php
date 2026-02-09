<?php
if (!isset($_GET['file'])) {
    die("No file specified.");
}

$file = $_GET['file'];

if (!file_exists($file)) {
    die("File not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Summons</title>
  <style>
    body {
      margin: 0;
      background: #f2f2f2;
      text-align: center;
    }
    img {
      max-width: 100%;
      height: auto;
      margin-top: 20px;
      border: 1px solid #ccc;
    }
  </style>
</head>
<body>
  <img src="<?php echo htmlspecialchars($file); ?>" alt="Summons">
</body>
</html>
