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
 background-image:url('space1.jpg');
 background-repeat:y-repeat;
 background-size:1500px auto;
}

</style>
</head>
<body>

<h1 style="color:white">COUNT THE NUMBERS</h1>



<img src="3.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>

<button type="button" class="wrg1" onclick="add1()" id="crt1">a.&nbsp&nbsp&nbsp&nbsp&nbsp3</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp4</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp5</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp6</button><br><br>

<img src="6.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp7</button><br><br>
<button type="button" class="wrg2" onclick="add2()" id="crt2">b.&nbsp&nbsp&nbsp&nbsp&nbsp6</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp5</button><br><br>
<button type="button" class="wrg2"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp4</button><br><br>

<img src="12.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp16</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp13</button><br><br>
<button type="button" class="wrg3" onclick="add3()" id="crt3">c.&nbsp&nbsp&nbsp&nbsp&nbsp12</button><br><br>
<button type="button" class="wrg3"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp8</button><br><br>

<img src="20.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp41</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp33</button><br><br>
<button type="button" class="wrg4"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp21</button><br><br>
<button type="button" class="wrg4" onclick="add4()" id="crt4">d.&nbsp&nbsp&nbsp&nbsp&nbsp20</button><br><br>

<img src="13.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp40</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp20</button><br><br>
<button type="button" class="wrg5"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp10</button><br><br>
<button type="button" class="wrg5" onclick="add5()" id="crt5">d.&nbsp&nbsp&nbsp&nbsp&nbsp13</button><br><br>

<img src="35.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp41</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp37</button><br><br>
<button type="button" class="wrg6"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp36</button><br><br>
<button type="button" class="wrg6" onclick="add6()" id="crt6">d.&nbsp&nbsp&nbsp&nbsp&nbsp35</button><br><br>

<img src="26.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp49</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp35</button><br><br>
<button type="button" class="wrg7"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp20</button><br><br>
<button type="button" class="wrg7" onclick="add7()" id="crt7">d.&nbsp&nbsp&nbsp&nbsp&nbsp26</button><br><br>

<img src="5.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp2</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp4</button><br><br>
<button type="button" class="wrg8" onclick="add8()" id="crt8">c.&nbsp&nbsp&nbsp&nbsp&nbsp5</button><br><br>
<button type="button" class="wrg8"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp1</button><br><br>

<img src="7.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp10</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp8</button><br><br>
<button type="button" class="wrg9" onclick="add9()" id="crt9">c.&nbsp&nbsp&nbsp&nbsp&nbsp7</button><br><br>
<button type="button" class="wrg9"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp11</button><br><br>

<img src="14.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp23</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp20</button><br><br>
<button type="button" class="wrg10" onclick="add10()" id="crt10">c.&nbsp&nbsp&nbsp&nbsp&nbsp17</button><br><br>
<button type="button" class="wrg10"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp25</button><br><br>

<img src="8.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp20</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp9</button><br><br>
<button type="button" class="wrg11"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp10</button><br><br>
<button type="button" class="wrg11" onclick="add11()" id="crt11">d.&nbsp&nbsp&nbsp&nbsp&nbsp8</button><br><br>

<img src="10.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp12</button><br><br>
<button type="button" class="wrg12" onclick="add12()" id="crt12">b.&nbsp&nbsp&nbsp&nbsp&nbsp10</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp13</button><br><br>
<button type="button" class="wrg12"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp17</button><br><br>

<img src="cow.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg13" onclick="add13()" id="crt13">1.&nbsp&nbsp&nbsp&nbsp&nbsp9</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbsp16</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbsp40</button><br><br>
<button type="button" class="wrg13"onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbsp30</button><br><br>


<img src="duck.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp22</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp27</button><br><br>
<button type="button" class="wrg14" onclick="add14()" id="crt14">c.&nbsp&nbsp&nbsp&nbsp&nbsp8</button><br><br>
<button type="button" class="wrg14"onclick="this.style.backgroundColor='#ff5c5c'">d.&nbsp&nbsp&nbsp&nbsp&nbsp23</button><br><br>

<img src="cat.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">a.&nbsp&nbsp&nbsp&nbsp&nbsp9</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">b.&nbsp&nbsp&nbsp&nbsp&nbsp7</button><br><br>
<button type="button" class="wrg15"onclick="this.style.backgroundColor='#ff5c5c'">c.&nbsp&nbsp&nbsp&nbsp&nbsp5</button><br><br>
<button type="button" class="wrg15" onclick="add15()" id="crt15">d.&nbsp&nbsp&nbsp&nbsp&nbsp1</button><br><br>

<button class="button" onclick="view()">VIEW THE SCORE</button>
<h1 id="score" style="color:white"></h1>

<h1 id="ans" style="display:none;color:white">
QUESTION NUMBER AND ANSWERS<br><br>
1.3<br><br>
2.6<br><br>
3.12<br><br>
4.20<br><br>
5.13<br><br>
6.35<br><br>
7.26<br><br>
8.5<br><br>
9.7<br><br>
10.17<br><br>
11.8<br><br>
12.10<br><br>
13.9<br><br>
14.8<br><br>
15.1<br><br>
</h1>




</body>
</html>
