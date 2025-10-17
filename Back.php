<!DOCTYPE html>
<html>
<head>
    <title>ENG-BACK</title>
    <style>
        body, html {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
        }

        #video-background {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -1;
        }

               .image-container {
            display: flex;

            justify-content: center;
        } 
          #content {
            text-align: center;
            margin-top: 150px;
            background-color:white;
        }


        /* Additional styles for images */
        .image {
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            cursor: pointer;
            margin:10px;
        }
    </style>
</head>
<body>
    <video id="video-background" loop muted autoplay>
        <source src="documents\back6.mp4" type="video/mp4">
    </video>

    <div id="content">
     <h1>LESSONS</h1>
</div>
        <!-- First row -->
   <a href="backEvs.html">     <img class="image" style="top: 300px; left: 100px;" src="documents\evs.jpg"></a>
  <a href="backenglish.html">    <img class="image" style="top: 300px; left: 400px;" src="documents\english.jpg"></a>
       <a href="backMaths.html"> <img class="image" style="top: 300px; left: 700px;" src="documents\maths.jpg"></a>

</body>
</html>
