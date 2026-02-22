<?php 
$page = "Home"; 
require_once __DIR__ . "/views/header.php";
?>
  <section class="mainHomepage">
    <h1>To Tick off today!</h1>
    <div class="toDoItem">
      <div class="toDoText">
        <button class="btn tickBtn">✓</button>
        <p>Clean my kitchen</p>
      </div> 
      <div class="toDoButton">
        <button class="btn editBtn">Edit</button>
        <button class="btn deleteBtn">Delete</button>
      </div>
    </div>

    <div class="toDoItem">
      <div class="toDoText">
        <button class="btn tickBtn">✓</button>
        <p>Clean my kitchen</p>
      </div> 
      <div class="toDoButton">
        <button class="btn editBtn">Edit</button>
        <button class="btn deleteBtn">Delete</button>
      </div>
    </div>

    <div class="toDoItem">
      <div class="toDoText">
        <button class="btn tickBtn">✓</button>
        <p>Clean my kitchen</p>
      </div> 
      <div class="toDoButton">
        <button class="btn editBtn">Edit</button>
        <button class="btn deleteBtn">Delete</button>
      </div>
    </div>
  </section>

<?php require_once __DIR__ . "/views/footer.php"; ?>