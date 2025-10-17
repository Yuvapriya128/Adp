<html>
<head>
<link href="st.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="demo.js"></script>
<style>
body {
 background-image:url('space4.jpg');
 background-repeat:y-repeat;
 background-size:1500px auto;
}
</style>
</head>
<body>
<h1 style="color:white">CHECK THE CORRECT SPELLING</h1>
<input type="text" value="1.Choose the spelling for Number 1 "><br><br>
<button type="button" class="wrg1" onclick="add1()" id="crt1">1.&nbsp&nbsp&nbsp&nbsp&nbspOne</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwo</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspThree</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>

<input type="text" value="2.Choose the spelling for Number 2"><br><br>
<button type="button" class="wrg2" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspOne</button><br><br>
<button type="button" class="wrg2" onclick="add2()" id="crt2">2.&nbsp&nbsp&nbsp&nbsp&nbspTwo</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>

<input type="text" value="3.Choose the spelling for Number 3 "><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>
<button type="button" class="wrg3" onclick="add3()" id="crt3" >3.&nbsp&nbsp&nbsp&nbsp&nbspThree</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspFour</button><br><br>

<input type="text" value="4.Choose the spelling for Number 14"><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSixteen</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspFifteen</button><br><br>
<button type="button" class="wrg4" onclick="add4()" id="crt4">4.&nbsp&nbsp&nbsp&nbsp&nbspFourteen</button><br><br>

<input type="text" value="5.Choose the spelling for Number 16"><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspTwenty</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspOne</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspTwo</button><br><br>
<button type="button" class="wrg5" onclick="add5()" id="crt5">4.&nbsp&nbsp&nbsp&nbsp&nbspSixteen</button><br><br>

<input type="text" value="6.Choose the spelling for Number 7"><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspEight</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspNine</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg6" onclick="add6()" id="crt6">4.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>

<input type="text" value="7.Choose the spelling for Number 10"><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspThirteeen</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspEleven</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspTwelve</button><br><br>
<button type="button" class="wrg7" onclick="add7()" id="crt7">4.&nbsp&nbsp&nbsp&nbsp&nbspTen</button><br><br>

<input type="text" value="8.Choose the spelling for Number 12"><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspOne</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty</button><br><br>
<button type="button" class="wrg8" onclick="add8()" id="crt8">3.&nbsp&nbsp&nbsp&nbsp&nbspTwelve</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspTwo</button><br><br>

<input type="text" value="9.Choose the spelling for Number 6"><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspEight</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>
<button type="button" class="wrg9" onclick="add9()" id="crt9">3.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspTwo</button><br><br>

<input type="text" value="10.Choose the spelling for Number 18"><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspSeventeen</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>
<button type="button" class="wrg10" onclick="add10()" id="crt10">3.&nbsp&nbsp&nbsp&nbsp&nbspEighteen</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspOne</button><br><br>

<input type="text" value="11.Choose the spelling for Number 5"><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspEight</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspNineteen</button><br><br>
<button type="button" class="wrg11" onclick="add11()" id="crt11">4.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>

<input type="text" value="12.Choose the spelling for Number 4"><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>
<button type="button" class="wrg12" onclick="add12()" id="crt12">2.&nbsp&nbsp&nbsp&nbsp&nbspFour</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspEight</button><br><br>

<input type="text" value="13.Choose the spelling for Number 19"><br><br>
<button type="button" class="wrg13" onclick="add13()" id="crt13">1.&nbsp&nbsp&nbsp&nbsp&nbspNineteen</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspNine</button><br><br>


<input type="text" value="14.Choose the spelling for Number 20"><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg14" onclick="add14()" id="crt14">3.&nbsp&nbsp&nbsp&nbsp&nbspTwenty</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspSeventeen</button><br><br>

<input type="text" value="15.Choose the spelling for Number 13"><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>
<button type="button" class="wrg15" onclick="add15()" id="crt15">4.&nbsp&nbsp&nbsp&nbsp&nbspThirteen</button><br><br>

<button class="button" onclick="view()">VIEW THE SCORE</button>
<h1 id="score" style="color:white"></h1>

<h1 id="ans" style="display:none;color:white">
QUESTION NUMBER AND ANSWERS<br><br>
1.One<br><br>
2.Two<br><br>
3.Three<br><br>
4.Fourteen<br><br>
5.Sixteen<br><br>
6.Seven<br><br>
7.Ten<br><br>
8.Twelve<br><br>
9.Six<br><br>
10.Eighteen<br><br>
11.Five<br><br>
12.Four<br><br>
13.Nineteen<br><br>
14.Twenty<br><br>
15.Thirteen<br><br>
</h1>



</body>
</html>