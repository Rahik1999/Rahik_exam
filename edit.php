<?php
 include("function.php");
  $objcrudapp=new Myconnet();

  if(isset($_GET['add-info'])){
    
   $message=$objcrudapp->add_data($_POST);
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
    <form class='form container' method="post">
        <div class="field1">
            <label for="title">title</label>
            <input type="text" name="title">
        </div>
        
        <div class="field2">
            <label for="details">details</label>
            <input type="text" name="details">
        </div>
        
        <div class="field3">
            <label for="picture">picture</label>
            <input type="text" name="std_img">
        </div>
        
        <div class="form4">
            <label for="">status</label>
            <input type="checked" status="active" name="status" >
        </div>
        <div>
            <button class="btn" name="add-info">Registration</button>
        </div>
        
    </form>
</body>
</html>