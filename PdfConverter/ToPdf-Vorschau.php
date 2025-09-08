<?php
require_once "../Overall/database.php";
require_once "../Overall/functions.php";
$database = new Database();

if (isset($_GET["kw"])) {
    $kw = $_GET["kw"];
} else {
    $kw = date("W");
}

$aktuelle_kw = date("W");
$differenz = ($kw - $aktuelle_kw) * 7;
$result = isNegative($differenz);

if ($result) {
    $dif = abs($differenz);
    $first_date = explode('-', date('Y-M-d', strtotime('monday this week - ' . $dif . ' days')));
    $last_date = explode('-', date('Y-M-d', strtotime('sunday this week  - ' . $dif . ' days')));
} else {
    $first_date = explode('-', date('Y-M-d', strtotime('monday this week + ' . $differenz . ' days')));
    $last_date = explode('-', date('Y-M-d', strtotime('sunday this week + ' . $differenz . ' days')));
}

if ($kw > 52) {
    $kw = $kw - 52;
}
if ($kw < 1) {
    $kw = 52;
}

$gerichte = $database->GetGerichteFromKW($kw);

$desserts = $database->GetAlleDessert();
$allergies = $database->PDFGetAllergene();



function GerichteAnzeigenFürPdf($gerichte_array, $fleischlos, $day) {
    global $database;
    for ($i = 0; $i < count($gerichte_array); $i++) {
        $tag = date("l", strtotime($gerichte_array[$i]["date"]));
        $output = "";
        if ($gerichte_array[$i]["fleischlos"] == $fleischlos && $day == $tag) {
            $output .= "<div class='gericht_text'>";
            $output .= $gerichte_array[$i]["gericht"];

            $output .= "</div> <div class='dessert_text'>";

            $dessert = $database->GetAlleDessertsFromDay($gerichte_array[$i]["id"]);
            $output .= "<p>";
            for ($d = 0; $d < count($dessert); $d++) {
                if ($d == count($dessert) - 1) {
                    $output .= "" . $dessert[$d]["name"] . "";
                } else {
                    $output .= "" . $dessert[$d]["name"] . ", ";
                }
            }
            $output .= "</p>";

            $output .= "</div> <div class='kcal_al'>";

            $allergene = $database->GetAllergeneFromGericht($gerichte_array[$i]["gerichtID"]);
            $aller_string = "Al. ";
            for ($a = 0; $a < count($allergene); $a++) {
                if (count($allergene) - 1 == $a) {
                    $aller_string .= $allergene[$a]["allergeneID"];
                } else {
                    $aller_string .= $allergene[$a]["allergeneID"] . ", ";
                }
            }
            $output .= "<div class='al'> $aller_string </div>";
            $cal = $database->GetKalorienForGericht($gerichte_array[$i]["gerichtID"]);
            $output .= "<p class='cal' id='" . $gerichte_array[$i]["gerichtID"] . "-cal'> kcal: $cal </p> </div>";

            echo ($output);
            break;
        }
    }
}


// function createTableForAllergies($data)
// {
//     echo "<table class='Plan' id='Plan2'>";
//     echo "<tr id='Header'><th>Allergie (Al.)</th><th>Name</th><th>Beschreibung</th></tr>";
//     foreach ($data as $item) {
//         echo '<tr><th class="Allergies">' . $item['id'] . ' </th><th class="Names"> ' . $item['Name'] . '</th><th class="Text"><p>' . $item['Text'] . '</p></th></tr>';
//     }
//     echo '</table>';
// }

function createTableForAllergies($data) {
    echo "<p class='Plan' id=''>Allergie(Al.)";

    foreach ($data as $item) {
        echo '<br>' . $item['id'] . '. ' . $item['Name'] . '<br>' . $item['Text'] . '<br>';
    }
    echo "</p>";
}

function MehrAnzeigenGerichte($fleischlos, $wochentag) {
    global $database;
    global $gerichte;

    for ($i = 0; $i < count($gerichte); $i++) {
        $tag = date("l", strtotime($gerichte[$i]["date"]));
        $output = "";
        if ($gerichte[$i]["fleischlos"] == $fleischlos && $wochentag == $tag) {
            $output .= "<p> " . $gerichte[$i]["gericht"] . "</p> <p>";

            $dessert = $database->GetAlleDessertsFromDay($gerichte[$i]["id"]);

            for ($d = 0; $d < count($dessert); $d++) {
                if ($d == count($dessert) - 1) {
                    $output .= $dessert[$d];
                } else {
                    $output .= $dessert[$d] . ", ";
                }
            }

            $cal = $database->GetKalorienForGericht($gerichte[$i]["gerichtID"]);
            $output .= "</p> <p> kcal: $cal </p>";

            $allergene = $database->GetAllergeneFromGericht($gerichte[$i]["gerichtID"]);

            $aller_string = "<p> Allergene: ";

            for ($a = 0; $a < count($allergene); $a++) {
                $allergeneID = $allergene[$a]["allergeneID"];
                if (count($allergene) - 1 == $a) {
                    $aller_string .= "<span onclick='AlergeneText($allergeneID, $i)'>" . $allergene[$a]["allergeneName"] . "</span>";
                } else {
                    $aller_string .= "<span onclick='AlergeneText($allergeneID, $i)'>" . $allergene[$a]["allergeneName"] . "</span>" . ", ";
                }
            }

            $output .= " $aller_string </p>";

            for ($a = 0; $a < count($allergene); $a++) {
                $allergeneID = $allergene[$a]["allergeneID"];
                $allergeneText = "<p class='AllergeneText' id='AllergeneText$allergeneID-$i'> AllergeneBeschreibung";
                if (count($allergene) - 1 == $a) {
                    $allergeneText = str_replace("AllergeneBeschreibung", $allergene[$a]["allergeneText"], $allergeneText);
                    $output .= $allergeneText;
                } else {
                    $allergeneText = str_replace("AllergeneBeschreibung", $allergene[$a]["allergeneText"], $allergeneText) . "</p>";
                    $output .= $allergeneText;
                }
            }

            echo ($output);
            break;
        }
    }
}

