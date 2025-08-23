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
  <title>Feed back</title>
  <link href="pfeedback.css" type="text/css" rel="stylesheet">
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
   function check()
   {
	   var username = "<?php echo $_SESSION["username"];?>";
	   var user = document.getElementById("user").value;
	   if(username!=user)
	    {
		  document.getElementById("mismatch").innerHTML = "Fullname is mismatch!";
		  return false;
		}
	   else
	    {
		  return true;
		}
	}
   window.onload = function()
   {
	   var button = document.getElementById("feedback");
	   button.classList.add("active");
   };
  </script> 
 </head>
<body style="background-color: #d9d9d9"; >
  <div style="height: 900px; background-color: white;" >
  <div class="feed">
    <form action="pinsertfeedback.php" onsubmit="return check()" method="post">
     <h3>Fullname</h3>
     <input type="text" name="name" id="user" required placeholder="Username" />
	 <div id="mismatch"></div>
	 <h3>Email</h3>
	 <input type="mail" name="mail" required placeholder="Email" />
	 <h3>Pin Number</h3>
	 <input type="text" name="rno" required placeholder="Pin Number" />
	 <h3>Feed Back</h3>
	 <textarea id="fb" maxlength="250" name="feedback" required placeholder="Feedback" ></textarea><br><br>
	 <button type="submit" class="su">submit</button>
	 </form>
   </div>
  <div class="thanks" >
   <img src="thanks.png" height="80" />
  </div>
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
   <a href="pshome.php"><button class="butt">Home</button></a>
   <a href="psbranch.php"><button class="butt">Branch</button></a>
   <a href="psprofile.php"><button class="butt">Profile</button></a>
   <a href="pfeedback.php"><button class="butt" id="feedback" >Feedback</button></a>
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