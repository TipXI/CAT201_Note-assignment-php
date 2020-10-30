<?php
$connection = mysqli_connect('localhost', 'root', 'qazxsw123', 'notes_system');
if (!$connection) {
    echo 'cennection error: ' . mysqli_connect_errno();
}

$user = $title = $note = '';
$errors = array('user' => '', 'title' => '', 'note' => '');

if (isset($_POST['submit'])) {

    // check user
    if (empty($_POST['user'])) {
        $errors['user'] = 'An user is required';
    } else {
        $user = $_POST['user'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $user)) {
            $errors['user'] = 'user must be letters and spaces only';
        }
    }

    // check title
    if (empty($_POST['title'])) {
        $errors['title'] = 'A title is required';
    } else {
        $title = $_POST['title'];
        if (!preg_match('/^[a-zA-Z\s]+$/', $title)) {
            $errors['title'] = 'Title must be letters and spaces only';
        }
    }

    // check note
    if (empty($_POST['note'])) {
        $errors['note'] = 'At least one word is required';
    } else {
        $note = $_POST['note'];
    }


    if (array_filter($errors)) {
        //echo 'errors in form';
    } else {
        $user = mysqli_real_escape_string($conn, $_POST['user']);
        $title = mysqli_real_escape_string($conn, $_POST['title']);
        $note = mysqli_real_escape_string($conn, $_POST['note']);
        $sql = " INSERT INTO webnote(user,title,note)VALUES('$user','$title','$note')";
        //save to 
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
        } else {
            echo 'query error :' . mysqli_error($conn);
        }
    }
} // end POST check	
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" href="css/styles.css" />
    <title>Note</title>
</head>
<style>
    input[type=text],
    select {
        width: 100%;
        padding: 12px 20px;
        margin: 8px 0;
        display: inline-block;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    input[type=submit] {
        width: 100%;
        background-color: #4CAF50;
        color: white;
        padding: 14px 20px;
        margin: 8px 0;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }
</style>

<body>
    <nav class="nav__cont">
        <ul class="nav">
            <li class="nav__items">
                <img src="img/home.png" alt="" />
                <a href="Note.php">Home</a>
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
            <div class="login-box">
                <form action="add_Note.php" method="POST">
                    <div class="user-box">
                        <div class="red-text"><?php echo $errors['user']; ?></div>
                        <input type="text" name="user" value="<?php echo htmlspecialchars($user) ?>">
                        <label>Username</label>
                    </div>

                    <div class="user-box">
                        <div class="red-text"><?php echo $errors['title']; ?></div>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($title) ?>">
                        <label>Title</label>
                    </div>

                    <div class="user-box">
                        <div class="red-text"><?php echo $errors['note']; ?> </div>
                        <input type="text" name="note" value="<?php echo htmlspecialchars($note)  ?>">


                        <label>Note</label>

                        <div>
                            <input class="grabbing" type="submit" name="submit" value="Submit">
                        </div>
                </form>
            </div>

        </main>
    </div>
</body>

</html>