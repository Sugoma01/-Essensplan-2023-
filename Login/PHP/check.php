<?php

// Include config file
require_once "../../Overall/database.php";
$database = new Database();
global $database;

// Getting the Data from the Website
$username = $_POST['username'];
$passwort = $_POST['passwort'];


unset($_COOKIE['Cookie']);
setcookie('Cookie', '', -1, '/');

// Hashing the password and putting all the data into the session
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
    if (!isset($_SESSION["user_name"]) && !isset($_SESSION["p_hashet"])) {
        $_SESSION["user_name"] = $username;
        $_SESSION["password"] = $passwort;
        $_SESSION["p_hashet"] = hash('sha256', $passwort);
    }
    $user = $_SESSION["user_name"];
    $p_hashed = $_SESSION["p_hashet"];
    $pass = $_SESSION["password"];
}
if (!isset($_COOKIE["usrname"])) {
    setcookie("usrname", "$user", time() + 86400, "/", "10.64.19.16/Speiseplan%202/");
}
error_reporting(E_ALL ^ E_WARNING);

// Gets the existing users from the DB
$data = $database->GetUser();
$test = false;

// Checks if the User has the rights to access the Backend
for ($i = 0; $i < count($data); $i++) {
    if ($data[$i]["username"] == $user && $data[$i]["passwort"] == $p_hashed) {
        if ($data[$i]["Perm"] == 'MENU') {
            unset($_SESSION["user_name"]);
            unset($_SESSION["password"]);
            unset($_SESSION["p_hashet"]);
            $test = true;
        }
}};

// If User has the correct rights (true), open the Website
if ($test == true) {
    setcookie("Cookie", "Korrekter Nutzer", time() + 599, "/");
    header('Location: ../../BackEndsite/BackEnd_Speiseplan.php');
} else {
    setcookie("error", "Inkorrekte Nutzername-Passwort-Kombination", time() + 86400, "/", "10.64.19.16/Speiseplan%202/");
    unset($_COOKIE["Cookie"]);
    setcookie('Cookie', '', -1, '/');
    session_unset();
    header('Location: ' . $_SERVER['HTTP_REFERER']);
};