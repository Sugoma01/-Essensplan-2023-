<!-- Tower-Auflösung: 1440/900 -->

<?php
require_once "./../../Essensplan-2023/Overall/database.php";
require_once "./../../Essensplan-2023/Overall/functions.php";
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
        <meta http-equiv="refresh" content="3600">
        <link rel="icon" type="image/x-icon" href="./../../Essensplan-2023/UserWebsite_Tower/img/BBWLogo.ico">
        <link rel="stylesheet" type="text/CSS" href="./../../Essensplan-2023/UserWebsite_Tower/CSS/bootstrap.min.css">
        <link rel="stylesheet" type="text/CSS" href="./../../Essensplan-2023/UserWebsite_Tower/CSS/styles.css">
        <script src="./../../Essensplan-2023/UserWebsite_Tower/JS/bootstrap.min.js"></script>
        <script src="./../../Essensplan-2023/UserWebsite_Tower/JS/jquery.js"></script>
        <script src="./../../Essensplan-2023/UserWebsite_Tower/JS/scripts.js"></script>

        <title>Speiseplan</title>
    </head>

    <body>
        <main>
            <div id="Überschrift">
                <img id="Logo" src="./../../Essensplan-2023/UserWebsite_Tower/IMG/BBWLogo.png" alt="BBWLogo">

                <p class="PHeader">Speiseplan KW <span id="KW">
                        <?php echo ($kw); ?>
                    </span></p>
                <br>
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

            <div id="Überschrift2">
                <img id="Logo" src="./../../Essensplan-2023/UserWebsite_Tower/IMG/BBWLogo.png" alt="BBWLogo">

                <p class="PHeader">Abfahrtzeiten vom</p>
                <br>
                <p class="PHeader">Timmendorfer Strand HBF</p>
                <br><br><br><br>
                <img id="SP" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/SPLogo.png" alt="SPLogo" onclick="OpenSP()"> |
                <img id="DB" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/DBLogo.png" alt="DBLogo" onclick="OpenDB()">
                <!-- | <img id="LP" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/" alt="Lageplan" onclick="OpenLP()"> |
                <img id="ÖZ" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/" alt="Öffnungszeiten" onclick="OpenÖZ()"> |
                <img id="SZ" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/" alt="Shuttlezeiten" onclick="OpenSZ()"></p> -->
            </div>


            <div id="ILikeTrains">
                <div class="navigation" style="visibility: hidden;">
                    <div class="options">
                        <select title="stations" name="stations" id="stations">
                            <option value="8005874">Timmendorf Bahnhof</option>
                            <option value="8000749">Bad Schwartau</option>
                            <option value="8002549">Hamburg Hauptbahnhof</option>
                            <option value="8000199">Kiel Hauptbahnhof</option>
                            <option value="8000237">Lübeck Hauptbahnhof</option>
                            <option value="8003781">Lübeck Flughafen</option>
                            <option value="8003785">Lübeck Hochschulstadtteil</option>
                            <option value="8003776">Lübeck-Kücknitz</option>
                            <option value="8003778">Lübeck-Travemünde Strand</option>
                            <option value="8004327">Neustadt (Holst)</option>
                            <option value="8005321">Scharbeutz</option>
                        </select>
                        <p id="allButton" onclick="openAll()" class="active">Alle</p>
                        <p id="busButton" onclick="openBus()">Bus</p>
                        <p id="trainButton" onclick="openTrain()">Zug</p>
                    </div>
                </div>

                <div id="bus" class="connections" style="display: none;">
                    <?php for ($i = 0; $i < 10; $i++) { ?>
                        <div class="connection" id="Bconnection<?php echo $i ?>">
                            <div class="type">
                                <div class="first ccolumn">
                                    <p id="Bsection<?php echo $i ?>"></p>
                                    <h3 class="platform" id="Bplatform<?php echo $i ?>"></h3>
                                    <div>
                                        <p id="Btrain<?php echo $i ?>"></p>
                                        <img alt="a" id="Bicon<?php echo $i ?>" style="width: 2.5vw;">
                                    </div>
                                </div>
                                <div class="ccolumn">
                                    <h3 id="Btarget<?php echo $i ?>" class="target"></h3>
                                    <p>Ziel</p>
                                    <p id="Bnumber<?php echo $i ?>"></p>
                                </div>
                            </div>
                            <div class="time ccolumn">
                                <h3 id="Bdeparture<?php echo $i ?>"></h3>
                                <p>Abfahrt</p>
                                <p id="Bdelay<?php echo $i ?>" class="delay"></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div id="train" class="connections" style="display: none;">
                    <?php for ($i = 0; $i < 10; $i++) { ?>
                        <div class="connection" id="Tconnection<?php echo $i ?>">
                            <div class="type">
                                <div class="first ccolumn">
                                    <p id="Tsection<?php echo $i ?>"></p>
                                    <h3 class="platform" id="Tplatform<?php echo $i ?>"></h3>
                                    <div>
                                        <p id="Ttrain<?php echo $i ?>"></p>
                                        <img alt="a" id="Ticon<?php echo $i ?>" style="width: 2.5vw;">
                                    </div>
                                </div>
                                <div class="ccolumn">
                                    <h3 id="Ttarget<?php echo $i ?>" class="target"></h3>
                                    <p>Ziel</p>
                                    <p id="Tnumber<?php echo $i ?>"></p>
                                </div>
                            </div>
                            <div class="time ccolumn">
                                <h3 id="Tdeparture<?php echo $i ?>"></h3>
                                <p>Abfahrt</p>
                                <p id="Tdelay<?php echo $i ?>" class="delay"></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div id="all" class="connections" style="display: flex;">
                    <?php for ($i = 0; $i < 20; $i++) { ?>
                        <div class="connection" id="connection<?php echo $i ?>">
                            <div class="type">
                                <div class="first ccolumn">
                                    <p id="section<?php echo $i ?>"></p>
                                    <h3 class="platform" id="platform<?php echo $i ?>"></h3>
                                    <div>
                                        <p id="train<?php echo $i ?>"></p>
                                        <img alt="a" id="icon<?php echo $i ?>" style="width: 2.5vw;">
                                    </div>
                                </div>
                                <div class="ccolumn">
                                    <h3 id="target<?php echo $i ?>" class="target"></h3>
                                    <p>Ziel</p>
                                    <p id="number<?php echo $i ?>"></p>
                                </div>
                            </div>
                            <div class="time ccolumn">
                                <h3 id="departure<?php echo $i ?>"></h3>
                                <p>Abfahrt</p>
                                <p id="delay<?php echo $i ?>" class="delay"></p>
                            </div>
                        </div>
                    <?php } ?>
                </div>
                <div id="errorField" style="display: none;">
                    <h1 style="color: red;">Uuups! Etwas ist schief gelaufen.</h1>
                    <p></p>
                </div>

            </div>


            <div id="Speiseplan">
                <table id="Plan">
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

                        <td class="gericht MonRow" id="Mon_Veg" onclick="OpenOverlay(0, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 1, "Monday"); ?>
                        </td>

                        <td class="gericht DieRow" id="Die_Veg" onclick="OpenOverlay(2, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 1, "Tuesday"); ?>
                        </td>

                        <td class="gericht MitRow" id="Mit_Veg" onclick="OpenOverlay(4, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 1, "Wednesday"); ?>
                        </td>

                        <td class="gericht DonRow" id="Don_Veg" onclick="OpenOverlay(6, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 1, "Thursday"); ?>
                        </td>

                        <td class="gericht FreRow" id="Fre_Veg" onclick="OpenOverlay(8, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 1, "Friday"); ?>
                        </td>

                        <td class="gericht SamRow" id="Sam_Veg" onclick="OpenOverlay(10, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 1, "Saturday"); ?>
                        </td>

                        <td class="gericht SonRow" id="Son_Veg" onclick="OpenOverlay(12, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 1, "Sunday"); ?>
                        </td>
                    </tr>
                    <tr>
                        <th id="Fleisch">Fleisch</th>

                        <td class="gericht MonRow" id="Mon_Fle" onclick="OpenOverlay(1, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 0, "Monday"); ?>
                        </td>

                        <td class="gericht DieRow" id="Die_Fle" onclick="OpenOverlay(3, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 0, "Tuesday"); ?>
                        </td>

                        <td class="gericht MitRow" id="Mit_Fle" onclick="OpenOverlay(5, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 0, "Wednesday"); ?>
                        </td>

                        <td class="gericht DonRow" id="Don_Fle" onclick="OpenOverlay(7, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 0, "Thursday"); ?>
                        </td>

                        <td class="gericht FreRow" id="Fre_Fle" onclick="OpenOverlay(9, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 0, "Friday"); ?>
                        </td>

                        <td class="gericht SamRow" id="Sam_Fle" onclick="OpenOverlay(11, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 0, "Saturday"); ?>
                        </td>

                        <td class="gericht SonRow" id="Son_Fle" onclick="OpenOverlay(13, <?php echo ($kw); ?>)">
                            <?php GerichteAnzeigen($gerichte, 0, "Sunday"); ?>
                        </td>
                    </tr>
                </table>

                <p></p>
                <p id="Legende"><span class="GreenDot">•</span> : 1 - 890 kcal | <span class="YellowDot">•</span> : 890 - 1250 kcal | <span class="RedDot">•</span> : >1250 kcal | <span class="GreyDot">•</span> : Heutiger Tag</p>
                <p id="FooterButton">
                <img id="SP" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/SPLogo.png" alt="SPLogo" onclick="OpenSP()"> |
                <img id="DB" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/DBLogo.png" alt="DBLogo" onclick="OpenDB()">
                <!-- | <img id="LP" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/" alt="Lageplan" onclick="OpenLP()"> |
                <img id="ÖZ" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/" alt="Öffnungszeiten" onclick="OpenÖZ()"> |
                <img id="SZ" class='FooterButton' src="./../../Essensplan-2023/UserWebsite_Tower/IMG/" alt="Shuttlezeiten" onclick="OpenSZ()"></p> -->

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
            </div>


        </main>
    </body>

</html>