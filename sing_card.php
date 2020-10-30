<?php // details

$connection = mysqli_connect('localhost', 'root', 'qazxsw123', 'notes_system');

if (!$connection) {
    echo 'connection error ' . mysqli_connect_error();
}

$sql = "SELECT Name, Title, Content from `notes` WHERE `ID` = $_GET['id']";

//get result
$result = mysqli_query($connection, $sql);
//into arr
$webnote = mysqli_fetch_all($result, MYSQLI_ASSOC);

die(print_r($webnote));


//free rusult from memory
mysqli_free_result($result);

//close
mysqli_close($connection);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/styles.css" />
    <title>Note</title>
</head>

<body>
    <nav class="nav__cont">
        <ul class="nav">
            <li class="nav__items">
                <img src="img/home.png" alt="" />
                <a href="note.php">Home</a>
            </li>

            <li class="nav__items">
                <img src="img/show.png" alt="" />
                <a href="show.php">View</a>
            </li>

            <li class="nav__items">
                <img src="img/add.svg" alt="" />
                <a href="add.php">Add</a>
            </li>
        </ul>
    </nav>

    <div class="wrapper">
        <main>
            <h1>Your notes</h1>
        </main>
        <div class="row">
            <?php
            foreach ($webnote as $webnote) {
            ?>
                <div class="column">
                    <div class="card">
                        <h4><?php echo $webnote['Name'] . " added <br>" .  $webnote['Title'] ?></h4>
                        <p><?php echo $webnote['Content'] ?></p>

                    </div>
                </div>
            <?php
            }
            ?>
        </div>
</body>

</html>