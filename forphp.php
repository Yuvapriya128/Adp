<?php
$firstName=$_POST['firstname'];
$lastName=$_POST['lastname'];

$gender=$_POST['gender'];
$number=$_POST['number'];

$password=$_POST['password'];
$number=$_POST['number'];

$conn = new mysqli('localhost','root','','student');
if($conn ->connect_error)
{
    die('Connection Failed :'.$conn->connect_error);
}
else{
    $stmt = $conn->prepare("insert into registration(firstName,lastName,gender,email,password,number) 
    values(?,?,?,?,?,?)");
    $stmt->bind_param("sssssi",$firstName,$lastName,$gender,$email,$password,$number)
    $stmt->execute();
    echo "Registration Successfully....";
    $stmt->close();
    $conn->close();
}




?>