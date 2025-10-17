<?php
if(!isset($_POST['submit']))
{
  $stu_name=$_POST['stu_name'];
  $stu_reg=$_POST['stu_reg'];
  $stu_age=$_POST['stu_age'];
 $stu_gender=$_POST['stu_gender'];
 $stu_per=$_POST['stu_per'];
 $con=mysqli_connect("localhost","root","","school");
 $sql="INSERT INTO marks
(studentname,Registerno,Gender,Age,Percentage)
VALUES
('$stu_name','$stu_reg','$stu_gender','$stu_age','$stu_per')";
$result=mysqli_query($con,$sql);
if($result)
{echo "Added Successfully";
}
else
{ echo "Not Added";
}
}
?>