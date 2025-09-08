<?php


    $kw = $_POST["kw"];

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


    $sql = "SELECT speiseplan.TagesID, speiseplan.Datum, speiseplan.KW, gerichte.BildLink AS BildLink, gerichte.fleischlos, gerichte.GerichtID, gerichte.GerichtName, gerichte.GerichtNameKurz, gerichte.kcal, gerichte.Zutaten
    FROM speiseplan
    JOIN gerichte ON speiseplan.Vegetarisch = gerichte.GerichtID OR speiseplan.Fleisch = gerichte.GerichtID
    WHERE KW = $kw
    GROUP BY speiseplan.TagesID, speiseplan.Datum, speiseplan.KW, gerichte.fleischlos, gerichte.GerichtID, gerichte.GerichtName, gerichte.GerichtNameKurz
    ORDER BY speiseplan.Datum, gerichte.fleischlos DESC;";

    $db_erg = mysqli_query($db_link, $sql);
    $data = array();
    while ($row = mysqli_fetch_assoc($db_erg)) {
        $gericht = array(
            "id" => $row["TagesID"],
            "date" => $row["Datum"],
            "kw" => $row["KW"],
            "fleischlos" => $row["fleischlos"],
            "gerichtID" => $row["GerichtID"],
            "gericht" => $row["GerichtName"],
            "gerichtKurz" => $row["GerichtNameKurz"],
            "kcal" => $row["kcal"],
            "Zutaten" => $row["Zutaten"],
            "imgSrc" => $row["BildLink"]
        );
        array_push($data, $gericht);
    }
    mysqli_close($db_link);


    echo(json_encode($data));