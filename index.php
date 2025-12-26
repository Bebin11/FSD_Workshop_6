<?php include 'crudOperation.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Registration</title>
<link rel="stylesheet" type="text/css" href="./style.css">
</head>

<body>
<div class="wrapper">

	<!-- FORM CARD -->
	<div class="card">
		<h1>Student Registration</h1>

		<form method="POST" action="crudOperation.php">
			<div class="form-group">
				<label>Name</label>
				<input type="text" name="name" placeholder="Bebin" required>
			</div>

			<div class="form-group">
				<label>Email</label>
				<input type="email" name="email" placeholder="bebin@gmail.com" required>
			</div>

			<div class="form-group">
				<label>Course</label>
				<input type="text" name="course" placeholder="BCS" required>
			</div>

			<button type="submit">Register Student</button>
		</form>
	</div>

	<!-- TABLE CARD -->
	<div class="card">
		<h2>Registered Students</h2>

		<div class="table-container">
			<table>
				<thead>
					<tr>
						<th>ID</th>
						<th>Name</th>
						<th>Email</th>
						<th>Course</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
				<?php
				$res = mysqli_query($conn, "SELECT * FROM students");
				while($row = mysqli_fetch_assoc($res)){
					echo "
					<tr>
						<td>{$row['id']}</td>
						<td>{$row['name']}</td>
						<td>{$row['email']}</td>
						<td>{$row['course']}</td>
						<td class='actions'>
							<a href='edit.php?id={$row['id']}'>Edit</a>
							<a href='delete.php?id={$row['id']}' class='delete'
							   onclick=\"return confirm('Delete this record?');\">
							   Delete
							</a>
						</td>
					</tr>";
				}
				?>
				</tbody>
			</table>
		</div>
	</div>

</div>

</body>
</html>
