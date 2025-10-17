<!DOCTYPE html>
<html>
<head>
<script src="demo.js"></script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<style>


body {
 background-image:url('.jpg');
 background-repeat:y-repeat;
 background-size:1500px auto;
}
.wrg1,.wrg2,.wrg3,.wrg4,.wrg5,.wrg6,.wrg7,.wrg8,.wrg9,.wrg10{margin-left:300px;margin-top:30px;}

.button{width: 50%;
  padding: 12px;
  border: 4px solid black;
  border-radius: 4px;
  resize: vertical;
  font-size:30px;
  margin-left:350px;
  background-color:white;}

.button {
  padding: 15px 25px;
  font-size: 24px;
  text-align: center;
  cursor: pointer;
  outline: none;
  color: #fff;
  background-color: #04AA6D;
  border: none;
  border-radius: 15px;
  box-shadow: 0 9px #999;
}

.button:hover {background-color: #3e8e41}

.button:active {
  background-color: #3e8e41;
  box-shadow: 0 5px #666;
  transform: translateY(4px);
}

</style>
</head>
<body>

<h1 style="color:black;text-align:center" >CLICK THE CORRECT VEGETABLE </h1>

<div id="timer">Time Remaining: <span id="countdown"></span> seconds</div>
<h1>1.WHICH ONE IS TOMATO?</h1>
<button type="button" class="wrg1" id="crt1" onclick="add1()"><img src="tomato.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg1" onclick="this.style.backgroundColor='#ff5c5c'"><img src="onion.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg1" onclick="this.style.backgroundColor='#ff5c5c'"><img src="potato.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg1" onclick="this.style.backgroundColor='#ff5c5c'"><img src="peas.jpg" alt="Nature" class="responsive" width="200" height="200"></button><br><br>


<h1>2.WHICH ONE IS ONION?</h1>
<button type="button" class="wrg2" onclick="this.style.backgroundColor='#ff5c5c'"><img src="tomato.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg2" onclick="this.style.backgroundColor='#ff5c5c'"><img src="peas.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg2" onclick="this.style.backgroundColor='#ff5c5c'"><img src="Corn.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg2" id="crt2"  onclick="add2()"><img src="Onion.jpg" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>3.WHICH ONE IS CABBAGE?</h1>
<button type="button" class="wrg3" onclick="this.style.backgroundColor='#ff5c5c'"><img src="potato.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg3" onclick="this.style.backgroundColor='#ff5c5c'"><img src="onion.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg3" id="crt3"  onclick="add3()"><img src="cabbage.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg3" onclick="this.style.backgroundColor='#ff5c5c'"><img src="bottle gourd.jpg" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>4.WHICH ONE IS CARROT?</h1>
<button type="button" class="wrg4" id="crt4"  onclick="add4()"><img src="carrot.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg4" onclick="this.style.backgroundColor='#ff5c5c'"><img src="beetroot.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg4" onclick="this.style.backgroundColor='#ff5c5c'"><img src="potato.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg4" onclick="this.style.backgroundColor='#ff5c5c'"><img src="brinjal.png" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>5.WHICH ONE IS BROCOLI?</h1>
<button type="button" class="wrg5" id="crt5"  onclick="add5()"><img src="brocoli.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg5" onclick="this.style.backgroundColor='#ff5c5c'"><img src="carrot.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg5" onclick="this.style.backgroundColor='#ff5c5c'"><img src="lady's finger.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg5" onclick="this.style.backgroundColor='#ff5c5c'"><img src="bitter gourd.jpg" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>6.WHICH ONE IS LADY'S FINGER?</h1>
<button type="button" class="wrg6" onclick="this.style.backgroundColor='#ff5c5c'"><img src="potato.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg6" onclick="this.style.backgroundColor='#ff5c5c'"><img src="cabbage.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg6" onclick="this.style.backgroundColor='#ff5c5c'"><img src="onion.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg6" id="crt6"  onclick="add6()"><img src="lady's finger.jpg" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>7.WHICH ONE IS CORN?</h1>
<button type="button" class="wrg7" onclick="this.style.backgroundColor='#ff5c5c'"><img src="tomato.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg7" onclick="this.style.backgroundColor='#ff5c5c'"><img src="peas.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg7" id="crt7"  onclick="add7()"><img src="Corn.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg7" onclick="this.style.backgroundColor='#ff5c5c'"><img src="Onion.jpg" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>8.WHICH ONE IS BRINJAL?</h1>
<button type="button" class="wrg8" onclick="this.style.backgroundColor='#ff5c5c'"><img src="bitter gourd.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg8" id="crt8"  onclick="add8()"><img src="brinjal.png" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg8" onclick="this.style.backgroundColor='#ff5c5c'"><img src="cabbage.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg8" onclick="this.style.backgroundColor='#ff5c5c'"><img src="bottle gourd.jpg" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>9.WHICH ONE IS CAULIFLOWER?</h1>
<button type="button" class="wrg9" onclick="this.style.backgroundColor='#ff5c5c'"><img src="carrot.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg9" onclick="this.style.backgroundColor='#ff5c5c'"><img src="beetroot.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg9" id="crt9" onclick="add9()"><img src="cauliflower.png" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg9" onclick="this.style.backgroundColor='#ff5c5c'"><img src="brinjal.png" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<h1>10.WHICH ONE IS PUMPKIN?</h1>
<button type="button" class="wrg10" onclick="this.style.backgroundColor='#ff5c5c'"><img src="brocoli.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg10" onclick="this.style.backgroundColor='#ff5c5c'"><img src="carrot.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<br><br>
<button type="button" class="wrg10" onclick="this.style.backgroundColor='#ff5c5c'"><img src="lady's finger.jpg" alt="Nature" class="responsive" width="200" height="200"></button>
<button type="button" class="wrg10" id="crt10"  onclick="add10()"><img src="pumpkin.png" alt="Nature" class="responsive" width="200" height="200"></button><br><br>

<button class="button" onclick="view1()">VIEW THE SCORE</button>
<h1 id="score" style="text-align:center"></h1>

<h1 id="ans" style="display:none;">
 ANSWERS<br><br>
1.TOMATO<img src="tomato.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
2.ONION<img src="Onion.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
3.CABBAGE<img src="cabbage.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
4.CARROT<img src="carrot.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
5.BROCOLI<img src="brocoli.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
6.LADY'S FINGER<img src="lady's finger.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
7.CORN<img src="Corn.jpg" alt="Nature" class="responsive" width="200" height="200"><br><br>
8.BRINJAL<img src="brinjal.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
9.CAULIFLOWER<img src="cauliflower.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
10.PUMPKIN<img src="pumpkin.png" alt="Nature" class="responsive" width="200" height="200"><br><br>
</h1>

</body>
</html>