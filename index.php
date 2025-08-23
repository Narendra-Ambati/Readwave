<!DOCTYPE html>
 <html> 
  <head>
   <title>login</title>
   <link href="pslogin.css" type="text/css" rel="stylesheet">	
  </head>
  <body>
   <div class="login" >
    <div class="headimg">
     <img src="loginimghead.jpg" height="100"width="1000"/>
    </div>
    <div class="loginimg">
	 <img src="loginimg.jpg" height="130" width="1000" />
	</div>
	<div class="form">
	 <div class="marq">
	  <marquee >Welcome to E-book sharing</marquee>
	 </div>
	 <div class="readwave">
	   <img src="Readwave.png" width="370" height="120"/>
	 </div>
	 <div class="inform">
	  <div class="alogin">
	   <img src="adminlogin.jpg" width="220" height="50" class="alogin" />
	  </div>
	  <div class="slogin">
	   <img src="studentlogin.jpg" width="220" height="50" class="slogin" />
	  </div>
	  <div class="adminform" >
       <form align="left" action="palogin.php" method="post"> 
	    <fieldset>
	     <input name="admin" id="admin" class="input" type="text" autofocus required placeholder="Enter username"></input>
	     <br><br>
	     <input name="apwd" id="apwd" class="input" type="password" required placeholder="Enter password"></input>
	     <br><br>
	     <div align="right"><input id="login" type="image" src="loginbutt.jpg" alt="Submit" ></input></div>
	     <hr>
	    </fieldset>
	   </form>
      </div>
	  <div class="fanimate" >
	  <img src="facultyanimated.png" />
	  </div>
	  <div class="stuform" >
       <form align="left" action="pslogin.php" method="post"> 
	    <fieldset>
	     <input name="user" id="user" class="input" type="text" autofocus required placeholder="Enter username"></input>
	     <br><br>
	     <input name="upwd" id="upwd" class="input" type="password" required placeholder="Enter password"></input>
	     <br><br>
	     <div align="right"><input id="login" type="image" src="loginbutt.jpg" alt="Submit" ></input></div>
	     <hr>
	     <a href="psregpage.php"><h4 align="center">Register</h4></a>
	    </fieldset>
	   </form>
      </div>
	  <div class="sanimate" >
	  <img src="studentanimated.png" />
	  </div>
	</div>
	<div class="contact" ><center><b><u><p style="font-size: 15px;">Contact:-</u><br>Mail Id:- <a href="mailto:ebookproject002@gmail.com" >ebookproject002@gmail.com</a></p></b></center></div>
   </div>
   </div>
  </body>
 </html>