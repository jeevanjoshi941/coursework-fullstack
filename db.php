<?php

  $mysqli = new mysqli("localhost","2456053","Wolverhampton@123","db2456053");

  if ($mysqli -> connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli -> connect_error;
    exit();
  }
?>
