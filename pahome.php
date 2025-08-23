<?php
 session_start();
 if(!isset($_SESSION["admin"]))
 {
	 header("Location: index.php");
	 exit();
 }
?>
<!DOCTYPE html>
<html>
 <head>
  <title>home page</title>
  <link href="pahome.css" type="text/css" rel="stylesheet">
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
	   window.location.href = "plogout.php";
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
   <img src="branch.jpg" height="250" width="3000" class="fg" />
  <div class="bclick" >
   <h1>Branch</h1>
   <a href="pabranch.php" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgupload" >
   <img src="bg3.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="upload" >
   <img src="upload.jpg" height="250" width="3000" class="fg" />
  <div class="uclick" >
   <h1>Upload</h1>
   <a href="puploadfile.php" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgfeedback" >
   <img src="bg3.jpg" width="3000" height="270" class="bg" />
   </div>
  <div class="feedback" >
   <img src="Feedback.jpg" height="250" width="3000" class="fg" />
  <div class="fclick" >
   <h1>Student Feedbacks</h1>
   <a href="psfeedback.php" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgaboutus" >
   <img src="bg3.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="aboutus" >
   <img src="Aboutus.jpg" height="250" width="3000" class="fg" />
  <div class="aclick" >
   <h1>About us</h1>
   <a href="paaboutus.php" ><h2>Click</h2></a>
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
   <div class="sname" ><span >&nbspHi...<?php echo $_SESSION["admin"];?> !!</span></div>
   <a href="pachangepassword.php" ><button class="cp">Change Password</button></a>
   <div></div>
   <button class="lo" onclick="logout()" >Log Out</button>
  </div>  
  <div class="homeimg">
   <img src="homeimg.jpg" width="3000"  height="256" class="homebg" />
  </div>
  <div class="topbg" id="topbg" ></div>  
  <div class="readwave">
   <img src="Readwave.png" width="260" height="80"/>
  </div>
  <div class="buttons">
   <a href="pahome.php" class="home" ><button class="butt" id="home" >Home</button></a>
   <a href="pabranch.php" class="btn" ><button class="butt">Branch</button></a>
   <a href="puploadfile.php" class="btn" ><button class="butt">Upload</button></a>
   <a href="padmins.php"><button class="butt" >Faculty</button></a>
   <a href="psfeedback.php" class="btn" ><button class="butt">Student Feedbacks</button></a>
   <a href="paaboutus.php" ><button class="butt" id="aboutus" >About us</button></a>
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