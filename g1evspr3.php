<!DOCTYPE html>
<html>
<head>
<link href="st.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="demo.js"></script>
<style>
.responsive {
  width: 20%;
  height: 10%;
  margin-left:600px;
}

body {
 background-image:url('.jpg');
 background-repeat:y-repeat;
 background-size:1500px auto;
}

</style>
</head>
<body>

<h1 style="color:black">CHOOSE THE CORRECT VEGETABLE NAME</h1>



<img src="tomato.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>

<button type="button" class="wrg1" onclick="add1()" id="crt1">a.&nbsp&nbsp&nbsp&nbsp&nbspTomato</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspPotato</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspGarlic</button><br><br>

<img src="Onion.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspCarrot</button><br><br>
<button type="button" class="wrg2" onclick="add2()" id="crt2">b.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspBeetroot</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspCapsicum</button><br><br>

<img src="potato.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspCabbage</button><br><br>
<button type="button" class="wrg3" onclick="add3()" id="crt3">c.&nbsp&nbsp&nbsp&nbsp&nbspPotato</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>

<img src="cauliflower.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspBitterGourd</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspLady's Finger</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspCabbage</button><br><br>
<button type="button" class="wrg4" onclick="add4()" id="crt4">d.&nbsp&nbsp&nbsp&nbsp&nbspCauliflower</button><br><br>

<img src="pumpkin.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspCabbage</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspTomato</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspPotao</button><br><br>
<button type="button" class="wrg5" onclick="add5()" id="crt5">d.&nbsp&nbsp&nbsp&nbsp&nbspPumpkin</button><br><br>

<img src="bottle gourd.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspPeas</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspBeetroot</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspCarrot</button><br><br>
<button type="button" class="wrg6" onclick="add6()" id="crt6">d.&nbsp&nbsp&nbsp&nbsp&nbspBottle Gourd</button><br><br>

<img src="Cabbage.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspTomato</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspCorn</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>
<button type="button" class="wrg7" onclick="add7()" id="crt7">d.&nbsp&nbsp&nbsp&nbsp&nbspCabbage</button><br><br>

<img src="carrot.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspPeas</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspBeetroot</button><br><br>
<button type="button" class="wrg8" onclick="add8()" id="crt8">c.&nbsp&nbsp&nbsp&nbsp&nbspCarrot</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspBrinjal</button><br><br>

<img src="radish.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspBrocoli</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspBrinjal</button><br><br>
<button type="button" class="wrg9" onclick="add9()" id="crt9">c.&nbsp&nbsp&nbsp&nbsp&nbspRadish</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspSpinach</button><br><br>

<img src="brocoli.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspRadish</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspBrinjal</button><br><br>
<button type="button" class="wrg10" onclick="add10()" id="crt10">c.&nbsp&nbsp&nbsp&nbsp&nbspBrocoli</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspSpinach</button><br><br>

<img src="brinjal.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspBrocoli</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspPeas</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspCorn</button><br><br>
<button type="button" class="wrg11" onclick="add11()" id="crt11">d.&nbsp&nbsp&nbsp&nbsp&nbspBrinjal</button><br><br>

<img src="spinach.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspCarrot</button><br><br>
<button type="button" class="wrg12" onclick="add12()" id="crt12">b.&nbsp&nbsp&nbsp&nbsp&nbspSpinach</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspPeas</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspBeetroot</button><br><br>

<img src="capsicum.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg13" onclick="add13()" id="crt13">1.&nbsp&nbsp&nbsp&nbsp&nbspCapsicum</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspBitterGourd</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspBrinjal</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>


<img src="peas.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspBitterGourd</button><br><br>
<button type="button" class="wrg14" onclick="add14()" id="crt14">c.&nbsp&nbsp&nbsp&nbsp&nbspPeas</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspTomato</button><br><br>

<img src="corn.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspTomato</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspOnion</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspLemon</button><br><br>
<button type="button" class="wrg15" onclick="add15()" id="crt15">d.&nbsp&nbsp&nbsp&nbsp&nbspCorn</button><br><br>


<button class="button" onclick="view()">VIEW THE SCORE</button>
<h1 id="score" ></h1>
<h1 id="ans" style="display:none;">
QUESTION NUMBER AND ANSWERS<br><br>
1.Tomato<br><br>
2.Onion<br><br>

3.Potato<br><br>
4.Cauliflower<br><br>
5.Pumpkin<br><br>
6.Bottle Gourd<br><br>
7.Cabbage<br><br>
8.Carrot<br><br>
9.Radish<br><br>
10.Brocoli<br><br>
11.Brinjal<br><br>
12.Spinach<br><br>
13.Capsicum<br><br>
14.Peas<br><br>
15.Corn<br><br>
</h1>
</body>
</html>
