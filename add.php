<?php
$connection = mysqli_connect('localhost', 'root', 'qazxsw123', 'notes_system');

if (!$connection) {
  echo 'connection error ' . mysqli_connect_error();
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
  } else {

    $user = mysqli_real_escape_string($connection, $_POST['user']);
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $note = mysqli_real_escape_string($connection, $_POST['note']);
    $sql = " INSERT INTO notes(Name,title,content)VALUES('$user','$title','$note')";
    //save to 
    if (mysqli_query($connection, $sql)) {
      header('Location: show.php');
    } else {
      echo 'query error :' . mysqli_error($connection);
    }
  }
} // end POST check	
?>


<!DOCTYPE html>
<html>

<head>
  <link rel="stylesheet" href="css/styles.css">
</head>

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
<div class="login-box">
  <form action="add.php" method="POST">
    <div class="user-box">
      <label class="color1">
        <h3>Username</h3>
      </label>
      <div class="red-text"><?php echo $errors['user']; ?></div>

      <input class="text" type="text" name="user" value="<?php echo htmlspecialchars($user) ?>">

    </div>

    <div class="user-box">
      <label class="color1">
        <h3> Title </h3>
      </label>
      <div class="red-text"><?php echo $errors['title']; ?></div>

      <input class="text" type="text" name="title" value="<?php echo htmlspecialchars($title) ?>">

    </div>

    <div class="user-box">
      <label class="color1">
        <h3>Note</h3>
      </label>
      <div class="red-text"><?php echo $errors['note']; ?> </div>
      <textarea name="note" id="" cols="30" rows="10"><?php echo htmlspecialchars($note)  ?></textarea>
      <div style="display:flex;justify-content:center;align-items:center;">
        <input class="grabbing" type="submit" name="submit" value="Submit">
      </div>
  </form>
</div>

</html>