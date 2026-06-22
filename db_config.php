<?php

$reports = mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT );

$conn = new mysqli('localhost', 'root', 'root', 'todolist');
if(!$conn) {
    echo "koneksi gagal";
    echo $reports;
    die();
}