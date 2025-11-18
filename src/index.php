<?php
session_start();
if (!isset($_SESSION["username"])) {
  header("Location: dist/login.php");
  exit();
}
?>