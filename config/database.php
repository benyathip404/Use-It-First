<?php

$server = "localhost";
$username = "root";
$password = "";
$dbname = "use_it_first";

$connect = mysqli_connect($server, $username, $password, $dbname);

if(!$connect)
    {
        die ("ERROR: Cannot connect to the database $dbname on server $server
        using username $username (" .mysqli_connect_errno(). ", ".mysqli_connect_error().
        ")");
    }

    mysqli_query($connect,"SET NAMES utf8");
?>