<?php
session_start();
$_SESSION["a"] = "LOGGED";
echo $_SESSION["a"];
?>