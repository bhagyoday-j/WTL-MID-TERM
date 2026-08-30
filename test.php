<?php

$mysqli = mysqli_init();

mysqli_ssl_set(
    $mysqli,
    NULL,
    NULL,
    NULL,
    NULL,
    NULL
);

mysqli_real_connect(
    $mysqli,
    "gateway01.ap-southeast-1.prod.aws.tidbcloud.com",
    "2dTxcw8eiEo9xQA.root",
    "VGZpZwwwo88lkMml",
    "mid term",
    4000,
    NULL,
    MYSQLI_CLIENT_SSL
);

echo "Connected Successfully";


