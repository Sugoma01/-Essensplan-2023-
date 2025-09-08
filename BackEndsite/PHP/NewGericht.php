<?php
    require_once "../../Overall/database.php";
    $database = new Database();

    unset($_COOKIE['Cookie']);
    setcookie('Cookie', '', -1, '/');
    setcookie("Cookie", "Korrekter Nutzer", time() + 599, "/");

    $kurz = $_POST["kurz"];
    $name = $_POST["name"];
    $fleischlos = $_POST["fleischlos"];

    if (empty($_FILES["IMG"]["name"])) {
        $ImgName = "Default.png";
    } else {
        $ImgName = uniqid();

        $target_dir = "../../FoodPics/";
        $target_file = $target_dir . basename($ImgName) . '.png';
        move_uploaded_file($_FILES["IMG"]["tmp_name"], $target_file);
    }

    $kcal = $_POST["kcal"];
    $Zutaten = $_POST["Zutaten"];
    $Allergene_Array = explode(",", $_POST["Allergene"]);

    $database->InsertNewGericht($kurz, $name, $fleischlos, $ImgName, $kcal, $Zutaten, $Allergene_Array);

    header('Location: ' . $_SERVER['HTTP_REFERER']);