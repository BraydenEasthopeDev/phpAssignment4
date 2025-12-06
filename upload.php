<?php
	require_once "functions.php";
	
	$message = "";
	
	if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['uploadFile'])) {
		$message = saveFile($_FILES['uploadFile']);
		
		if ($message === "") {
			$message = "File was successfully uploaded.";
		}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>File Upload Assignment 4</title>
</head>
<body>
	<h1>File Upload</h1>
	
	<!-- Display message (error or success) -->
	<?php
		if ($message !== ""):
			echo htmlspecialchars($message);
		endif;
	?>
	
	<!-- Form for uploading the file -->
	<form method="post" enctype="multipart/form-data">
		<label>
			Select a file (Max 30MB):
			<input type="file" name="uploadFile" required>
		</label>
		<br>
		<button type="submit">Upload</button>
	</form>
	
	<!-- Link to 2nd page -->
	<p><a href="list.php">Uploaded Files</a></p>
</body>
</html>