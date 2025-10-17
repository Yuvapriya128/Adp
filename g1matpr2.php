<html>
<head>
<link href="st.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="demo.js"></script>
<style>
body {
 background-image:url('space2.jpg');
 background-repeat:y-repeat;
 background-size:1500px auto;
}
</style>
</head>
<body>
<h1 style="color:white">CHECK THE CORRECT SPELLING</h1>
<input type="text" value="1.Choose the spelling for Number 21 "><br><br>
<button type="button" class="wrg1" onclick="add1()" id="crt1">1.&nbsp&nbsp&nbsp&nbsp&nbspTwenty One</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Two</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspThirty Three</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspForty Five</button><br><br>

<input type="text" value="2.Choose the spelling for Number 22"><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspThirty One</button><br><br>
<button type="button" class="wrg2" onclick="add2()" id="crt2">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Two</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspForty Five</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspThirty Seven</button><br><br>

<input type="text" value="3.Choose the spelling for Number 23 "><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspThirty Six</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbsp Forty Seven</button><br><br>
<button type="button" class="wrg3" onclick="add3()" id="crt3">3.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Three</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Four</button><br><br>

<input type="text" value="4.Choose the spelling for Number 34"><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspThirty Two</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSixteen</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspFifteen</button><br><br>
<button type="button" class="wrg4" onclick="add4()" id="crt4">4.&nbsp&nbsp&nbsp&nbsp&nbspThirty Four</button><br><br>

<input type="text" value="5.Choose the spelling for Number 26"><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspTwenty</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty One</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Two</button><br><br>
<button type="button" class="wrg5" onclick="add5()" id="crt5">4.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Six</button><br><br>

<input type="text" value="6.Choose the spelling for Number 47"><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspEight</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Nine</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspThirty Six</button><br><br>
<button type="button" class="wrg6" onclick="add6()" id="crt6">4.&nbsp&nbsp&nbsp&nbsp&nbspForty Seven</button><br><br>

<input type="text" value="7.Choose the spelling for Number 50"><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspThirteeen</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspEleven</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspTwelve</button><br><br>
<button type="button" class="wrg7" onclick="add7()" id="crt7">4.&nbsp&nbsp&nbsp&nbsp&nbspFifty</button><br><br>

<input type="text" value="8.Choose the spelling for Number 32"><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspOne</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty</button><br><br>
<button type="button" class="wrg8" onclick="add8()" id="crt8">3.&nbsp&nbsp&nbsp&nbsp&nbspThirty Two</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspTwo</button><br><br>

<input type="text" value="9.Choose the spelling for Number 36"><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspEight</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>
<button type="button" class="wrg9" onclick="add9()" id="crt9">3.&nbsp&nbsp&nbsp&nbsp&nbspThirty Six</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspTwo</button><br><br>

<input type="text" value="10.Choose the spelling for Number 48"><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspSeventeen</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Seven</button><br><br>
<button type="button" class="wrg10" onclick="add10()" id="crt10">3.&nbsp&nbsp&nbsp&nbsp&nbspForty Eight</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspOne</button><br><br>

<input type="text" value="11.Choose the spelling for Number 35"><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspEight</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspForty Six</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspNineteen</button><br><br>
<button type="button" class="wrg11" onclick="add11()" id="crt11">4.&nbsp&nbsp&nbsp&nbsp&nbspThirty Five</button><br><br>

<input type="text" value="12.Choose the spelling for Number 24"><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspForty Five</button><br><br>
<button type="button" class="wrg12" onclick="add12()" id="crt12">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Four</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Six</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspThirty Eight</button><br><br>

<input type="text" value="13.Choose the spelling for Number 49"><br><br>
<button type="button" class="wrg13" onclick="add13()" id="crt13">1.&nbsp&nbsp&nbsp&nbsp&nbspForty Nine</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspThirty Six</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Seven</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspThirty Nine</button><br><br>


<input type="text" value="14.Choose the spelling for Number 30"><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspSeven</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspTwenty Six</button><br><br>
<button type="button" class="wrg14" onclick="add14()" id="crt14">3.&nbsp&nbsp&nbsp&nbsp&nbspThirty</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspSeventeen</button><br><br>

<input type="text" value="15.Choose the spelling for Number 43"><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspFive</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspSix</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspForty Seven</button><br><br>
<button type="button" class="wrg15" onclick="add15()" id="crt15">4.&nbsp&nbsp&nbsp&nbsp&nbspFortyThree</button><br><br>

<button class="button" onclick="view()">VIEW THE SCORE</button>
<h1 id="score" style="color:white"></h1>

<h1 id="ans" style="display:none;color:white">
QUESTION NUMBER AND ANSWERS<br><br>
1.Twenty One<br><br>
2.Twenty Two<br><br>
3.Twenty Three<br><br>
4.Thirty Four<br><br>
5.Twenty Six<br><br>
6.Forty Seven<br><br>
7.Fifty<br><br>
8.Thirty Two<br><br>
9.Thirty Six<br><br>
10.Forty Eight<br><br>
11.Thirty Five<br><br>
12.Twenty Four<br><br>
13.Forty Nine<br><br>
14.Thirty<br><br>
15.Forty Three<br><br>
</h1>

</body>
</html>