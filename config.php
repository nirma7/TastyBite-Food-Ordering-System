<?php
define('DB_HOST','127.0.0.1'); define('DB_PORT',3307); define('DB_NAME','food_ordering'); define('DB_USER','root'); define('DB_PASS','');
define('RAZORPAY_KEY_ID','YOUR_RAZORPAY_TEST_KEY_ID'); define('RAZORPAY_KEY_SECRET','YOUR_RAZORPAY_TEST_KEY_SECRET');
if(session_status()===PHP_SESSION_NONE) session_start();
function db(){static $p=null;if(!$p)$p=new PDO('mysql:host='.DB_HOST.';port='.DB_PORT.';dbname='.DB_NAME.';charset=utf8mb4',DB_USER,DB_PASS,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);return $p;}
function h($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');} function money($n){return '₹'.number_format((float)$n,2);}
function need_customer(){if(empty($_SESSION['customer_id'])){header('Location: login.php');exit;}}
function need_admin(){if(empty($_SESSION['admin_id'])){header('Location: admin/login.php');exit;}}
