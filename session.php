<?php

session_start();   /* Starting the session to store the user data in the session variable */

$_SESSION['username'] = "admin";   /* Storing the username in the session variable */

echo $_SESSION['username'];   /* Displaying the username stored in the session variable */

//session_unset();   /* Destroying (logging out) the session variable */

?>