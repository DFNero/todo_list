<?php
require('db_config.php');

if($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $task = $_POST['task'];
    $priority = $_POST['priority'];

    create($task, $priority, $conn);
}


function create($task, $priority, $conn) 
{   
    $task = mysqli_real_escape_string($conn, $task);

    $query = "INSERT INTO todos(task, priority) values('$task','$priority')";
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
                    <h3 style='color: green;'>Task Created Successfully!</h3>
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="pico-main/css/pico.min.css">
</head>
<body class="container" style="margin-top: 40px;">
    <form action="" method="post">
        <input type="text" name="task" placeholder="fill a task for todo">
        <label>select priorty</label>
        <select name="priority">
            <option value="HIGH">HIGH</option>
            <option value="MEDIUM">MEDIUM</option>
            <option value="LOW">LOW</option>
        </select>

        <button type="submit">submit</button>
    </form>
</body>
</html>