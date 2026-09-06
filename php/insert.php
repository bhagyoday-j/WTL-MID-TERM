<?php

require_once "db.php";

$name = "Bhagyoday";
$email = "bhagyoday@gmail.com";

$sql = "INSERT INTO students(name, email) VALUES (?, ?)";

$stmt = mysqli_prepare($mysqli, $sql);

mysqli_stmt_bind_param($stmt, "ss", $name, $email);

if (mysqli_stmt_execute($stmt)) {
    echo "Data inserted successfully";
} else {
    echo "Insert failed";
}