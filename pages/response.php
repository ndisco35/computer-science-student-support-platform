<?php
 session_start();
if(isset($_SESSION['accessCode'])){
echo $_SESSION['accessCode'];
}
?>