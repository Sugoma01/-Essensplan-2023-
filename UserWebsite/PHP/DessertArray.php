<?php
    $TagesID = $_POST["TagesID"];

    //webserver
    $host = '10.64.18.209';
    $username = 'admin-ticket';
    $password = 'IT$C20!7ts';
    $database = 'ita_prod';


    /* Attempt to connect to MySQL database */
    $db_link = mysqli_connect($host, $username, $password, $database);

    // Check connection
    if ($db_link === false) {
        die ("Kaput :( " . mysqli_connect_error());
    }

    $sql = "SELECT d.DessertID, d.DessertName, d.DessertArt
            FROM dessert d
            JOIN dessert_speiseplan ds ON d.DessertID = ds.DessertID
            JOIN speiseplan s ON ds.SpeiseplanID = s.TagesID
            WHERE ds.SpeiseplanID = $TagesID";

    $db_erg = mysqli_query($db_link, $sql);
    $data = array();
    while ($row = mysqli_fetch_assoc($db_erg)) {
        $gericht = array(
            "id" => $row["DessertID"],
            "name" => $row["DessertName"],
        );
        array_push($data, $gericht);
    }

    mysqli_close($db_link);
    echo (json_encode($data));