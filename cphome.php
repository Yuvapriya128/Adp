<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

<style>
a{text-decoration:none;}


.a1,.dropdown {

  color: white;
  padding: 16px;
  font-size: 30px;
  border: none;
  float:left;
  width:20%;height:20%;
 padding-left:55px;

}
.overall{width:100%;height:100%;}
#pa{height:50%;width:100%;}
#cen{margin:200px 600px 200px;color:purple;}
.dropdown {
  position: relative;
  display: inline-block;
}

.dropdown-content {
  display: none;
  position: absolute;
  
  min-width: 160px;
  
  z-index: 1;
}

.dropdown-content a {
  color: white;
  padding: 12px 16px;
  text-decoration: none;
  display: block;
}
body{background:url("kids.jpg") no-repeat fixed;background-size:100% 100%}



.dropdown-content a:hover {background-color: violet;}

.dropdown:hover .dropdown-content {display: block;}
.bu{padding:10px 30px;font-size:25px;background-color:white;}
.bu a:hover{background-color:violet;}
.button {
  padding: 15px 25px;
  font-size: 24px;
  text-align: center;
  cursor: pointer;
  outline: none;
  color: white;
  background-color: violet;
  border: none;
  border-radius: 15px;
  box-shadow: 0 9px #999;
}

.button:hover {background-color:pink;}



</style>
</head>
<body >


<div id="overall">
<div class="a1"><button type="button" class="button"><a href="cphome.php" target="_self">HOME</button></a></div>
<div class="a1"><button type="button" class="button"><a href="about.php" target="_self">ABOUT</button></a></div>
<div class="a1"><button type="button" class="button"><a href="contact.php" target="_self">CONTACT</button></a></div>
<div class="dropdown">
  <div class="dropbtn"><button type="button" class="button" ><a href="terms.php" target="_self">TERMS</a></div>
  
</div>

<div id="pa"><a href="start.php" target="_self" ><i style="font-size:200px" class="fa" id="cen" >&#xf144;</i></a></div>
</div>

</body>
</html>

