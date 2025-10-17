<html>
<head>
<title>
Employee Form
</title>
</head>
<body>
<form method="post" action="emp.php">
<h1><center>Employee Details Form</center></h1>
<label style="font-size:20px;">Name</label>
<input type="text" style="width:200px;height:30px" name="name">
<br><br>
<label style="font-size:20px;">Designation</label>
<select style="width:200px;height:30px" name="desig">
<option>Select designation</option>
<option>Manager</option>
<option>SDE</option>
<option>HR</option>
<option>Test Analyser</option>
</select>
<br><br>
<label style="font-size:20px;">Salary</label>
<input type="text" style="width:200px;height:30px" name="salary">
<br><br>
<button type="submit">Submit</button>
</form>
</body>
</html>