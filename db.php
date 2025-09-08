<?php
$conn = new mysqli("localhost", "username", "password", "club_website");
 if($conn){
    die("connection failed:" .mysqli_connect_error());
 }
 ?>