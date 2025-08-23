<?php
 session_start();
 $_SESSION["semester"]=$_POST["sem"];
 header("Location: pafiles.php");
?>