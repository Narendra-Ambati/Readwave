<?php
 session_start();
 if(!isset($_SESSION["username"]))
 {
	 header("Location: index.php");
	 exit();
 }
?>
<!DOCTYPE html>
<html>
 <head>
  <title>home page</title>
  <link href="pshome.css" type="text/css" rel="stylesheet">
  <script src="jquery.js">
  </script>
  <script>
   $(document).ready(function()
    {
	 $("#topbg").hide();
	 $(window).scroll(function()
	 {
	  if(window.scrollY > 0)
	  {
	   $("#topbg").show();
	  }
	  else
	  {
	   $("#topbg").hide();
	  }
     });	  
	});
   function logout()
   {
	   window.location.href= "plogout.php";
   }
   window.onload = function()
   {
	   var button = document.getElementById("home");
	   button.classList.add("active");
   };   
  </script> 
 </head>
 <body style="background-color: #d9d9d9"; >
  <div style="height: 1550px; background-color: white;" >
  <div class="bgbranch" >
   <img src="bg3.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="branch" >
   <img src="branch.jpg" height="250" width="3000" class="fg"/>
  <div class="bclick" >
   <h1>Branch</h1>
   <a href="psbranch.php" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgprofile" >
   <img src="bg3.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="profile" >
   <img src="profile.jpg" height="250" width="3000" class="fg" />
  <div class="pclick" >
   <h1>Profile</h1>
   <a href="psprofile.php" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgfeedback" >
   <img src="bg3.jpg" width="3000" height="270" class="bg" />
   </div>
  <div class="feedback" >
   <img src="Feedback.jpg" height="250" width="3000" class="fg" />
  <div class="fclick" >
   <h1>Feedback</h1>
   <a href="pfeedback.php" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgaboutus" >
   <img src="bg3.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="aboutus" >
   <img src="Aboutus.jpg" height="250" width="3000" class="fg" />
  <div class="aclick" >
   <h1>About us</h1>
   <a href="paboutus.php" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="thanks" >
   <img src="thanks.png" height="80" />
  </div>
  <hr class="hr1">
  <hr class="hr2">
  <hr class="hr3">
  <hr class="hr5">
  <br><br><br><br><br><br><br><br><br><br>
  <div class="header" id="myHeader" >
   <div class="sname" ><span >&nbspHi...<?php echo $_SESSION["username"];?> !!</span></div>
   <a href="pschangepassword.php" ><button class="cp">Change Password</button></a>
   <div></div>
   <button class="lo" onclick="logout()" >Log Out</button>
  </div>  
  <div class="homeimg">
   <img src="homeimg.jpg" width="3000" height="256" class="homebg" />
  </div>
  <div class="topbg" id="topbg" ></div>  
  <div class="readwave">
   <img src="Readwave.png" width="260" height="80"/>
  </div>
  <div class="buttons">
   <a href="pshome.php" class="home" ><button class="butt" id="home" >Home</button></a>
   <a href="psbranch.php" class="btn"><button class="butt">Branch</button></a>
   <a href="psprofile.php" class="btn"><button class="butt">Profile</button></a>
   <a href="pfeedback.php" class="btn"><button class="butt">Feedback</button></a>
   <a href="paboutus.php" ><button class="butt" id="aboutus" >About us</button></a>
  </div>
 <script>
   window.onscroll = function() {myFunction()};
   var header = document.getElementById("myHeader");
   var sticky = header.offsetTop;
   function myFunction() 
   {
    if (window.pageYOffset > sticky) 
    {
     header.classList.add("sticky");
    } 
    else 
    {
     header.classList.remove("sticky");
    }
   }
 </script>
 </div>
 </body>
</html>