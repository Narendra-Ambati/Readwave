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
  <title>top frame</title>
  <link href="ptopframe.css" type="text/css" rel="stylesheet">
 </head>
 <body>
  <div class="homeimg">
   <img src="homeimg.jpg" width="3000" height="230" class="homebg" />
  </div>
  <div class="header" id="myHeader" >
   <div class="sname" ><span >&nbspHi...<?php echo $_SESSION["username"];?> !!</span></div>
  </div>
  <div class="readwave">
   <img src="Readwave.png" width="260" height="80"/>
  </div>
  <div class="buttons">
   <a href="pshome.php" target="_top" ><button class="butt">Home</button></a>
   <a href="psbranch.php" target="_top" ><button class="butt">Branch</button></a>
   <a href="psprofile.php" target="_top" ><button class="butt">Profile</button></a>
   <a href="pfeedback.php" target="_top" ><button class="butt">Feedback</button></a>
   <a href="paboutus.php" target="_top" ><button class="butt" id="aboutus" >About us</button></a>
  </div>
  </div>
  <div class="form">
  <form action="pbranchsession.php" method="post" target="replace" >
  <div class="branchbutt">
    <button type="submit" onclick="setactive(this)" class="branch" id="DCE" name="branch" value="DCE" >DCE</button>
	<button type="submit" onclick="setactive(this)" class="branch" id="DME" name="branch" value="DME" >DME</button>
	<button type="submit" onclick="setactive(this)" class="branch" id="DEEE" name="branch" value="DEEE" >DEEE</button>
	<button type="submit" onclick="setactive(this)" class="branch" id="DECE" name="branch" value="DECE" >DECE</button>
	<button type="submit" onclick="setactive(this)" class="branch" id="DCME" name="branch" value="DCME" >DCME</button>
  </div>
  </form>
  </div> 
 <script>
    function  setactive(button)
	{
		let buttons = document.querySelectorAll('.branch');
		buttons.forEach(branch => branch.classList.remove('active'));
		button.classList.add('active');
		let sembutt = parent.frames['semesters'].document.querySelectorAll('.sem');
		sembutt.forEach(sem => sem.classList.remove('active'));
	}
 </script>  
 </body>
</html>