<?php
session_start();

$conn = new mysqli("localhost", "root", "", "club_website");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
?>
