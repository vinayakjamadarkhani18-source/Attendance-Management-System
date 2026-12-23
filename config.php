<?php
session_start();
$db = new mysqli('127.0.0.1', 'root', '', 'attendance_db', 3307); // XAMPP defaults
if ($db->connect_error) die('Database not found. Run <a href="setup.php">setup.php</a> first.');
$db->set_charset('utf8mb4');
require_once 'functions.php';
