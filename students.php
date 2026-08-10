<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register Student</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
<div class="box">	
	<h2>Registered Students</h2>
	<table border="1" cellpadding="8">
		<thead>
			<tr>
				<th>Name</th>
				<th>Email</th>
				<th>Module</th>
				<th>Result</th>
				<th>Status</th>
				<th>Action</th>
			</tr>
		</thead>
		<tbody>
			<?php
				if(isset($_SESSION['students'])){
					foreach($_SESSION['students'] as $index => $student){
						echo "<tr>";
							echo"<td>{$student['name']}</td>";
							echo"<td>{$student['email']}</td>";
							echo"<td>{$student['module']}</td>";
							echo"<td>{$student['result']}</td>";
							echo"<td>{$student['status']}</td>";
							echo"<td><a href='delete.php?index={$index}'>Delete</a></td>";
						echo "</tr>";

					}
				}
			?>
		</tbody>
	</table>
	<a href="index.php"><button>Register Another Student</button></a>
</div>	
</body>
</html>