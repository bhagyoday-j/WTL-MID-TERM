<?php

$env = parse_ini_file(__DIR__ . '/../.env');

$mysqli = mysqli_init();

mysqli_ssl_set($mysqli, NULL, NULL, NULL, NULL, NULL);

mysqli_real_connect(
    $mysqli,
    $env['DB_HOST'],
    $env['DB_USER'],
    $env['DB_PASSWORD'],
    $env['DB_NAME'],
    $env['DB_PORT'],
    NULL,
    MYSQLI_CLIENT_SSL
);

if (!$mysqli) {
    die("Connection failed: " . mysqli_connect_error());
}

