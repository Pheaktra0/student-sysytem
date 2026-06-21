<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

// 1. បញ្ចូលការចុះឈ្មោះ (Enroll)
if (isset($_POST['enroll'])) {
    $sid = (int)$_POST['student_id'];
    $fid = (int)$_POST['faculty_id']; // នេះគឺជា ID ដែលទាញមកពីទំព័រ majors.php
    $sem = $conn->real_escape_string($_POST['semester']);
    $yr  = (int)$_POST['year'];
    
    $conn->query("INSERT INTO enrollments (student_id, faculty_id, semester, year) VALUES ($sid, $fid, '$sem', $yr)");
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h3 class="mb-4">Enrollment Management</h3>
        
        <div class="card p-4 mb-4">
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <select name="student_id" class="form-select" required>
                        <option value="">Select Student</option>
                        <?php
                        $s = $conn->query("SELECT id, first_name, last_name FROM students");
                        while($r = $s->fetch_assoc()) {
                            echo "<option value='{$r['id']}'>{$r['first_name']} {$r['last_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="faculty_id" class="form-select" required>
                        <option value="">Select Major</option>
                        <?php
                        $m = $conn->query("SELECT faculty_id, faculty_name FROM faculties");
                        while($row = $m->fetch_assoc()) {
                            echo "<option value='{$row['faculty_id']}'>{$row['faculty_name']}</option>";
                        }
                        ?>
                    </select>
                </div>
                <div class="col-md-2"><input type="text" name="semester" class="form-control" placeholder="Semester" required></div>
                <div class="col-md-2"><input type="number" name="year" class="form-control" placeholder="Year" required></div>
                <div class="col-md-2"><button type="submit" name="enroll" class="btn btn-primary w-100">Enroll</button></div>
            </form>
        </div>

        <table class="table table-hover bg-white shadow-sm">
            <thead class="table-dark">
                <tr><th>Student</th><th>Major</th><th>Semester</th><th>Year</th></tr>
            </thead>
            <tbody>
                <?php
                // ទាញទិន្នន័យដោយ JOIN តារាងទាំង ៣ ចូលគ្នា
                $sql = "SELECT s.first_name, s.last_name, f.faculty_name, e.semester, e.year 
                        FROM enrollments e
                        JOIN students s ON e.student_id = s.id
                        JOIN faculties f ON e.faculty_id = f.faculty_id";
                $res = $conn->query($sql);
                while($row = $res->fetch_assoc()) {
                    echo "<tr><td>{$row['first_name']} {$row['last_name']}</td>
                              <td>{$row['faculty_name']}</td>
                              <td>{$row['semester']}</td>
                              <td>{$row['year']}</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</body>
</html>