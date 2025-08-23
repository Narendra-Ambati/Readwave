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
  <title>leftframe</title>
  <link href="pleftframe.css" type="text/css" rel="stylesheet">
 </head>
 <body style="background-color: lightgray">
 <div class="form">
 <form action="pasemsession.php" method="post" target="replace" >
  <div class="sembutt">
   <u><h2 align="center" style="height: 20px; padding-right: 13px;" >Semesters</h2></u>
   <button type="submit" onclick="setactive(this)" class="sem" id="sem" name="sem" value="1st year" >1st year</button>
   <button type="submit" onclick="setactive(this)" class="sem" id="sem" name="sem" value="3rd sem" >3rd sem</button>
   <button type="submit" onclick="setactive(this)" class="sem" id="sem" name="sem" value="4th sem" >4th sem</button>
   <button type="submit" onclick="setactive(this)" class="sem" id="last" name="sem" value="5th sem" >5th sem</button>
  </div>
 </form>  
 </div> 
 <script>
    function  setactive(button)
	{
		let buttons = document.querySelectorAll('.sem');
		buttons.forEach(sem => sem.classList.remove('active'));
		button.classList.add('active');
	}
 </script>
 </body>
</html>