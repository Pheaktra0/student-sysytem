<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php'; // ត្រូវប្រាកដថា file នេះភ្ជាប់ជាមួយ Database របស់អ្នក

if (!isset($_SESSION['username'])) {
	header("Location:index.php");
	exit();
}
?>
<!DOCTYPE html>
<html>

<head>
	<title>Dashboard</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
	<style>
		* {
			padding: 0;
			margin: 0;
			box-sizing: border-box;
			font-family: arial, sans-serif;
		}

		.header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			padding: 15px 30px;
			background: #23242b;
			color: #fff;
		}

		.side-bar {
			width: 250px;
			background: #262931;
			min-height: 100vh;
			transition: 500ms width;
		}

		.body {
			display: flex;
		}

		.section-1 {
			width: 100%;
			background: #f4f7f6;
			padding: 40px;
			display: flex;
			flex-direction: column;
			align-items: center;
		}
        .section-1 h1 {
            color: #2d3f42;
        }
		.card-stats {
			border: none;
			border-radius: 15px;
			transition: transform 0.3s;
		}

		.card-stats:hover {
			transform: scale(1.05);
		}
	</style>
</head>

<body>

		<section class="section-1">
			<h1 class="mb-4">Dashboard Overview</h1>

			<div class="row w-100" style="max-width: 1000px;">
				<?php
				function getCount($table, $conn)
				{
					$res = $conn->query("SELECT COUNT(*) as total FROM $table");
					return $res->fetch_assoc()['total'];
				}
				?>
				<div class="col-md-4">
					<div class="card card-stats text-white bg-primary p-3 shadow">
						<h5>Students</h5>
						<h2><?php echo getCount('students', $conn); ?></h2>
					</div>
				</div>
				<div class="col-md-4">
					<div class="card card-stats text-white bg-success p-3 shadow">
						<h5>Faculties</h5>
						<h2><?php echo getCount('faculties', $conn); ?></h2>
					</div>
				</div>
				<div class="col-md-4">
					<div class="card card-stats text-white bg-info p-3 shadow">
						<h5>Enrollments</h5>
						<h2><?php echo getCount('enrollments', $conn); ?></h2>
					</div>
				</div>
			</div>

			<div class="row w-100 mt-5 shadow" style="max-width: 1000px; background: #fff; padding: 20px; border-radius: 15px;">
				<canvas id="myChart" style="max-height: 400px;"></canvas>
			</div>
		</section>

	<script>
		const ctx = document.getElementById('myChart').getContext('2d');
		new Chart(ctx, {
			type: 'bar',
			data: {
				labels: [<?php $res = $conn->query("SELECT faculty_name FROM faculties");
							while ($row = $res->fetch_assoc()) echo "'" . $row['faculty_name'] . "',"; ?>],
				datasets: [{
					label: 'ចំនួននិស្សិតតាមជំនាញ',
					data: [<?php $res = $conn->query("SELECT f.faculty_name, COUNT(s.id) as total FROM faculties f LEFT JOIN students s ON f.faculty_id = s.major_id GROUP BY f.faculty_id");
							while ($row = $res->fetch_assoc()) echo $row['total'] . ","; ?>],
					backgroundColor: '#127b8e'
				}]
			}
		});
	</script>
</body>

</html>