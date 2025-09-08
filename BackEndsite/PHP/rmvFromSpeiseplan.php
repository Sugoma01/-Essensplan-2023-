<?php
    require_once "../../Overall/database.php";
    $database = new Database();

    unset($_COOKIE['Cookie']);
    setcookie('Cookie', '', -1, '/');
    setcookie("Cookie", "Korrekter Nutzer", time() + 599, "/");

    $TagesID = $_POST["TagesID"];
    $Table = $_POST["Table"];

    $database->rmvFromSpeiseplan($TagesID, $Table);