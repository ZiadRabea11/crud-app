<?php
$con =new mysqli ('localhost', 'root','','users_app');
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}
