<?php
if(!isset($_POST['submit']))
{ $name=$_POST['username'];
  $pass=$_POST['pass'];
  
  $con=mysqli_connect("localhost","root","","school");
  $sql="INSERT INTO login
 VALUES
('','$name','$pass')";
$result=mysqli_query($con,$sql);
if($result)
{echo "Sign up Successfully";}
else
{echo "Not Signed Up"; }
}
?>
<br><br><br><br><br><br><a href="grade.php" target="_self"><button type="submit" style="font-size:50px;margin-left:500px;margin-top:100px;padding:100px;border-radius:100px;background-color:violet;color:white">Get Started</button></a>
<body style="background-image:url('start.jpg');background-size:1600px 750px">