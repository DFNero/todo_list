<?php
require('db_config.php');
$query = "SELECT * FROM todos";

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>todo list lite</title>
</head>
<body>
    <h1>welcome todo list very lite</h1>
    <h2>make ur own todo list</h2>

    <a href="create.php"><button>create task</button></a>
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>task</th>
                <th>priority</th>
                <th>status</th>
                <th>created_at</th>
                <th>tools</th>
            </tr>
        </thead>
        <tbody>
            <<?php while($data = mysqli_fetch_array($result)) : ?>
            
            <tr>
                <td><?php echo $data['id']; ?></td>
                <td><?php echo $data['task']; ?></td>
                <td><?php echo $data['priority']; ?></td>
                <td><?php echo $data['status']; ?></td>
                <td><?php echo $data['created_at']; ?></td>
                <td>
                    <a href="update.php?id=<?php echo $data['id'] ?>"><button>edit</button></a>
                    <a href="delete.php?id=<?php echo $data['id'] ?>"><button>delete</button></a>

                </td>
            </tr>
            
            <?php endwhile; ?>
        </tbody>
    </table>

    
</body>
</html>