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
  <meta charset="UTF-8">
  <title>Change Password</title>
  <link href="pchangepassword.css" type="text/css" rel="stylesheet">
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
    function mismatch()
	 {
	  var p1=document.getElementById("np").value;
	  var p2=document.getElementById("cp").value;
	   if(p1!=p2)
	    {
		  document.getElementById("mismatch").innerHTML = "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp password is mismatch!";
		  return false;
		}
	   else
	    {
		  return true;
		}
	 }
   function logout()
   {
	   window.location.href= "plogout.php";
   }
   window.onload = function()
   {
	   var button = document.getElementById("changepassword");
	   button.classList.add("active");
   };
  </script> 
 </head>
<body style="background-color: #d9d9d9"; >
  <div style="height: 660px; background-color: white;" >
   <div class="form">
    <form action="pschangingpassword.php" onsubmit="return mismatch()" method="POST" enctype="multipart/form-data">
     <fieldset>
	  <br><label for="username">Username</label>
	  <input type="text" id="username" name="username" required placeholder="Enter user name"></input>
	  <br><br><br><label for="op">Old password</label>
	  <input type="password" id="op" name="op" required placeholder="Old Password"></input>
	  <br><br><br><label for="np">New password</label>
	  <input type="password" id="np" name="np" required placeholder="New Password"></input>
	  <div id="mismatch"></div>
	  <br><label for="cp">Confirm password</label>
	  <input type="password" id="cp" name="cp" required placeholder="Confirm Password"></input>
	  <br><br><br>
	  <div class="submit" ><input type="submit" class="sub" align="center" value="Change Password" ></input></div>
	 </fieldset>
	</form>
   </div>
  <br><br><br><br><br><br><br><br><br><br>
  <div class="header" id="myHeader" >
   <div class="sname" ><span >&nbspHi...<?php echo $_SESSION["username"];?> !!</span></div>
   <a href="pschangepassword.php" ><button class="cp" id="changepassword" >Change Password</button></a>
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
 </script>
 </div>
 </body>
</html>