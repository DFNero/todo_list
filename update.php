<?php
require('db_config.php');
$id = $_GET['id'];
$query = "SELECT * FROM todos where id=$id";
$hasil = mysqli_query($conn, $query);

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $task = $_POST['task'];
    $priority = $_POST['priority'];

    update($task, $priority, $conn, $id);
}


function update($task, $priority, $conn, $id) 
{   
    $task = mysqli_real_escape_string($conn, $task);

    $query = "UPDATE todos SET task='$task', priority='$priority' where id=$id";
    $result = mysqli_query($conn, $query);

    if($result) {
        header("Refresh: 2; url=index.php");
        echo "succes update";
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
    <?php while ($data = mysqli_fetch_array($hasil)) { ?>
    <form action="" method="post">
        <p>id task: <?php echo $data['id'] ?></p>
        <input type="text" name="task" placeholder="fill a task for todo" value="<?php echo $data['task'] ?>">
        <label>select priorty</label>
        <select name="priority">
            <option value="HIGH" <?php echo ($data['priority'] == 'HIGH') ? 'selected' : ''; ?>>HIGH</option>
            <option value="MEDIUM" <?php echo ($data['priority'] == 'MEDIUM') ? 'selected' : ''; ?>>MEDIUM</option>
            <option value="LOW" <?php echo ($data['priority'] == 'LOW') ? 'selected' : ''; ?>>LOW</option>
        </select>

        <button type="submit">submit</button>
    </form>
    <?php } ?>
</body>
</html>