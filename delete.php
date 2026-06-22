<?php
require('db_config.php');

$id = $_GET['id'];
delete($conn, $id);
function delete($conn, $id) {
    $query = "DELETE FROM todos WHERE id=$id";
    $result = mysqli_query($conn, $query);
    if($result) {
         header("Refresh: 2; url=index.php");
        echo "<h1> delete succecs, will redirect in 2 second </h1>";
        exit;
    } else {
         echo mysqli_error($conn);
    }
}
