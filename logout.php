<?php
session_start();
session_unset();
header('location:http://localhost/pvms/index.php');  //returning to login page after logout. We can also use meta tag to redirect the page but it is not recommended. because it is not secure. It can be easily bypassed by the user. So, we use header() function to redirect the page. It is more secure and reliable.
?>