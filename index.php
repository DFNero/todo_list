<?php
require('db_config.php');

$query = "SELECT * FROM todos";

if (isset($_GET['search']) && $_GET['search'] != '') {
    // Tangkap kata kunci dan amankan
    $keyword = mysqli_real_escape_string($conn, $_GET['search']);
    
    // Timpa isi variabel $query
    $query = "SELECT * FROM todos WHERE 
              task LIKE '%$keyword%' OR 
              status LIKE '%$keyword%' OR 
              priority LIKE '%$keyword%'";
}


$result = mysqli_query($conn, $query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>todo list lite</title>
    <link rel="stylesheet" href="pico-main/css/pico.min.css">

    <style>
        button{
            font-size: small;
            padding: 10px;
        }

        #create{
            margin: 6px;
        }
    </style>
</head>
<body>
    <header>
        <h1>welcome todo list very lite project</h1>
        <h2>i made this because i need to learn php a lot. u can make todo list here, pls dont input bad things</h2>   
        <small>this project been made for 6 hours and only 5 files, ik this project is bad but this is only learning. im still bad. expect bugs</small>
    </header>

    <main>
        <a href="create.php"><button class="hover" id="create">create task</button></a>

        <section>
            <form action="" method="get">
                <fieldset role="group">
                    <input type="search" name="search" placeholder="only can search TASK, PRIORITY and STATUS" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                    <button type="submit">search</button>
                </fieldset>
            </form>
        </section>
            <div class="overflow-auto">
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
                        <?php while($data = mysqli_fetch_array($result)) : ?>
                        
                        <tr>
                            <td><?php echo $data['id']; ?></td>
                            <td><?php echo $data['task']; ?></td>
                            <td><?php echo $data['priority']; ?></td>
                            <td><?php echo $data['status']; ?></td>
                            <td><?php echo $data['created_at']; ?></td>
                            <td>
                                <a href="update.php?id=<?php echo $data['id']; ?>"><button>Edit</button></a>
                                
                                <button onclick="document.getElementById('modal-delete-<?php echo $data['id']; ?>').showModal()" style="background-color: #d81b60; border-color: #d81b60;">Delete</button>

                                <dialog id="modal-delete-<?php echo $data['id']; ?>">
                                    <article>
                                        <h2>Confirm Delete</h2>
                                        <p>
                                            Are you sure want to delete this task?: <br>
                                            <strong>"<?php echo $data['task']; ?>"</strong>?
                                        </p>
                                        <footer>
                                            <button class="secondary" onclick="document.getElementById('modal-delete-<?php echo $data['id']; ?>').close()">
                                                Cancel
                                            </button>
                                            
                                            <a href="delete.php?id=<?php echo $data['id']; ?>" role="button">
                                                Yes, Delete it!
                                            </a>
                                        </footer>
                                    </article>
                                </dialog>
                            </td>
                        </tr>
                        
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
    </main>
                            
     <footer style="background-color: #292929; display: flex; align-items: center;">
            want my repo github? <a href="https://github.com/DFNero/todo_list.git">here</a>
    </footer>
</body>
</html>