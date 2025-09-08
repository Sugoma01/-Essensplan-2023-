<?php
require_once "./Essensplan-2023/Overall/database.php";
require_once "./Essensplan-2023/Overall/functions.php";
$database = new Database();
$gerichte = $database->GetGerichteFromKW(date("W"));
$desserts = $database->GetAlleDessert();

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

?>


<!DOCTYPE html>
<html lang="de">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <link rel="icon" type="image/x-icon" href="./Essensplan-2023/UserWebsite/img/BBWLogo.ico">
    <link rel="stylesheet" type="text/CSS" href="./Essensplan-2023/UserWebsite/CSS/bootstrap.min.css">
    <link rel="stylesheet" type="text/CSS" href="./Essensplan-2023/UserWebsite/CSS/styles.css">
    <script src="./Essensplan-2023/UserWebsite/JS/bootstrap.min.js"></script>
    <script src="./Essensplan-2023/UserWebsite/JS/jquery.js"></script>
    <script src="./Essensplan-2023/UserWebsite/JS/scripts.js"></script>

    <title>Speiseplan</title>
</head>

<body>
    <main>
        <div id="Überschrift">
            <img id="expand" onclick='OpenPDF(<?php echo ($kw); ?>)' src="./Essensplan-2023/UserWebsite/IMG/selection.png" alt="Export zu PDF">
            <div id="pholder">

                <p id="PName" class="PHeader">Speiseplan KW <span id="KW">
                        <?php echo ($kw); ?>
                    </span></p>


                <p class="PHeader">
                    <span id="StartDatum">
                        <?php echo ($first_date[2] . " " . $first_date[1] . " ") ?>
                    </span> <!-- Anfang Woche -->
                    -
                    <span id="EndDatum">
                        <?php echo ($last_date[2] . " " . $last_date[1] . " ") ?>
                    </span> <!-- Ende Woche -->
                    <?php echo ($last_date[0]); ?> <!-- Jahr -->
                </p>
            </div>

            <img id="Logo" src="./Essensplan-2023/UserWebsite/IMG/BBWLogo.png" alt="BBWLogo">

        </div>

        <div id="filler"></div>

        <table id="Plan" class="Plan_Landscape">
            <tr id="Header">
                <th id="Wochentag">Wochentag</th>
                <td id="Montag">Montag</td>
                <td id="Dienstag">Dienstag</td>
                <td id="Mittwoch">Mittwoch</td>
                <td id="Donnerstag">Donnerstag</td>
                <td id="Freitag">Freitag</td>
                <td id="Samstag">Samstag</td>
                <td id="Sonntag">Sonntag</td>
            </tr>
            <tr>
                <th id="Vegetarisch">Vegetarisch</th>

                <td class="gericht MonRow" id="Mon_Veg" onclick="OpenOverlay(0, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Monday"); ?>
                </td>

                <td class="gericht DieRow" id="Die_Veg" onclick="OpenOverlay(2, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Tuesday"); ?>
                </td>

                <td class="gericht MitRow" id="Mit_Veg" onclick="OpenOverlay(4, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Wednesday"); ?>
                </td>

                <td class="gericht DonRow" id="Don_Veg" onclick="OpenOverlay(6, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Thursday"); ?>
                </td>

                <td class="gericht FreRow" id="Fre_Veg" onclick="OpenOverlay(8, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Friday"); ?>
                </td>

                <td class="gericht SamRow" id="Sam_Veg" onclick="OpenOverlay(10, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Saturday"); ?>
                </td>

                <td class="gericht SonRow" id="Son_Veg" onclick="OpenOverlay(12, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Sunday"); ?>
                </td>
            </tr>
            <tr>
                <th id="Fleisch">Fleisch</th>

                <td class="gericht MonRow" id="Mon_Fle" onclick="OpenOverlay(1, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Monday"); ?>
                </td>

                <td class="gericht DieRow" id="Die_Fle" onclick="OpenOverlay(3, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Tuesday"); ?>
                </td>

                <td class="gericht MitRow" id="Mit_Fle" onclick="OpenOverlay(5, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Wednesday"); ?>
                </td>

                <td class="gericht DonRow" id="Don_Fle" onclick="OpenOverlay(7, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Thursday"); ?>
                </td>

                <td class="gericht FreRow" id="Fre_Fle" onclick="OpenOverlay(9, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Friday"); ?>
                </td>

                <td class="gericht SamRow" id="Sam_Fle" onclick="OpenOverlay(11, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Saturday"); ?>
                </td>

                <td class="gericht SonRow" id="Son_Fle" onclick="OpenOverlay(13, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Sunday"); ?>
                </td>
            </tr>
        </table>

        <table id="Plan2" class="Plan_Portrait">
            <tr id="Header">
                <th id="Wochentag2">Wochentag</th>
                <th id="Fleisch2">Fleisch</th>
                <th id="Vegetarisch2">Vegetarisch</th>
            </tr>
            <tr>
                <td id="Montag2">Montag</td>
                <td class="gericht MonRow" id="Mon_Fle2" onclick="OpenOverlay(1, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Monday"); ?>
                </td>
                <td class="gericht MonRow" id="Mon_Veg2" onclick="OpenOverlay(0, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Monday"); ?>
                </td>
            </tr>
            <tr>
                <td id="Dienstag2">Dienstag</td>
                <td class="gericht DieRow" id="Die_Fle2" onclick="OpenOverlay(3, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Tuesday"); ?>
                </td>
                <td class="gericht DieRow" id="Die_Veg2" onclick="OpenOverlay(2, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Tuesday"); ?>
                </td>
            </tr>
            <tr>
                <td id="Mittwoch2">Mittwoch</td>
                <td class="gericht MitRow" id="Mit_Fle2" onclick="OpenOverlay(5, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Wednesday"); ?>
                </td>
                <td class="gericht MitRow" id="Mit_Veg2" onclick="OpenOverlay(4, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Wednesday"); ?>
                </td>
            </tr>
            <tr>
                <td id="Donnerstag2">Donnerstag</td>
                <td class="gericht DonRow" id="Don_Fle2" onclick="OpenOverlay(7, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Thursday"); ?>
                </td>
                <td class="gericht DonRow" id="Don_Veg2" onclick="OpenOverlay(6, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Thursday"); ?>
                </td>
            </tr>
            <tr>
                <td id="Freitag2">Freitag</td>
                <td class="gericht FreRow" id="Fre_Fle2" onclick="OpenOverlay(9, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Friday"); ?>
                </td>
                <td class="gericht FreRow" id="Fre_Veg2" onclick="OpenOverlay(8, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Friday"); ?>
                </td>
            </tr>
            <tr>
                <td id="Samstag2">Samstag</td>
                <td class="gericht SamRow" id="Sam_Fle2" onclick="OpenOverlay(11, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Saturday"); ?>
                </td>
                <td class="gericht SamRow" id="Sam_Veg2" onclick="OpenOverlay(10, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Saturday"); ?>
                </td>
            </tr>
            <tr>
                <td id="Sonntag2">Sonntag</td>
                <td class="gericht SonRow" id="Son_Fle2" onclick="OpenOverlay(13, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 0, "Sunday"); ?>
                </td>
                <td class="gericht SonRow" id="Son_Veg2" onclick="OpenOverlay(12, <?php echo($kw) ?>)">
                    <?php GerichteAnzeigen($gerichte, 1, "Sunday"); ?>
                </td>
            </tr>
        </table>

        <p></p>
        <p id="Legende"><span class="GreenDot">•</span> : 1 - 890 kcal | <span class="YellowDot">•</span> : 890 - 1250 kcal | <span class="RedDot">•</span> : >1250 kcal | <span class="GreyDot">•</span> : Heutiger Tag</p>

        <div class="FlexThatTape">
            <div id="Overlay" class="Overlay">
                <div class="GerichtName">
                    <p id="OverlayTitle"></p>
                    <img class='OverlayBild' id="OverlayBild" src='' alt='EssenLogo'>
                    <p id="OverlayGerichtName"></p>
                    <p id="OverlayZutaten"></p>
                    <p><span id="Overlaykcal"></span> </p>
                    <p class="AllergeneText"><span id="OverlayAllergene"></span> </p>
                    <p id="OverlayDessert"></p>
                </div>
            </div>
        </div>
    </main>
</body>

</html>