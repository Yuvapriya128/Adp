<?php
 $var="Hello Everyone";
 echo $var;
  echo"<br>";
 $marks=100;
  echo"<br>";
 function stu(){
 $sus=20;
 echo $sus;echo"<br>";
 global $var;
 echo $var;
}
stu();
echo $sus;
echo "<br>";
function fun(){
 static $siv=10;
  $siv+=10;
echo $siv;
echo "<br>";
}
fun();
fun();
fun();
var_dump($var);echo"<br>";
var_dump($marks);
?>
 