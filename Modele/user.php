<?php
require_once("./connection.php");


function authentificate_user($username, $password)
{
      global $mysqli;
      $res = mysqli_query($mysqli, "SELECT ID, name, password FROM User WHERE name='$username' AND password='$password'");

      if ($res && mysqli_num_rows($res) > 0) {
            return mysqli_fetch_assoc($res);  // User authenticated
      } else {
            return false; // Authentication failed
      }
}

function insert_user($username, $password)
{
      global $mysqli;
      $res = mysqli_query($mysqli, "INSERT INTO User (name, password) VALUES ('$username', '$password')");

      return $res;
}
