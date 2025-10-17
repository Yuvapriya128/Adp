<html>
<head>
<link href="st.css" rel="stylesheet">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="demo.js"></script>
<style>
body {
 background-image:url('nature3.jpg');
 background-repeat:y-repeat;
 background-size:1500px auto;
}
</style>
</head>
<body>
<h1>PRACTICE TEST</h1>
<input type="text" value="1.Choose the Letter a"><br><br>
<button type="button" class="wrg1" onclick="add1()" id="crt1">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg1"onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspb</button><br><br>
<button type="button" class="wrg1" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg1" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspd</button><br><br>
<input type="text" value="2.Choose the Letter b"><br><br>
<button type="button" class="wrg2" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg2" onclick="add2()" id="crt2">2.&nbsp&nbsp&nbsp&nbsp&nbspb</button><br><br>
<button type="button" class="wrg2" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg2" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspd</button><br><br>

<input type="text" value="3.Choose the Letter e"><br><br>
<button type="button" class="wrg3" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg3"onclick="add3()" id="crt3">2.&nbsp&nbsp&nbsp&nbsp&nbspe</button><br><br>
<button type="button" class="wrg3" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg3" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspd</button><br><br>

<input type="text" value="4.Choose the Letter f"><br><br>
<button type="button" class="wrg4" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspe</button><br><br>
<button type="button" class="wrg4" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspb</button><br><br>
<button type="button" class="wrg4" onclick="add4()" id="crt4">3.&nbsp&nbsp&nbsp&nbsp&nbspf</button><br><br>
<button type="button" class="wrg4" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspd</button><br><br>

<input type="text" value="5.Choose the Letter g"><br><br>
<button type="button" class="wrg5" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg5" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspe</button><br><br>
<button type="button" class="wrg5" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg5" onclick="add5()" id="crt5">4.&nbsp&nbsp&nbsp&nbsp&nbspg</button><br><br>

<input type="text" value="6.Choose the Letter j"><br><br>
<button type="button" class="wrg6" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg6" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspu</button><br><br>
<button type="button" class="wrg6" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg6" onclick="add6()" id="crt6">4.&nbsp&nbsp&nbsp&nbsp&nbspj</button><br><br>

<input type="text" value="7.Choose the Letter k"><br><br>
<button type="button" class="wrg7" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg7" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspl</button><br><br>
<button type="button" class="wrg7" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg7" onclick="add7()" id="crt7">4.&nbsp&nbsp&nbsp&nbsp&nbspk</button><br><br>

<input type="text" value="8.Choose the Letter l"><br><br>
<button type="button" class="wrg8" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg8" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspm</button><br><br>
<button type="button" class="wrg8" onclick="add8()" id="crt8">3.&nbsp&nbsp&nbsp&nbsp&nbspl</button><br><br>
<button type="button" class="wrg8" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspd</button><br><br>

<input type="text" value="9.Choose the Letter m"><br><br>
<button type="button" class="wrg9" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspn</button><br><br>
<button type="button" class="wrg9" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspb</button><br><br>
<button type="button"class="wrg9" onclick="add9()" id="crt9">3.&nbsp&nbsp&nbsp&nbsp&nbspm</button><br><br>
<button type="button" class="wrg9" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspd</button><br><br>

<input type="text" value="10.Choose the Letter p"><br><br>
<button type="button" class="wrg10" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspq</button><br><br>
<button type="button" class="wrg10" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspb</button><br><br>
<button type="button" class="wrg10" onclick="add10()" id="crt10">3.&nbsp&nbsp&nbsp&nbsp&nbspp</button><br><br>
<button type="button" class="wrg10" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspd</button><br><br>

<input type="text" value="11.Choose the Letter q"><br><br>
<button type="button" class="wrg11" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbsps</button><br><br>
<button type="button" class="wrg11" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspe</button><br><br>
<button type="button" class="wrg11" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg11" onclick="add11()" id="crt11">4.&nbsp&nbsp&nbsp&nbsp&nbspq</button><br><br>

<input type="text" value="12.Choose the Letter r"><br><br>
<button type="button" class="wrg12" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspt</button><br><br>
<button type="button" class="wrg12" onclick="add12()" id="crt12"> 2.&nbsp&nbsp&nbsp&nbsp&nbspr</button><br><br>
<button type="button" class="wrg12" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbsph</button><br><br>
<button type="button" class="wrg12"  onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspg</button><br><br>

<input type="text" value="13.Choose the Letter s"><br><br>
<button type="button" class="wrg13" onclick="add13()" id="crt13">1.&nbsp&nbsp&nbsp&nbsp&nbsps</button><br><br>
<button type="button" class="wrg13" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspu</button><br><br>
<button type="button" class="wrg13" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg13" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspi</button><br><br>


<input type="text" value="14.Choose the Letter v"><br><br>
<button type="button" class="wrg14" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg14" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspu</button><br><br>
<button type="button" class="wrg14" onclick="add14()" id="crt14">3.&nbsp&nbsp&nbsp&nbsp&nbspv</button><br><br>
<button type="button" class="wrg14" onclick="this.style.backgroundColor='#ff5c5c'">4.&nbsp&nbsp&nbsp&nbsp&nbspj</button><br><br>

<input type="text" value="15.Choose the Letter w"><br><br>
<button type="button" class="wrg15" onclick="this.style.backgroundColor='#ff5c5c'">1.&nbsp&nbsp&nbsp&nbsp&nbspa</button><br><br>
<button type="button" class="wrg15" onclick="this.style.backgroundColor='#ff5c5c'">2.&nbsp&nbsp&nbsp&nbsp&nbspu</button><br><br>
<button type="button" class="wrg15" onclick="this.style.backgroundColor='#ff5c5c'">3.&nbsp&nbsp&nbsp&nbsp&nbspc</button><br><br>
<button type="button" class="wrg15" onclick="add15()" id="crt15">4.&nbsp&nbsp&nbsp&nbsp&nbspw</button><br><br>
<button class="button" onclick="view()">VIEW THE SCORE</button>
<h1 id="score"></h1>

<h1 id="ans" style="display:none;color:white">
QUESTION NUMBER AND ANSWERS<br><br>
1.a<br><br>
2.b<br><br>
3.e<br><br>
4.f<br><br>
5.g<br><br>
6.j<br><br>
7.k<br><br>
8.l<br><br>
9.m<br><br>
10.p<br><br>
11.q<br><br>
12.r<br><br>
13.s<br><br>
14.v<br><br>
15.w<br><br>
</h1>



</body>
</html>