<?php
$con = mysqli_connect('127.0.0.1', 'root', '', 'dbexam');
if(!$con) die('mysql_connect error: ' . mysqli_connect_error());
mysqli_set_charset($con, 'utf8');
?>