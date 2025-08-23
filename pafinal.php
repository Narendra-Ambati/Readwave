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
  <title>final page</title>
  <script>
       window.onload = function() 
	    {
            const buttonId = localStorage.getItem('buttontoclick');
            if (buttonId) 
			{
                const frame = document.getElementById('branchbtns');
                const frameDocument = frame.contentDocument || frame.contentWindow.document;
                const button = frameDocument.getElementById(buttonId);
                if (button) 
				{
                    button.click();
                }
                localStorage.removeItem('buttontoclick');
            }
        }
  </script>
   <frameset border="1" rows="267,*" bordercolor="black" >
   <frame src="patopframe.php" name="branch" id="branchbtns">
   <frameset border="1" cols="165,*" bordercolor="black" >
    <frame src="paleftframe.php" name="semesters">
    <frame src="pbranchsession.php" name="replace" style="background-color: #f2f2f2">
   </frameset>
  </frameset>
 </head>
</html>