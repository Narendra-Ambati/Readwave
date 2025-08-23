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
  <title>Upload</title>
  <link href="puploadfile.css" type="text/css" rel="stylesheet">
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
	   var button = document.getElementById("upload");
	   button.classList.add("active");
   };
  </script> 
 </head>
<body>
   <div class="form">
    <form action="pupload.php" method="POST" enctype="multipart/form-data">
     <fieldset>
	  <br><label for="regulation">Select Regulation</label>
	  <select name="regulation" id="regulation" required > 
	   <option value="" disabled selected >Regulation</option>
	   <option value="C-20">C-20</option>
	   <option value="C-23">C-23</option>
	  </select>
	  <br><br><label for="branch">Select Branch</label>
	  <select name="branch" id="branch" required >
       <option value="" disabled selected >Branch</option>  
	   <option value="DCME">DCME</option>
	   <option value="DECE">DECE</option>
	   <option value="DEEE">DEEE</option>
	   <option value="DME">DME</option>
	   <option value="DCE">DCE</option>
	  </select>	  
	  <br><br><label for="sem">Select Semester</label>
	  <select name="sem" id="sem" required > 
	   <option value="" disabled selected >Semester</option>
	   <option value="1st year">1st year</option>
	   <option value="3rd sem">3rd sem</option>
	   <option value="4th sem">4th sem</option>
	   <option value="5th sem">5th sem</option>
	  </select>
      <br><br><label>Upload Type</label>
	  <select name="type" id="type" required > 
	   <option value="" disabled selected >Type</option>
	   <option value="notes">Notes</option>
	   <option value="questionpaper">Question Papers</option>
	  </select>	  
	  <br><br><label>Course code</label>
	  <input type="text" id="cc" name="cc" required placeholder="Enter Course Code"></input>
	  <br><br><label>Course name</label>
	  <input type="text" id="cn" name="cn" required placeholder="Enter Course Name"></input>
	  <br><br><label>Choose File</label>
	  <input type="file" name="file" id="file" required></input>
	  <br><br><br><div class="submit" ><input type="submit" class="sub" align="center" value="upload" ></input></div>
	 </fieldset>
	</form>
   </div>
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
   <a href="pabranch.php"><button class="butt">Branch</button></a>
   <a href="puploadfile.php"><button class="butt" id="upload" >Upload</button></a>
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
 </script>
</html>