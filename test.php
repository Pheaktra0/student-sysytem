<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include 'config.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

// 1. Handle Save
if (isset($_POST['save'])) {
    $first   = $conn->real_escape_string($_POST['first_name']);
    $last    = $conn->real_escape_string($_POST['last_name']);
    $gender  = $conn->real_escape_string($_POST['gender']);
    $dob     = $conn->real_escape_string($_POST['dob']);
    $address = $conn->real_escape_string($_POST['address']);
    $major   = (int)$_POST['major_id'];
    
    $conn->query("INSERT INTO students (first_name, last_name, gender, dob, address, major_id) 
                  VALUES ('$first', '$last', '$gender', '$dob', '$address', $major)");
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}

// 2. Handle Update
if (isset($_POST['update'])) {
    $id      = (int)$_POST['id'];
    $first   = $conn->real_escape_string($_POST['first_name']);
    $last    = $conn->real_escape_string($_POST['last_name']);
    $gender  = $conn->real_escape_string($_POST['gender']);
    $dob     = $conn->real_escape_string($_POST['dob']);
    $address = $conn->real_escape_string($_POST['address']);
    $major   = (int)$_POST['major_id'];
    
    $conn->query("UPDATE students SET first_name='$first', last_name='$last', gender='$gender', dob='$dob', address='$address', major_id=$major WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}

// 3. Handle Delete
if (isset($_POST['delete_id'])) {
    $id = (int)$_POST['delete_id'];
    $conn->query("DELETE FROM students WHERE id=$id");
    header("Location: " . $_SERVER['PHP_SELF']); exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .selected-row { background-color: #cfe2ff !important; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <form id="mainForm" method="POST">
            <input type="hidden" id="id" name="id">
            <div class="row g-4">
                <div class="col-md-9">
                    <div class="card p-4 shadow-sm">
                        <h5>Student Entry Form</h5>
                        <div class="row g-3">
                            <div class="col-md-6"><input type="text" id="last_name" name="last_name" class="form-control" placeholder="Last Name" required></div>
                            <div class="col-md-6"><input type="text" id="first_name" name="first_name" class="form-control" placeholder="First Name" required></div>
                            <div class="col-md-6">
                                <select id="gender" name="gender" class="form-select">
                                    <option value="ប្រុស">ប្រុស</option>
                                    <option value="ស្រី">ស្រី</option>
                                </select>
                            </div>
                            <div class="col-md-6"><input type="date" id="dob" name="dob" class="form-control" required></div>
                            <div class="col-md-6">
                                <select id="major_id" name="major_id" class="form-select" required>
                                    <option value="">-- ជ្រើសរើសជំនាញ --</option>
                                    <?php 
                                    $facs = $conn->query("SELECT * FROM faculties");
                                    while($f = $facs->fetch_assoc()) echo "<option value='{$f['faculty_id']}'>{$f['faculty_name']}</option>";
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-6"><textarea id="address" name="address" class="form-control" rows="1" placeholder="Address"></textarea></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 d-grid gap-2">
                    <button type="button" id="btnAdd" class="btn btn-primary" onclick="clickAdd()">Add New</button>
                    <button type="submit" id="btnSave" name="save" class="btn btn-success">Save</button>
                    <button type="submit" id="btnUpdate" name="update" class="btn btn-warning" disabled>Update</button>
                    <button type="button" id="btnDelete" class="btn btn-danger" disabled onclick="clickDelete()">Delete</button>
                </div>
            </div>
        </form>

        <div class="row mt-4 mb-2">
            <div class="col-md-4">
                <input type="text" id="searchInput" class="form-control" placeholder="Search students..." onkeyup="searchTable()">
            </div>
        </div>

        <table class="table table-hover mt-2 bg-white shadow-sm">
            <thead>
                <tr><th>ID</th><th>Last Name</th><th>First Name</th><th>Gender</th><th>DOB</th><th>Address</th><th>Major</th></tr>
            </thead>
            <tbody id="studentTable">
                <?php
                $result = $conn->query("SELECT s.*, f.faculty_name FROM students s LEFT JOIN faculties f ON s.major_id = f.faculty_id");
                while ($row = $result->fetch_assoc()) {
                    echo "<tr onclick=\"selectRow(this, {$row['id']}, '{$row['last_name']}', '{$row['first_name']}', '{$row['gender']}', '{$row['dob']}', '{$row['address']}', '{$row['major_id']}')\">
                            <td>#{$row['id']}</td>
                            <td>{$row['last_name']}</td>
                            <td>{$row['first_name']}</td>
                            <td>{$row['gender']}</td>
                            <td>{$row['dob']}</td>
                            <td>{$row['address']}</td>
                            <td>{$row['faculty_name']}</td>
                          </tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <script>
        function clickAdd() {
            document.getElementById("id").value = "";
            document.getElementById("mainForm").reset();
            document.getElementById("btnSave").disabled = false;
            document.getElementById("btnUpdate").disabled = true;
            document.getElementById("btnDelete").disabled = true;
            document.querySelectorAll('tr').forEach(r => r.classList.remove('selected-row'));
        }

        function selectRow(element, id, last, first, gender, dob, address, major) {
            document.querySelectorAll('tr').forEach(r => r.classList.remove('selected-row'));
            element.classList.add('selected-row');
            document.getElementById("id").value = id;
            document.getElementById("last_name").value = last;
            document.getElementById("first_name").value = first;
            document.getElementById("gender").value = gender;
            document.getElementById("dob").value = dob;
            document.getElementById("address").value = address;
            document.getElementById("major_id").value = major;
            document.getElementById("btnSave").disabled = true;
            document.getElementById("btnUpdate").disabled = false;
            document.getElementById("btnDelete").disabled = false;
        }

        function searchTable() {
            let input = document.getElementById("searchInput").value.toUpperCase();
            let tr = document.getElementById("studentTable").getElementsByTagName("tr");
            for (let i = 0; i < tr.length; i++) {
                let text = tr[i].textContent || tr[i].innerText;
                tr[i].style.display = text.toUpperCase().indexOf(input) > -1 ? "" : "none";
            }
        }

        function clickDelete() {
            if(confirm("Are you sure to delete?")) {
                let form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `<input type="hidden" name="delete_id" value="${document.getElementById("id").value}">`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>