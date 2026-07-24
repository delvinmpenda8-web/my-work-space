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
			</tr>
		</thead>
		<tbody>
			<?php
				if(isset($_SESSION['students'])){
					foreach($_SESSION['students'] as $students){
						<tr>
						
							echo"<td>{$students['name']}</td>";
							echo"<td>{$students['email']}</td>";
							echo"<td>{$students['module']}</td>";
							echo"<td>{$students['result']}</td>";
							echo"<td>{$students['status']}</td>";
						<tr>
					}
				}
			?>

			
		</tbody>
		

	</table>
	<a href="index.html"><button>Register Another Student</button></a>

</div>	

</body>
</html>