<?php
require('db_config.php');
$id = $_GET['id'];
$query = "SELECT * FROM todos where id=$id";
$hasil = mysqli_query($conn, $query);

if($_SERVER["REQUEST_METHOD"] == "POST") {

    $task = $_POST['task'];
    $priority = $_POST['priority'];
    $status = $_POST['status'];

    update($task, $priority, $conn, $id, $status);
}


function update($task, $priority, $conn, $id, $status) 
{   
    $task = mysqli_real_escape_string($conn, $task);

    $query = "UPDATE todos SET task='$task', priority='$priority', status='$status' where id=$id";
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
                    <h3 style='color: green;'>Task Updated Successfully!</h3>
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
        <label>select status</label>
        <select name="status">
            <option value="PENDING" <?php echo ($data['priority'] == 'PENDING') ? 'selected' : ''; ?>>PENDING</option>
            <option value="FINISH" <?php echo ($data['priority'] == 'FINISH') ? 'selected' : ''; ?>>FINISH</option>
        </select>
        
        <button type="submit">submit</button>
    </form>
    <?php } ?>
</body>
</html>