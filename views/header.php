<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>
    <?php if(!empty($page)) {
      echo $page . " || Ticked To Do Lists";
      }
      else {
        echo "Ticked To Do Lists";
      }
  ?> </title>
  <link rel="stylesheet" href="./styles/style.css">
  <link rel="stylesheet" href="./styles/header_footer.css">
  <link rel="stylesheet" href="./styles/homepage.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <a href="index.php">
      <div class="fullLogo">
        <img src="./images/logo.svg" alt="the Ticked Logo"/>
        <h3>Ticked</h3>
      </div>
    </a>

    <a href="newTask.php" class="linkToTaskBtn">
      <button class="taskBtn" href="newTask.php" >Add a task!</button>
    </a>
  </header>
  <main class="container">