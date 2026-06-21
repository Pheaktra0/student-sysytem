<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

// Logic: Save/Update/Delete (ដូចកូដដើមរបស់អ្នក តែរៀបចំឱ្យស្អាត)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['save'])) {
        $name = $conn->real_escape_string($_POST['faculty_name']);
        $conn->query("INSERT INTO faculties (faculty_name) VALUES ('$name')");
    } elseif (isset($_POST['update'])) {
        $id = (int)$_POST['id'];
        $name = $conn->real_escape_string($_POST['faculty_name']);
        $conn->query("UPDATE faculties SET faculty_name='$name' WHERE faculty_id=$id");
    }
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM faculties WHERE faculty_id=$id");
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Faculty Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #4e73df; color: white; }
    </style>
</head>
<body>
    <div class="container py-5">
        <h3 class="mb-4 text-secondary"><i class="bi bi-building"></i> Manage Faculties</h3>
        
        <div class="card p-4 mb-4">
            <form id="facultyForm" method="POST" class="row g-3 align-items-end">
                <input type="hidden" id="id" name="id">
                <div class="col-md-9">
                    <label class="form-label fw-bold">Faculty Name</label>
                    <input type="text" id="faculty_name" name="faculty_name" class="form-control" placeholder="Enter name of faculty..." required>
                </div>
                <div class="col-md-3">
                    <button type="submit" id="btnSave" name="save" class="btn btn-success w-100"><i class="bi bi-plus-lg"></i> Add New</button>
                    <button type="submit" id="btnUpdate" name="update" class="btn btn-warning w-100" style="display:none;"><i class="bi bi-save"></i> Save Changes</button>
                </div>
            </form>
        </div>

        <div class="card p-4">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>ID</th><th>Faculty Name</th><th class="text-end">Actions</th></tr>
                </thead>
                <tbody>
                    <?php
                    $res = $conn->query("SELECT * FROM faculties ORDER BY faculty_id DESC");
                    while ($row = $res->fetch_assoc()) {
                        echo "<tr>
                                <td><span class='badge bg-light text-dark'>#{$row['faculty_id']}</span></td>
                                <td class='fw-medium'>{$row['faculty_name']}</td>
                                <td class='text-end'>
                                    <button class='btn btn-sm btn-outline-primary me-2' onclick='editMajor({$row['faculty_id']}, \"{$row['faculty_name']}\")'>
                                        <i class='bi bi-pencil-square'></i> Edit
                                    </button>
                                    <a href='?delete={$row['faculty_id']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Confirm delete?\")'>
                                        <i class='bi bi-trash'></i> Delete
                                    </a>
                                </td>
                              </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editMajor(id, name) {
            document.getElementById("id").value = id;
            document.getElementById("faculty_name").value = name;
            document.getElementById("btnSave").style.display = "none";
            document.getElementById("btnUpdate").style.display = "block";
        }
    </script>
</body>
</html>