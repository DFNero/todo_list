<?php
require('db_config.php');

$id = $_GET['id'];
delete($conn, $id);
function delete($conn, $id) {
    $query = "DELETE FROM todos WHERE id=$id";
    $result = mysqli_query($conn, $query);
    if($result) {
        header("Refresh: 2; url=index.php");
        
        echo "
        <!DOCTYPE html>
        <html lang='en'>
        <head>
            <meta charset='UTF-8'>
            <meta name='viewport' content='width=device-width, initial-scale=1.0'>
            <title>Loading...</title>
            <link rel='stylesheet' href='pico-main/css/pico.min.css'>
        </head>
        <body>
            <main class='container' style='margin-top: 20vh; text-align: center;'>
                <article>
                    <h3 style='color: green;'>Task Deleted Successfully!</h3>
                    <span aria-busy='true'>Redirecting you to main page...</span>
                </article>
            </main>
        </body>
        </html>
        ";
        
        exit;
    } else {
        echo mysqli_error($conn);
    }
}
