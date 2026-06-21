<?php
// បិទការបង្ហាញសារជូនដំណឹង (Notice)
error_reporting(E_ALL & ~E_NOTICE);

// កូដ session របស់អ្នក
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['username'])){
    header("Location:index.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Students pages</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
	<link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&display=swap" rel="stylesheet">
</head>
<style>
* {
	padding: 0;
	margin: 0;
	box-sizing: border-box;
	font-family: arial, sans-serif;
	font-family: 'Battambang', cursive;
}
.header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 15px 30px;
	background: #23242b;
	color: #fff;
}
.u-name {
	font-size: 20px;
	padding-left: 17px;
}
.u-name b {
	color: #127b8e;
}
.header i {
	font-size: 30px;
	cursor: pointer;
	color: #fff;
}
.header i:hover {
	color: #127b8e;
}
.user-p {
	text-align: center;
	padding-left: 10px;
	padding-top: 25px;
}
.user-p img {
	width: 100px;
	border-radius: 50%;
}
.user-p h4 {
	color: #ccc;
	padding: 5px 0;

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
	/* background: url("img/Screenshot 2026-06-17 162442.png"); */
	background-size: cover;
	background-position: center;
	display: flex;
	justify-content: center;
	align-items: center;
	flex-direction: column;
}
.section-1 h1 {
	color: #1a1212;
	font-size: 60px;
}
.section-1 p {
	color: #127b8e;
	font-size: 20px;
	background: #fff;
	padding: 7px;
	border-radius: 5px;
}
.side-bar ul {
	margin-top: 20px;
	list-style: none;
}
.side-bar ul li {
	font-size: 16px;
	padding: 15px 0px;
	padding-left: 20px;
	transition: 500ms background;
	white-space: nowrap;
	overflow: hidden;
	text-overflow: ellipsis;
}
.side-bar ul li:hover {
	background: #127b8e;
}
.side-bar ul li a {
	text-decoration: none;
	color: #eee;
	cursor: pointer;
	letter-spacing: 1px;
}
.side-bar ul li a i {
	display: inline-block;
	padding-right: 10px;
	font-size: 23px;
}
#navbtn {
	display: inline-block;
	margin-left: 70px;
	font-size: 20px;
	transition: 500ms color;
}
#checkbox {
	display: none;
}
#checkbox:checked ~ .body .side-bar {
	width: 60px;
}
#checkbox:checked ~ .body .side-bar .user-p{
	visibility: hidden;
}
#checkbox:checked ~ .body .side-bar a span{
	display: none;
}
</style>
<body>
	<input type="checkbox" id="checkbox">
	<header class="header">
		<h2 class="u-name">STUDENT <b>SYSTEM</b>
			<label for="checkbox">
				<i id="navbtn" class="fa fa-bars" aria-hidden="true"></i>
			</label>
		</h2>
		<div class="d-flex align-items-center text-white">
                <span class="me-3">សួស្តី, <span class="text-warning fw-bold"><?php echo $_SESSION['username']; ?></span></span>
                <a href="logout.php" class="btn btn-sm btn-outline-danger">ចាកចេញ</a>
        </div>
	</header>
	<div class="body">
		<nav class="side-bar">
			<div class="user-p">
				<a href="dashboard.php"><img src="img/Screenshot 2026-06-17 162442.png"></a>
				<h4>Admin</h4>
			</div>
			<ul>
				<li>
					<a href="dashboard.php">
						🚦​
						<span>Dashboard </span>
					</a>
				</li>
				<li>
					<a href="students.php">
						👨‍🎓
						<span>Students </span>
					</a>
				</li>
				<li>
					<a href="faculties.php">
						👨‍🏫
						<span>Faculties</span>
					</a>
				</li>
				<li>
					<a href="majors.php">
						📚
						<span>Majors</span>
					</a>
				</li>
				<li>
					<a href="enrollments.php">
						📝
						<span>Enrollments</span>
					</a>
				</li>
				<li>
					<a href="logout.php">
						🚪
						<span>Logout</span>
					</a>
				</li>
			</ul>
		</nav>
		<section class="section-1">
			
		<?php include 'test.php'; ?>
		</section>
	</div>

</body>
</html>