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
 background-image:url('nature5.jpg');
 background-repeat:y-repeat;
 background-size:1500px auto;
}

</style>
</head>
<body>

<h1>Choose the Name of the Image</h1>



<img src="apple.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>

<button type="button" class="wrg1" onclick="add1()" id="crt1">1.&nbsp&nbsp&nbsp&nbsp&nbspApple</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspBat</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCat</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspDoll</button><br><br>

<img src="bat.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspApple</button><br><br>
<button type="button" class="wrg2" onclick="add2()" id="crt2">2.&nbsp&nbsp&nbsp&nbsp&nbspBat</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCub</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspDoll</button><br><br>

<img src="cat.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspAnt</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspElephant</button><br><br>
<button type="button" class="wrg3" onclick="add3()" id="crt3">3.&nbsp&nbsp&nbsp&nbsp&nbspCat</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspDuck</button><br><br>

<img src="eleph.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspFish</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspBall</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCat</button><br><br>
<button type="button" class="wrg4" onclick="add4()" id="crt4">4.&nbsp&nbsp&nbsp&nbsp&nbspElephant</button><br><br>

<img src="fish.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspAnt</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspEgg</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCat</button><br><br>
<button type="button" class="wrg5" onclick="add5()" id="crt5">4.&nbsp&nbsp&nbsp&nbsp&nbspFish</button><br><br>

<img src="hen.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspAnt</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspUmbrella</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCat</button><br><br>
<button type="button" class="wrg6" onclick="add6()" id="crt6">4.&nbsp&nbsp&nbsp&nbsp&nbspHen</button><br><br>

<img src="leaf.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspAnt</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspLion</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCat</button><br><br>
<button type="button" class="wrg7" onclick="add7()" id="crt7">4.&nbsp&nbsp&nbsp&nbsp&nbspLeaf</button><br><br>

<img src="monkey.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspAeroplane</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspMan</button><br><br>
<button type="button" class="wrg8" onclick="add8()" id="crt8">3.&nbsp&nbsp&nbsp&nbsp&nbspMonkey</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspDoll</button><br><br>

<img src="ocean.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspNose</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspBall</button><br><br>
<button type="button" class="wrg9" onclick="add9()" id="crt9">3.&nbsp&nbsp&nbsp&nbsp&nbspOcean</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspDuck</button><br><br>

<img src="pig.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspQueen</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspBat</button><br><br>
<button type="button" class="wrg10" onclick="add10()" id="crt10">3.&nbsp&nbsp&nbsp&nbsp&nbspPig</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspDaughter</button><br><br>

<img src="lion.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspSnake</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspEgg</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCub</button><br><br>
<button type="button" class="wrg11" onclick="add11()" id="crt11">4.&nbsp&nbsp&nbsp&nbsp&nbspLion</button><br><br>

<img src="ink.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspTree</button><br><br>
<button type="button" class="wrg12" onclick="add12()" id="crt12">2.&nbsp&nbsp&nbsp&nbsp&nbspInk</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspHen</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspGoat</button><br><br>

<img src="zebra.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg13" onclick="add13()" id="crt13">1.&nbsp&nbsp&nbsp&nbsp&nbspZebra</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspUranus</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCat</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspInk</button><br><br>


<img src="man.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspAerplane</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspUmbrella</button><br><br>
<button type="button" class="wrg14" onclick="add14()" id="crt14">3.&nbsp&nbsp&nbsp&nbsp&nbspMan</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspJug</button><br><br>

<img src="dog.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspApple</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspUmbrella</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspCub</button><br><br>
<button type="button" class="wrg15" onclick="add15()" id="crt15">4.&nbsp&nbsp&nbsp&nbsp&nbspDog</button><br><br>

<button class="button" onclick="view()">VIEW THE SCORE</button>
<h1 id="score"></h1>

<h1 id="ans" style="display:none">
QUESTION NUMBER AND ANSWERS<br><br>
1.Apple<br><br>
2.Bat<br><br>
3.Cat<br><br>
4.Elephant<br><br>
5.Fish<br><br>
6.Hen<br><br>
7.Leaf<br><br>
8.Monkey<br><br>
9.Ocean<br><br>
10.Pig<br><br>
11.Lion<br><br>
12.Ink<br><br>
13.Zebra<br><br>
14.Man<br><br>
15.Dog<br><br>
</h1>

</body>
</html>
