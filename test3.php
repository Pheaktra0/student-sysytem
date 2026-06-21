<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

// 1. Handle Enroll
if (isset($_POST['enroll'])) {
    $sid = (int)$_POST['student_id'];
    $fid = (int)$_POST['faculty_id']; // បន្ថែម Major ID
    $sem = $conn->real_escape_string($_POST['semester']);
    $yr  = (int)$_POST['year'];
    
    $conn->query("INSERT INTO enrollments (student_id, faculty_id, semester, year) VALUES ($sid, $fid, '$sem', $yr)");
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}

// 2. Handle Delete
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM enrollments WHERE enrollment_id=$id");
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
    </style>
</head>
<body>
    <div class="container py-5">
        <h3 class="mb-4 text-secondary"><i class="bi bi-pencil-square"></i> Student Enrollment</h3>
        
        <div class="card p-4 mb-4">
            <form method="POST" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold">Student</label>
                    <select name="student_id" class="form-select" required>
                        <option value="">Select Student...</option>
                        <?php
                        $s = $conn->query("SELECT id, first_name, last_name FROM students");
                        while($r = $s->fetch_assoc()) echo "<option value='{$r['id']}'>{$r['first_name']} {$r['last_name']}</option>";
                        ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold">Major/Faculty</label>
                    <select name="faculty_id" class="form-select" required>
                        <option value="">Select Major...</option>
                        <?php
                        $m = $conn->query("SELECT faculty_id, faculty_name FROM faculties");
                        while($row = $m->fetch_assoc()) echo "<option value='{$row['faculty_id']}'>{$row['faculty_name']}</option>";
                        ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Semester</label>
                    <input type="text" name="semester" class="form-control" placeholder="e.g. 1" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-bold">Year</label>
                    <input type="number" name="year" class="form-control" placeholder="2026" required>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" name="enroll" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i> Enroll</button>
                </div>
            </form>
        </div>

        <div class="card p-4">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr><th>ID</th><th>Student</th><th>Major</th><th>Semester</th><th>Year</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT e.enrollment_id, s.first_name, s.last_name, f.faculty_name, e.semester, e.year 
                            FROM enrollments e
                            JOIN students s ON e.student_id = s.id
                            JOIN faculties f ON e.faculty_id = f.faculty_id";
                    $res = $conn->query($sql);
                    while($row = $res->fetch_assoc()) {
                        echo "<tr>
                                <td>#{$row['enrollment_id']}</td>
                                <td>{$row['first_name']} {$row['last_name']}</td>
                                <td><span class='badge bg-secondary'>{$row['faculty_name']}</span></td>
                                <td>{$row['semester']}</td>
                                <td>{$row['year']}</td>
                                <td>
                                    <a href='?delete_id={$row['enrollment_id']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Confirm delete?\")'>
                                        <i class='bi bi-trash'></i>
                                    </a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>