?>


<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/x-icon" href="img/BBWLogo.ico">
    <link rel="stylesheet" type="text/CSS" href="CSS/bootstrap.min.css">
    <link rel="stylesheet" type="text/CSS" href="CSS/TpPdf.css">
    <script src="JS/bootstrap.min.js"></script>
    <script src="JS/jquery.js"></script>
    <script src="JS/scripts.js"></script>

    <!-- IMPORTENED FOR PDF COVERSION -->

    <script src="JS/jspdfdebug.js"></script>
    <script src="JS/jspdfplugin.js"></script>

    <title>Speiseplan</title>
</head>


<body>

    <div>
        <?php echo var_dump($gerichte);?>
        <div class="pdfbutRow">
            <p>Wählen Sie die Kalenderwoche</p>
        </div>
        <div class="pdfbutRow">
            <input class="inputKw" type="number" id="kwInput" value="<?php echo $kw ?>">
            <button class="inputKw" id="butÜbernehmen">🗘</button>
            <button class="inputKw" id="pdbut">✔</button>
            <button class="inputKw" id="remove">✖</button>
        </div>
        <div class="pdfbutRowlite">
            <p id="warningEntry" style="color:red;display:none;">Keine Valide Eingabe</p>
        </div>
        <div class="pdfbutRow">
            <p id="pdbutText"></p>
        </div>
        <div class="pdfbutRowlite">
            <p id="pdbutText">Datum: <?php echo $first_date[1]," ",$first_date[2],", ",$first_date[0],' - ', $last_date[1]," ",$last_date[2],", ",$last_date[0] ?></p>
        </div>

    </div>

    <main>
        <div id="wrapper">
            <div id="max-width">
                <table id="Plan">
                    <tr class="Header" id="Header">
                        <th id="Wochentag">
                            <p>Wochen- Tag</p>
                            <br>
                        </th>
                        <th id="Vegetarisch">
                            <p>Vegetarisch</p>
                            <br>
                        </th>
                        <th id="Fleisch">
                            <p>Fleisch</p>
                            <br>
                        </th>
                    </tr>
                    <tr id="MonRow">
                        <td id="Montag">Montag</td>
                        <td class="gericht" id="Mon_Veg">
                            
                            <?php GerichteAnzeigenFürPdf($gerichte, 1, "Monday"); ?>
                        </td>
                        <td class="gericht" id="Mon_Fle" ">
                    <?php GerichteAnzeigenFürPdf($gerichte, 0, "Monday"); ?>
                </td>
            </tr>
            <tr id=" DieRow">
                        <td id="Dienstag">Dienstag</td>
                        <td class="gericht" id="Die_Veg">
                            <?php GerichteAnzeigenFürPdf($gerichte, 1, "Tuesday"); ?>
                        </td>
                        <td class="gericht" id="Die_Fle">
                            <?php GerichteAnzeigenFürPdf($gerichte, 0, "Tuesday"); ?>
                        </td>
                    </tr>
                    <tr id="MitRow">
                        <td id="Mittwoch">Mittwoch</td>
                        <td class="gericht" id="Mit_Veg">
                            <?php GerichteAnzeigenFürPdf($gerichte, 1, "Wednesday"); ?>
                        </td>
                        <td class="gericht" id="Mit_Fle">
                            <?php GerichteAnzeigenFürPdf($gerichte, 0, "Wednesday"); ?>
                        </td>
                    </tr>
                    <tr id="DonRow">
                        <td id="Donnerstag">Donnerstag</td>
                        <td class="gericht" id="Don_Veg">
                            <?php GerichteAnzeigenFürPdf($gerichte, 1, "Thursday"); ?>
                        </td>
                        <td class="gericht" id="Don_Fle">
                            <?php GerichteAnzeigenFürPdf($gerichte, 0, "Thursday"); ?>
                        </td>
                    </tr>
                    <tr id="FreRow">
                        <td id="Freitag">Freitag</td>
                        <td class="gericht" id="Fre_Veg">
                            <?php GerichteAnzeigenFürPdf($gerichte, 1, "Friday"); ?>
                        </td>
                        <td class="gericht" id="Fre_Fle">
                            <?php GerichteAnzeigenFürPdf($gerichte, 0, "Friday"); ?>
                        </td>
                    </tr>
                    <tr id="SamRow">
                        <td id="Samstag">Samstag</td>
                        <td class="gericht" id="Sam_Veg">
                            <?php GerichteAnzeigenFürPdf($gerichte, 1, "Saturday"); ?>
                        </td>
                        <td class="gericht" id="Sam_Fle">
                            <?php GerichteAnzeigenFürPdf($gerichte, 0, "Saturday"); ?>
                        </td>
                    </tr>
                    <tr id="SonRow">
                        <td id="Sonntag">Sonntag</td>
                        <td class="gericht" id="Son_Veg">
                            <?php GerichteAnzeigenFürPdf($gerichte, 1, "Sunday"); ?>
                        </td>
                        <td class="gericht" id="Son_Fle">
                            <?php GerichteAnzeigenFürPdf($gerichte, 0, "Sunday"); ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

    </main>



</body>

<!-- tranfer phpArray to jsArray -->
<?php
$jsonArray = json_encode($allergies);
?>
<script>
    var jsArray = <?php echo $jsonArray; ?>;
    var KW = <?php echo $kw; ?>;
</script>

</html>