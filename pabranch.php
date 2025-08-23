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
  <title>branch page</title>
  <link href="psbranch.css" type="text/css" rel="stylesheet">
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
	   var button = document.getElementById("branch");
	   button.classList.add("active");
   };
  </script>
 </head>
 <body style="background-color: #d9d9d9"; >
  <div style="height: 1845px; background-color: white;" >
  <div class="bgcme" >
   <img src="bgm.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="cme" >
   <img src="cme logo.jpg" height="250" width="3000" class="fg" />
  <div class="cmeclick" >
   <h1 >Computer Engineering</h1>
   <a href="pafinal.php" onclick="setbuttontoclick('DCME')" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgece" >
   <img src="bgm.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="ece" >
   <img src="ECE logo.jpg" height="250" width="3000" class="fg" />
  <div class="ececlick" >
   <h1>Electronical Engineering</h1>
   <a href="pafinal.php" onclick="setbuttontoclick('DECE')" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgeee" >
   <img src="bgm.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="eee" >
   <img src="EEE logo.jpg" height="250" width="3000" class="fg" />
  <div class="eeeclick" >
   <h1>Electrical Engineering</h1>
   <a href="pafinal.php" onclick="setbuttontoclick('DEEE')" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgme" >
   <img src="bgm.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="me" >
   <img src="mech logo.jpg" height="250" width="3000" class="fg" />
  <div class="meclick" >
   <h1>Mechanical Engineering</h1>
   <a href="pafinal.php" onclick="setbuttontoclick('DME')" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="bgce" >
   <img src="bgm.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="ce" >
   <img src="civ.jpg" height="250" width="3000" class="fg" />
  <div class="ceclick" >
   <h1>Civil Engineering</h1>
   <a href="pafinal.php" onclick="setbuttontoclick('DCE')" ><h2>Click</h2></a>
  </div>
  </div>
  <div class="thanks" >
   <img src="thanks.png" height="80" />
  </div>
  <hr class="hr1">
  <hr class="hr2">
  <hr class="hr3">
  <hr class="hr4">
  <hr class="hr5">
  <br><br><br><br><br><br><br><br><br><br>
  <div class="header" id="myHeader" >
   <div class="sname" ><span >&nbspHi...<?php echo $_SESSION["admin"];?> !!</span></div>
   <a href="pachangepassword.php" ><button class="cp">Change Password</button></a>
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
   <a href="pahome.php"><button class="butt">Home</button></a>
   <a href="pabranch.php"><button class="butt" id="branch" >Branch</button></a>
   <a href="puploadfile.php"><button class="butt">Upload</button></a>
   <a href="padmins.php"><button class="butt" >Faculty</button></a>
   <a href="psfeedback.php"><button class="butt">Student Feedbacks</button></a>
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
   function setbuttontoclick(buttonid)
   {
	localStorage.setItem('buttontoclick', buttonid);
   }
 </script>
 </body>
 </div>
</html>