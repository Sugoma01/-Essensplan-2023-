<?php
    $GerichtID = $_POST["GerichtID"];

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

    $sql = "SELECT gerichte.GerichtID, gerichte.Zutaten, allergene.AllergeneID, allergene.AllergikumName, allergene.Beschreibung, gerichte_allergene.GerichtID
            FROM gerichte
            JOIN gerichte_allergene ON gerichte.GerichtID = gerichte_allergene.GerichtID
            JOIN allergene ON allergene.AllergeneID = gerichte_allergene.AllergeneID
            WHERE gerichte.GerichtID = $GerichtID
            GROUP BY allergene.AllergeneID
            ORDER BY allergene.AllergeneID";
    $db_erg = mysqli_query($db_link, $sql);
    $data = array();
    while ($row = mysqli_fetch_assoc($db_erg)) {
        $allergene = array(
            "allergeneID" => $row["AllergeneID"],
            "allergeneName" => $row["AllergikumName"],
            "allergeneText" => $row["Beschreibung"],
        );
        array_push($data, $allergene);
    }
    mysqli_close($db_link);

    echo (json_encode($data));