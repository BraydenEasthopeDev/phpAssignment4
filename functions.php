<?php
	function connectDB() {
		$host ="localhost";
		$userName = "DBAdmin";
		$password = "CITSchool-23";
		$dbName = "assignment4";
		
		$dblink = new mysqli($host, $userName, $password, $dbName);
		
		if ($dblink->connect_error) {
			die("Connection Error: " . $dblink->connect_error);
		}
		
		return $dblink;
	}
	
	const MAX_FILE_SIZE = 30 * 1024 * 1024;
	
	function saveFile($file) {
		// Checking for errors
		if ($file['error'] !== UPLOAD_ERR_OK) {
			return "Upload error code: " . $file['error'];
		}
		
		// Enforcing 30MB file limit
		if ($file['size'] > MAX_FILE_SIZE) {
			return "File is too large. Maximum file size is 30MB.";
		}
		
		// Connecting to database
		$dblink = connectDB();
		
		// Gathering file information
		$fileName = basename($file['name']);
		$fileType = $file['type'];
		$fileSize = (int)$file['size'];
		$fileData = file_get_contents($file['tmp_name']);
		
		$escapedFileData = $dblink->real_escape_string($fileData);
		
		// Insert file into the database
		$sql = "
				INSERT INTO uploads (fileName, fileType, fileSize, fileData)
				VALUES ('$fileName', '$fileType', $fileSize, '$escapedFileData')
		";
		
		if ($dblink->query($sql)) {
			$dblink->close();
			return "";
		} else {
			$error = "Database error: " . $dblink->error;
			$dblink->close();
			return $error;
		}
	}

?>