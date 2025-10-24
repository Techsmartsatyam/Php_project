<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

  <div class="cantainer">
    <h1> Welcome to IIT kanpur trip website </h1> 
    <p> Enter your detail carefully and enjoye wonderfull trip:</p>
     <form action="index.php" method="post">
        Name:<input type="text" name="name" placeholder="Enter name">
        <br>
        Email:<input type="email" name="email" placeholder="Enter Email">
        <br>
        Phone:<input type="text" name="phone"placeholder="Enter phone number">
        <br>
        Gender:<input type="text" name="gender"placeholder=" Enter gender">
        <br>
        <button>Submit</button>
    </div>

    </form>
    <?php
    if(isset($_POST['name'])){
    $server="localhost";
    $username="root";
    $password="";
    $db="new";
    $conn=mysqli_connect($server,$username,$password,$db);
    if(!$conn){
        die("Connection failed".mysqli_connect_error());
    }
    // else{
    //     echo"connected successfully";
    // }
    $name=$_POST['name'];
    $email=$_POST['email'];
    $phone=$_POST['phone'];
    $gender=$_POST['gender'];
    $sql="INSERT INTO`new`.`sat` (`name`, `email`, `phone`, `gender`) 
    VALUES ('$name', '$email', '$phone', '$gender');";
    $result=mysqli_query($conn,$sql);
    if($result){
        echo"data stored";
    }
    else{
        echo"error";
    }
   $conn->close();
}
    ?>
    
</body>
</html>