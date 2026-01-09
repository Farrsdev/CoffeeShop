<?php
require __DIR__ . '/../config.php';

function query($sql)
{
    global $conn;

    $result = mysqli_query($conn, $sql);

    if ($result === true || $result === false) {
        return $result;
    }

    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}
