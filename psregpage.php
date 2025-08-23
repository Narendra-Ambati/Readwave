<!DOCTYPE html>
 <html>
  <head>
   <title>registration form</title>
   <link href="psreg.css" type="text/css" rel="stylesheet">
   <script>
    function mismatch()
	 {
	  var p1=document.getElementById("pwd").value;
	  var p2=document.getElementById("cpwd").value;
	   if(p1!=p2)
	    {
		  document.getElementById("mismatch").innerHTML = "&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp&nbsp password is mismatch!";
		  return false;
		}
	   else
	    {
		  return true;
		}
	 }
   </script>
  </head>
  <body>
   <center><div id="form">
    <form action="psreg.php" onsubmit="return mismatch()" method="post">
	 <fieldset>
	  <legend>Registration form</legend>
	  <br><label>Full Name</label>
	  <input type="text" id="sname" name="sname" autofocus required placeholder="Enter Full name"></input> 
	  <br><br><label>Username</label>
	  <input type="text" id="uname" name="uname" required placeholder="Enter Username"></input>
      <div id="userexist"></div>	  
	  <br><label>Pin No</label>
	  <input type="text" id="pin" name="pin" required placeholder="Enter Pin Number"></input> 
	  <br><br><label>Gender</label>
	  <input type="text" id="gen" name="gen" required placeholder="Enter the gender"></input>
	  <br><br><label>D.O.B</label>
	  <input type="date" id="date" name="date" required placeholder="Enter your Date of Birth"></input>
	  <br><br><label>Mail ID</label>
	  <input type="mail" id="mail" name="mail" required placeholder="Enter your Email"></input>
	  <br><br><label>Mobile Number</label>
	  <input type="number" id="num" name="num" required placeholder="Enter your mobile number"></input>
	  <br><br><label>College name</label>
	  <input type="text" id="collegename" name="collegename" required placeholder="Enter your collge name"></input>
	  <br><br><label>Father name</label>
	  <input type="text" id="fname" name="fname" required placeholder="Enter father name"></input>
      <br><br><label>Mother name</label>
	  <input type="text" id="mname" name="mname" required placeholder="Enter mother name"></input>
	  <br><br><label>Village</label>
	  <input type="text" id="village" name="village" required placeholder="Enter your village name"></input>
	  <br><br><label>Password</label>
	  <input type="password" id="pwd" name="pwd" required placeholder="Enter the password"></input>
	  <div id="mismatch"></div>
	  <br><label>Confirm password</label>
	  <input type="password" id="cpwd" name="cpwd" required placeholder="Confirm the password"></input>
	  <br><br><br><div><input id="login" type="submit" value="Register"></input></div>
	 </fieldset>
	</form>
   </div>
   </center>
  </body>
 </html>