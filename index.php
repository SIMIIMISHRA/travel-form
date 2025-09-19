<?php

$insert =false;
if(isset($_POST['name'])){
    //set connection variables 
    $servername = "localhost";
    $username   = "root";
    $password   = "";       
    $database   = "trip";    

    //create a databse connection
$conn = mysqli_connect($servername, $username, $password, $database);
//check for connnectiion success 
if (!$conn) {
    die("Connection to this database failed due to " .
     mysqli_connect_error());
}
//echo "successfully connecting to the db!";
  //collect post variables
$name= $_POST['name'];
$gender= $_POST['gender'];
$age= $_POST['age'];
$email= $_POST['email'];
$phone= $_POST['phone'];
$desc= $_POST['desc'];
$sql = "INSERT INTO `trip`(`name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) VALUES
 ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp());";
//echo $sql;

//Execute the query
if($conn->query($sql) == true){
    //echo "Successfully inserted";

    //flag for successful insertion
    $insert = true;
}
else{
    echo "ERROR: $sql <br> $conn->error";
}

//close the database connection
$conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Travel form</title>
    <link href="https://fonts.googleapis.com/css2?family=Permanent+Marker&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img class="bg" src="bg.jpg" alt="IIT Kharagpur">
    <div class="container">
        <h1>Welcome to IIT kharagpur US Trip form</h1>
        <p>Enter your details and submit this form to confirm your participation in the trip</p>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $insert === true) {
    echo "<p class='submitMsg'>Thanks for submitting your form. We are happy to see you joining us for the US trip!</p>";
}
      
    ?>
    <form action="index.php" method="post">
        <input type="text" name="name" id="name" placeholder="Enter your name" required>
         <input type="text" name="age" id="age" placeholder="Enter your Age" required>
          <input type="text" name="gender" id="gender" placeholder="Enter your gender" required>
           <input type="text" name="email" id="email" placeholder="Enter your Email" required>
            <input type="text" name="phone" id="phone" placeholder="Enter your Phone" required>
            <textarea name="desc" id="desc" cols="30" rows="10" placeholder="Enter any other Information Here" required></textarea>
            <button class="btn">Submit</button>
    </form>
    </div>
    <script src="index.js"></script>
</body>
</html>