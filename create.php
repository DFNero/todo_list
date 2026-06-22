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
        echo "succes added";
        echo "will redirect to main page in 2 second";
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
</head>
<body>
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