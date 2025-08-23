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
  <meta charset="UTF-8">
  <title>add Faculty</title>
  <link href="paddadmin.css" type="text/css" rel="stylesheet">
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
	   var button = document.getElementById("addadmin");
	   button.classList.add("active");
   };
  </script> 
 </head>
<body>
   <?php
   if($_SESSION["designation"] == "PRINCIPAL")
   {
   ?>
   <div class="form">
    <form action="paddingadmins.php" method="POST" enctype="multipart/form-data">
     <fieldset>
	  <br><label for="name">Fullname</label>
	  <input type="text" id="fullname" name="fullname" required placeholder="Enter Full name"></input>
	  <br><br><label for="username">Username</label>
	  <input type="text" id="username" name="username" required placeholder="Enter Username"></input>
	  <br><br><label for="username">Designation</label>
	  <select name="designation" required >
	   <option value="" disabled selected >Designation</option>
	   <option value="HOD" >HOD</option>
	   <option value="FACULTY" >FACULTY</option>
	  </select>
	  <br><br><label for="branch">Branch</label>
	  <select name="branch" id="branch" required >
       <option value="" disabled selected >Branch</option>  
	   <option value="DCME">DCME</option>
	   <option value="DECE">DECE</option>
	   <option value="DEEE">DEEE</option>
	   <option value="DME">DME</option>
	   <option value="DCE">DCE</option>
	  </select>
	  <br><br><label for="mail">Mail ID</label>
	  <input type="text" id="mail" name="mail" required placeholder="Enter Email Id"></input>
	  <br><br><label for="phn">Mobile No.</label>
	  <input type="text" id="phn" name="phn" required placeholder="Enter Mobile Number"></input>
	  <br><br>
	  <div class="submit" ><input type="submit" class="sub" align="center" value="Add Admin" ></input></div>
	 </fieldset>
	</form>
   </div>
   <?php
   }
   elseif($_SESSION["designation"] == "HOD")
   {
   ?>
   <div class="form">
    <form action="paddingadmins.php" method="POST" enctype="multipart/form-data">
     <fieldset>
	  <br><label for="name">Fullname</label>
	  <input type="text" id="fullname" name="fullname" required placeholder="Enter Full name"></input>
	  <br><br><label for="username">Username</label>
	  <input type="text" id="username" name="username" required placeholder="Enter Username"></input>
	  <br><br><label for="username">Designation</label>
	  <select name="designation" required >
	   <option value="" disabled selected >Designation</option>
	   <option value="FACULTY" >FACULTY</option>
	  </select>
	  <br><br><label for="branch">Branch</label>
	  <select name="branch" id="branch" required >
       <option value="" disabled selected >Branch</option>  
	   <option value="DCME" <?php if($_SESSION["branch"] != "DCME"){ echo 'disabled'; } ?>>DCME</option>
	   <option value="DECE" <?php if($_SESSION["branch"] != "DECE"){ echo 'disabled'; } ?>>DECE</option>
	   <option value="DEEE" <?php if($_SESSION["branch"] != "DEEE"){ echo 'disabled'; } ?>>DEEE</option>
	   <option value="DME" <?php if($_SESSION["branch"] != "DME"){ echo 'disabled'; } ?>>DME</option>
	   <option value="DCE" <?php if($_SESSION["branch"] != "DCE"){ echo 'disabled'; } ?>>DCE</option>
	  </select>
	  <br><br><label for="mail">Mail ID</label>
	  <input type="text" id="mail" name="mail" required placeholder="Enter Email Id"></input>
	  <br><br><label for="phn">Mobile No.</label>
	  <input type="text" id="phn" name="phn" required placeholder="Enter Mobile Number"></input>
	  <br><br>
	  <div class="submit" ><input type="submit" class="sub" align="center" value="Add Admin" ></input></div>
	 </fieldset>
	</form>
   </div>
   <?php
   }
   ?>
  <br><br><br><br><br><br><br><br><br><br>
  <div class="header" id="myHeader" >
   <div class="sname" ><span >&nbspHi...<?php echo $_SESSION["admin"];?> !!</span></div>
   <a href="pachangepassword.php" ><button class="cp">Change Password</button></a>
   <div></div>
   <button class="lo" onclick="logout()" >Log Out</button>
  </div>
  <div class="homeimg">
   <img src="homeimg.jpg" width="3000" height="254" class="homebg" />
  </div>
  <div class="topbg" id="topbg" ></div>
  <div class="readwave">
   <img src="Readwave.png" width="260" height="80"/>
  </div>
  <div class="buttons">
   <a href="pahome.php"><button class="butt">Home</button></a>
   <a href="pabranch.php"><button class="butt">Branch</button></a>
   <a href="puploadfile.php"><button class="butt" >Upload</button></a>
   <a href="padmins.php"><button class="butt" id="addadmin" >Faculty</button></a>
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
 </script>
 </body>
</html>