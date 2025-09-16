<?php
session_start();
if ($_SESSION['fullname'] == '' || $_SESSION['email'] == '')  {
    header('Location: web.html');
}

?>
