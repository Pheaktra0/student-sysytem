<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "system_stud_manag"
);

if(!$conn){
    die("Database Connection Failed!");
}

?>