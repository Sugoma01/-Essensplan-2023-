<?php
    require_once "../../Overall/database.php";
    $database = new Database();

    unset($_COOKIE['Cookie']);
    setcookie('Cookie', '', -1, '/');
    setcookie("Cookie", "Korrekter Nutzer", time() + 599, "/");

    $id = $_POST["id"];
    $newkurz = $_POST["newkurz"];
    $newname = $_POST["newname"];
    $fleischlos = $_POST["fleischlos"];
    $newkcal = $_POST["newkcal"];
    $newzutaten = $_POST["newzutaten"];
    $Allergene_Array = explode(",", $_POST["Allergene"]);
    print_r($Allergene_Array);

    if (empty($_FILES["IMG"]["name"])) {
        $ImgName = '';
    } else {
        $UID = uniqid();
        $ImgName =  $UID . '.png';

        $target_dir = "../../FoodPics/";
        $target_file = $target_dir . basename($ImgName);
        move_uploaded_file($_FILES["IMG"]["tmp_name"], $target_file);
    }

    $database->ChangeGericht($id, $newkurz, $newname, $fleischlos, $ImgName, $newkcal, $newzutaten, $Allergene_Array);