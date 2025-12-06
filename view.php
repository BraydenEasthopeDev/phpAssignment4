<?php
	require_once "functions.php";
	
	// Ensuring an id was provided
	if (!isset($_GET['id'])) {
		die("No file specified.");
	}
	
	// Making sure the id is an integer, and checking to see if it is valid
	$id = (int)$_GET['id'];
	
	if ($id <= 0) {
		die("invalid file ID.");
	}
	
	// Database Connection
	$dblink = connectDB();
	
	// Lookup the file based on the ID
	$sql = "SELECT fileName, fileType, fileSize, fileData FROM uploads WHERE id = $id LIMIT 1";
	$result = $dblink->query($sql);
	
	if (!$result || $result->num_rows === 0) {
		$dblink->close();
		die("File not found.");
	}
	
	$row = $result->fetch_assoc();
	$dblink->close();
	
	// Get file info from database
	$fileName = $row['fileName'];
	$fileType = $row['fileType'];
	$fileSize = (int)$row['fileSize'];
	$fileData = $row['fileData'];
	
	// If the file type is supported by the browser it will display the file.
	// If the file type is NOT supported it will instead download the file.
	header("Content-Type: " . $fileType);
	
	// Tells the brower the filename and then tries to display the file in the browser
	header('Content-Disposition: inline; filename="' . basename($fileName) . '"');
	
	// Tells the browser how big the file is
	header("Content-Length: " . $fileSize);
	
	// Output the file data
	echo $fileData;
	exit;
?>