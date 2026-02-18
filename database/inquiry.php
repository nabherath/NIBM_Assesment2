<?php
include_once("d_connection.php");
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST["Name"];
    $phonen = $_POST["Phone"];
    $email = $_POST["email"];
    $description = $_POST["description"];    

    $inq = "INSERT INTO `inquiry`(`Name`, `Phone`, `email`, `description`) VALUES ('$name','$phonen','$email','$description') ";

    if($conn->query($inq) === TRUE){
        header("Location:../home.php");
        exit();
    }else{
        echo "Error: " . $inq . "<br>" . $conn->error;
    }
    $conn->close();
}
?>