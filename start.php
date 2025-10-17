<html>
<head>
<style>
body{background-image:url('start.jpg');background-size:1600px 750px;}

.bu,.bu1 {
  border-radius: 4px;
  background-color: #f4511e;
  border: none;
  color: #FFFFFF;
  text-align: center;
  font-size: 28px;
  padding: 20px;
  width: 200px;
  transition: all 0.5s;
  cursor: pointer;
  margin: 5px;
}

.bu,.bu1 span {
  cursor: pointer;
  display: inline-block;
  position: relative;
  transition: 0.5s;
}

.bu,.bu1 span:after {
  content: '\00bb';
  position: absolute;
  opacity: 0;
  top: 0;
  right: -20px;
  transition: 0.5s;
}

.bu,.bu1:hover span {
  padding-right: 25px;
}

.bu,.bu1:hover span:after {
  opacity: 1;
  right: 0;
}
a{text-decoration:none;color:white;}

</style>
</head>
<body>
<div class="content">
<a href="signup.php"><button type="button" class="bu">Sign Up</buttton></a><br>

<a href="login_form.php"><button type="button" class="bu1">Login</buttton></a></div>
</body>
</html>