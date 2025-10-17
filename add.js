

function view(){
let a=0,v1,v2,v3,v4,v5,v6,v7,v8,v9,v10,v11,v12,v13,v14,v15;

v1=document.getElementById("a1").value;
v2=document.getElementById("a2").value;
v3=document.getElementById("a3").value;
v4=document.getElementById("a4").value;
v5=document.getElementById("a5").value;
v6=document.getElementById("a6").value;
v7=document.getElementById("a7").value;
v8=document.getElementById("a8").value;
v9=document.getElementById("a9").value;
v10=document.getElementById("a10").value;
v11=document.getElementById("a11").value;
v12=document.getElementById("a12").value;
v13=document.getElementById("a13").value;
v14=document.getElementById("a14").value;
v15=document.getElementById("a15").value;
if(v1==6)
{a++;
}

if(v2==15)
{a++;
}

if(v3==11)
{a++;
}

if(v4==15)
{a++;
}


if(v5==12)
{a++;
}


if(v6==9)
{a++;
}


if(v7==5)
{a++;
}


if(v8==4)
{a++;
}


if(v9==7)
{a++;
}


if(v10==15)
{a++;
}


if(v11==8)
{a++;
}


if(v12==17)
{a++;
}


if(v13==13)
{a++;
}


if(v14==9)
{a++;
}


if(v15==8)
{a++;
}

document.getElementById("score").innerHTML=a+"<b>"+"/"+"15"+"<b>";
document.getElementById("ans").style.display="block";
}

