<?php

require_once "db.php";

$result = mysqli_query(
    $mysqli,
    "SELECT * FROM students"
);

while ($row = mysqli_fetch_assoc($result)) {

    echo "ID: " . $row['id'] . PHP_EOL;
    echo "Name: " . $row['name'] . PHP_EOL;
    echo "Email: " . $row['email'] . PHP_EOL;

    echo PHP_EOL;
}