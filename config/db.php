<?php

$conn = new mysqli("localhost", "root", "", "advising_system");

if ($conn->connect_error) {
    die("DB Connection Failed");
}

?>