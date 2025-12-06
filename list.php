<?php
	require_once "functions.php";
	
	// Connect to the database
	$dblink = connectDB();
	
	// Get uploaded files
	$sql = "SELECT id, fileName, fileType, fileSize, uploadTime FROM uploads ORDER BY uploadTime DESC";
	$result = $dblink->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<title>Uploaded Files Assignment 4</title>
</head>
<body>
	<h1>Uploaded Files</h1>
	
	<?php if ($result && $result->num_rows > 0): ?>
		<table>
			<tr>
				<th>Filename</th>
				<th>File Type</th>
				<th>File Size</th>
				<th>Time Uploaded</th>
			</tr>
			
			<?php while ($row = $result->fetch_assoc()): ?>
				<tr>
					<td>
						<a href="view.php?id=<?php echo (int)$row['id']; ?>">
						<?php echo htmlspecialchars($row['fileName']); ?>
						</a>
					</td>
					<td><?php echo htmlspecialchars($row['fileType']); ?></td>
					<td><?php echo (int)$row['fileSize']; ?></td>
					<td><?php echo htmlspecialchars($row['uploadTime']); ?></td>
				</tr>
			<?php endwhile; ?>
		</table>
	<?php else: ?>
		<p>No files have been uploaded.</p>
	<?php endif; ?>
	
	<!-- Link to 1st page -->
	<p><a href="upload.php">Upload more files</a></p>
</body>
</html>

<?php
	// Closing the database link
	$dblink->close();
?>