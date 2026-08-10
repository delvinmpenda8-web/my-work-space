<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Student Registration</title> 
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

<div class="container">	
	<h2>Student Registration Form</h2>
	<form action="process.php" method="POST">
	<label>NAME</label><br>
	<input type="text" name="name" required><br><br>

	<label>Email</label><br>
	<input type="email" name="email" required><br><br>

	<label>Module</label><br>
	<input type="text" name="module" required><br><br>

	<label>Results(%):</label><br>
	<input type="number" name="result" min="0" max="100" required><br><br>

	<input type="submit" value="Register"><br>
	<a href="students.php" type="button">View Students</a>
</form>

</div>

</body>
</html>