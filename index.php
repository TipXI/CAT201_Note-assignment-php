<?php

$connection = mysqli_connect('localhost', 'root', 'qazxsw123', 'notes_system');
if (!$connection) {
  echo 'cennection error: ' . mysqli_connect_errno();
}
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
      <h1>Adel Bukseisa || 145183</h1>
    </main>
</body>

</html>