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
  <title>About us</title>
  <link href="paboutus.css" type="text/css" rel="stylesheet">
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
	   var button = document.getElementById("aboutus");
	   button.classList.add("active");
   };   
  </script> 
 </head>
 <body style="background-color: #d9d9d9"; >
  <div style="height: 1470px; background-color: white;" >
  <div class="bgpurpose" style="border: solid 1px lightgray;">
   <img src="abtbg.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="purpose" >
   <br><br><u><h1 align="center" >Purpose</h1></u>
   <h3 align="center" >To create a platform where students can refer the Ebooks, with features like Reading and Downloading Ebooks and also providing previous Quetion Papers.</h3>
  </div>
  <div class="bgcontact" style="border: solid 1px lightgray;" >
   <img src="abtbg.jpg" width="3000" height="270" class="bg" />
  </div>
  <div class="contact" >
   <br><br><br><u><h1 align="center" >Contact Us For Any Issues</h1></u>
   <h3 align="center" >MAIL ID :-<a href="mailto:ebookproject002@gmail.com" >ebookproject002@gmail.com</a></h3></center>
  </div>
  <div class="bgabtus" style="border: solid 1px lightgray;" >
   <img src="abtbg.jpg" width="3000" height="455" class="bg" />
  </div>
   <button class="move" onclick="preimage()" style="position: absolute; top: 1300px; left: 0px;" >&lt</button>
   <button class="move" id="click" onclick="nextimage()" style="position: absolute; top: 1300px; right: 0px;" >&gt</button>
  <div class="abtus" >
  <div id="us" >
   <div id="image">
     <img class="image" id="images" src="22243-CM-001.jpg" alt="Narendra" width="370" height="410" >
   </div>
   <div id="details" >
    <h1 id="name" >A. Narendra Pavan</h1>
	<h2 id="pin" >22243-CM-001</h2>
   </div>
  </div>
  </div>
  <div class="thanks" >
   <img src="thanks.png" height="80" />
  </div>
  <hr class="hr1">
  <hr class="hr2">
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
   <a href="pshome.php" class="home" ><button class="butt" >Home</button></a>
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
    const images = [
      {
        url: "22243-CM-001.jpg",
        name: "A. Narendra Pavan",
        pin: "22243-CM-001"
      },
      {
        url: "22243-CM-009.jpg",
        name: "B. Kranthi Kumar",
        pin: "22243-CM-009"
      },
      
    ];
    let currentIndex = 0;
    function preimage() {
      currentIndex = (currentIndex > 0) ? currentIndex - 1 : images.length - 1;
      updateContent();
    }
    function nextimage() {
      currentIndex = (currentIndex < images.length - 1) ? currentIndex + 1 : 0;
      updateContent();
    }
    function updateContent() {
      document.getElementById("images").src = images[currentIndex].url;
	  document.getElementById("images").alt = images[currentIndex].name;
      document.getElementById("name").textContent = images[currentIndex].name;
      document.getElementById("pin").textContent = images[currentIndex].pin;
    }
	var time=setInterval(clk,4000);
	function clk()
	{
		var button=document.getElementById("click");
		button.click();
	}
 </script>
 </div>
 </body>
</html>