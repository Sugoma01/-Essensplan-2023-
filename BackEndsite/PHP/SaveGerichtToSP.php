<?php
    require_once "../../Overall/database.php";
    $database = new Database();
    $desserts = $database -> GetAlleDessert();

    unset($_COOKIE['Cookie']);
    setcookie('Cookie', '', -1, '/');
    setcookie("Cookie", "Korrekter Nutzer", time() + 599, "/");

    $date = $_GET["date"];
    $fleischlos = $_GET["fleischlos"];
    $gericht = $_POST["GerichtInput"];

    $selected_dessert = [];
    for ($i=0; $i < count($desserts); $i++) {
        if(isset($_POST['dessert-'.$i+1])) {
            array_push($selected_dessert, $desserts[$i]["id"]);
        }
    }

    $database -> InsertGerichtToSpeiseplan($date, $fleischlos, $gericht, $selected_dessert);
    $database -> UpdateDateFromGericht($date, $gericht);

    header('Location: ' . $_SERVER['HTTP_REFERER']);
