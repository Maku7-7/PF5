<?php
session_start();
$_SESSION['rol'] = 'admin';
header("Location: crud.php");
?>