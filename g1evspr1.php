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
#ans1,#ans2,#ans3,#ans4,#ans5,#ans6,#ans7,#ans8,#ans8,#ans9,#ans10,#ans11,#ans12,#ans13,#ans14,#ans15{diaplay:none;}
</style>
</head>
<body>

<h1 style="color:black">PARTS OF A BODY</h1>



<img src="head.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>

<button type="button" class="wrg1" onclick="add1()" id="crt1">a.&nbsp&nbsp&nbsp&nbsp&nbspHead</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspHair</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspKnee</button><br><br>


<img src="hair.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspHead</button><br><br>
<button type="button" class="wrg2" onclick="add2()" id="crt2">b.&nbsp&nbsp&nbsp&nbsp&nbspHair</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspFace</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>

<img src="mouth.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspHand</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspHead</button><br><br>
<button type="button" class="wrg3" onclick="add3()" id="crt3" >c.&nbsp&nbsp&nbsp&nbsp&nbspMouth</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspTeeth</button><br><br>

<img src="nose.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspFace</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspTeeth</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspMouth</button><br><br>
<button type="button" class="wrg4" onclick="add4()" id="crt4" >d.&nbsp&nbsp&nbsp&nbsp&nbspNose</button><br><br>


<img src="teeth.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspFinger</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspMouth</button><br><br>
<button type="button" class="wrg5" onclick="add5()" id="crt5">d.&nbsp&nbsp&nbsp&nbsp&nbspTeeth</button><br><br>

<img src="ear.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspMouth</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspNose</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspTongue</button><br><br>
<button type="button" class="wrg6" onclick="add6()" id="crt6">d.&nbsp&nbsp&nbsp&nbsp&nbspEar</button><br><br>
<h1 id="ans6">Correct Answer:d.Ear</h1><br><br>

<img src="eye.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspArm</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspNose</button><br><br>
<button type="button" class="wrg7" onclick="add7()" id="crt7" >d.&nbsp&nbsp&nbsp&nbsp&nbspEye</button><br><br>


<img src="face.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspMouth</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspHair</button><br><br>
<button type="button" class="wrg8" onclick="add8()" id="crt8" >c.&nbsp&nbsp&nbsp&nbsp&nbspFace</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspHead</button><br><br>
<h1 id="ans8">Correct Answer:c.Face</h1><br><br>

<img src="cheek.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspFace</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspMouth</button><br><br>
<button type="button" class="wrg9" onclick="add9()" id="crt9">c.&nbsp&nbsp&nbsp&nbsp&nbspCheek</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>

<img src="hand.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspHair</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspArm</button><br><br>
<button type="button" class="wrg10" onclick="add10()" id="crt10">c.&nbsp&nbsp&nbsp&nbsp&nbspHand</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspFace</button><br><br>


<img src="finger.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspFinger</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspMouth</button><br><br>
<button type="button" class="wrg11" onclick="add11()" id="crt11" >d.&nbsp&nbsp&nbsp&nbsp&nbspFinger</button><br><br>


<img src="arm.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspFinger</button><br><br>
<button type="button" class="wrg12" onclick="add12()" id="crt12" >b.&nbsp&nbsp&nbsp&nbsp&nbspArm</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspLips</button><br><br>

<img src="leg.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg13" onclick="add13()" id="crt13" >a.&nbsp&nbsp&nbsp&nbsp&nbspLeg</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspKnee</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspToe</button><br><br>


<img src="foot.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspKnee</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspLeg</button><br><br>
<button type="button" class="wrg14" onclick="add14()" id="crt14" >c.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbspArm</button><br><br>

<img src="knee.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbspArm</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbspFoot</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbspLeg</button><br><br>
<button type="button" class="wrg15" onclick="add15()" id="crt15" >d.&nbsp&nbsp&nbsp&nbsp&nbspKnee</button><br><br>

<button class="button" onclick="view()">VIEW THE SCORE</button>
<h1 id="score" ></h1>
<h1 id="ans" style="display:none;">
QUESTION NUMBER AND ANSWERS<br><br>
1.Head<br><br>
2.Hair<br><br>

3.Mouth<br><br>
4.Nose<br><br>
5.Teeth<br><br>
6.Ear<br><br>
7.Eye<br><br>
8.Face<br><br>
9.Cheek<br><br>
10.Hand<br><br>
11.Finger<br><br>
12.Arm<br><br>
13.Leg<br><br>
14.Foot<br><br>
15.Knee<br><br>
</h1>




</body>
</html>
