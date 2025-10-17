<?php
if(!isset($_POST['submit']))
{ $name=$_POST['name'];
  $designation=$_POST['desig'];
  $salary=$_POST['salary'];
  $con=mysqli_connect("localhost","root","","school");
  $sql="INSERT INTO employee
 VALUES
('','$name','$designation','$salary')";
$result=mysqli_query($con,$sql);
if($result)
{echo "Added Successfully";}
else
{echo "Not Added"; }
}
?>