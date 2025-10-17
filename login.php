<?php
if(!isset($_POST['submit']))
{ $username=$_POST['username'];
  $password=$_POST['pass'];
  $con=mysqli_connect("localhost","root","","school");
  $sql="SELECT * FROM login WHERE username='$username' AND password='$password'";
  $result=mysqli_query($con,$sql);
  $resultcheck=mysqli_num_rows($result);
if($resultcheck>0)
{echo " Login Successfully ";
}
else
{echo "Login Unsucessful";}}
?>
<br><br><br><br><br><br><a href="grade.php" target="_self">
<button type="submit" style="font-size:50px;margin-left:500px;margin-top:100px;padding:100px;border-radius:100px;background-color:violet;color:white">Get Started</button></a>
<body style="background-image:url('start.jpg');background-size:1600px 750px">