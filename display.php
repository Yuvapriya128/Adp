<?php
$con=mysqli_connect("localhost","root","","school");
$sql="SELECT * FROM marks ";
$result=mysqli_query($con,$sql);
$resultcheck=mysqli_num_rows($result);
if($resultcheck>0)
{ while($row=mysqli_fetch_assoc($result))
{ echo $row['studentname'];
  echo $row['Registerno'];
  echo $row['Gender'];
  echo $row['Age'];
  echo $row['Percentage'];echo "<br>";
}}
?>