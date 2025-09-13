
<?php

$is_invalid= false;
if ($_SERVER["REQUEST_METHOD"]==="POST")
$mysqli =require __DIR__ . "/database.php";

//inserting records inthe database
$sql = sprintf("SELECT * FROM users WHERE email= '%s'",$mysqli->real_escape_string($_POST["email"]));
$result=$mysqli->fetch_assoc();
if ($user){
    if (password_verify($_POST["password"],$user["password_hash"])){
        session_start();
        session_regenerate_id();
        $_SESSION["user_id"]=$user["id"];
        header("Location: indexx html");
        exit;
    }
}
$is_valid=true;

include("loginform.php");










?>