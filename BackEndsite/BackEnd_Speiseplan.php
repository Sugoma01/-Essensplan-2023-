<?php
if (isset($_COOKIE["Cookie"])) {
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
    $alle_gerichte = $database->GetAlleGerichte();
    $database->DeleteLastSpeiseplan();
    // print_r($alle_gerichte);

    // Set all dishes as an option for the input field depands ob "fleischlos" or not
    function GerichteListeOverlay($fleischlos)
    {
        global $database;
        global $alle_gerichte;

        for ($i = 0; $i < count($alle_gerichte); $i++) {
            if ($alle_gerichte[$i]["fleischlos"] == $fleischlos || $fleischlos == "") {
                echo ("<option value='" . $alle_gerichte[$i]["gerichtID"] . "'>" . $alle_gerichte[$i]["gericht"] . " (" . $alle_gerichte[$i]["Date"] . ")</option>");
            }
        }
    }

    function AllergenListeOverlay()
    {
        global $database;

        $Allergene = $database->GetAlleAllergene();

        for ($i = 0; $i < count($Allergene); $i++) {
            $name = $Allergene[$i]["Name"];
            $id = $Allergene[$i]["id"];
            echo ("<option value='$id'>$name ($id)</option>");
        }
    }

    // Checkboxes for desert-selection
    function DessertAnzeigen($id)
    {
        global $desserts;

        echo ("<br><label class='OverlayRow' for='DessertInput'>Dessert: </label>");

        for ($i = 0; $i < count($desserts); $i++) {
            if ($desserts[$i]["art"] == 0) {
                $name = $desserts[$i]["name"];
                $DID = $desserts[$i]["id"];
                echo ("<label class='container'>$name<input type='checkbox' id='$name$DID' name='dessert-" . $desserts[$i]["id"] . "'><span class='checkmark'></span></label>");
            }
        }

        echo ("<br><label class='OverlayRow' for='SalatInput'>Salat: </label>");
        for ($i = 0; $i < count($desserts); $i++) {
            if ($desserts[$i]["art"] == 1) {
                $name = $desserts[$i]["name"];
                $DID = $desserts[$i]["id"];
                echo ("<label class='container'>$name<input type='checkbox' id='$name$DID' name='dessert-" . $desserts[$i]["id"] . "'><span class='checkmark'></span></label>");
            }
        }
    }

    //Get the date of the day of the clicked td, based on the current calender week
    function GetDateForGericht($kw, $count, $differenz)
    {
        if (isNegative($differenz)) {
            $dif = abs($differenz);
            switch ($count) {
                case $count == 1 || $count == 2:
                    $date = date('Y-m-d', strtotime('monday this week - ' . $dif . ' days'));
                    break;
                case $count == 3 || $count == 4:
                    $date = date('Y-m-d', strtotime('tuesday this week - ' . $dif . ' days'));
                    break;
                case $count == 5 || $count == 6:
                    $date = date('Y-m-d', strtotime('wednesday this week - ' . $dif . ' days'));
                    break;
                case $count == 7 || $count == 8:
                    $date = date('Y-m-d', strtotime('thursday this week - ' . $dif . ' days'));
                    break;
                case $count == 9 || $count == 10:
                    $date = date('Y-m-d', strtotime('friday this week - ' . $dif . ' days'));
                    break;
                case $count == 11 || $count == 12:
                    $date = date('Y-m-d', strtotime('saturday this week - ' . $dif . ' days'));
                    break;
                case $count == 13 || $count == 14:
                    $date = date('Y-m-d', strtotime('sunday this week - ' . $dif . ' days'));
                    break;
            }
        } else {
            switch ($count) {
                case $count == 1 || $count == 2:
                    $date = date('Y-m-d', strtotime('monday this week + ' . $differenz . ' days'));
                    break;
                case $count == 3 || $count == 4:
                    $date = date('Y-m-d', strtotime('tuesday this week + ' . $differenz . ' days'));
                    break;
                case $count == 5 || $count == 6:
                    $date = date('Y-m-d', strtotime('wednesday this week + ' . $differenz . ' days'));
                    break;
                case $count == 7 || $count == 8:
                    $date = date('Y-m-d', strtotime('thursday this week + ' . $differenz . ' days'));
                    break;
                case $count == 9 || $count == 10:
                    $date = date('Y-m-d', strtotime('friday this week + ' . $differenz . ' days'));
                    break;
                case $count == 11 || $count == 12:
                    $date = date('Y-m-d', strtotime('saturday this week + ' . $differenz . ' days'));
                    break;
                case $count == 13 || $count == 14:
                    $date = date('Y-m-d', strtotime('sunday this week + ' . $differenz . ' days'));
                    break;
            }
        }
        return $date;
    }
    ?>

    <!DOCTYPE html>
    <html lang="de">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/x-icon" href="img/BBWLogo.ico">
        <link rel="stylesheet" type="text/CSS" href="CSS\bootstrap.min.css">
        <link rel="stylesheet" href="CSS/chosen.min.css">
        <link rel="stylesheet" type="text/CSS" href="CSS\styles.css">
        <script src="JS\bootstrap.min.js"></script>
        <script src="JS\jquery.js"></script>
        <script src="JS\chosen.jquery.min.js"></script>
        <script src="JS\XML_handle.js"></script>
        <script src="JS\scripts.js"></script>
        <title>Speiseplan</title>
    </head>

    <body>
        <main>
            <div id="Header">
                <a href='../UserWebsite_Küche\User_Speiseplan.php?kw=<?php echo ($kw); ?>'><img id="Logo"
                        src="IMG/BBWLogo.png" alt="BBWLogo"></a>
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
                        <?php echo ($last_date[2] . " ") ?>
                    </span> <!-- Ende Woche -->

                    <?php echo ($last_date[1] . " " . $last_date[0]); ?> <!-- Jahr -->
                </p>
            </div>

            <div id="Questmark">
                <img id="QImg" src='IMG/QuestionMark.png' alt="Weiterleitung zur Wiki-Seite">
            </div>

            <div id="navigation">
                <!-- You can expand the if with more '$aktuelle_kw + X == $kw' to be able to move further into the future/past -->
                <img src="IMG/back.png" class="back_front_img" <?php if ($aktuelle_kw == $kw || $aktuelle_kw + 1 == $kw || $aktuelle_kw + 2 == $kw) {
                    echo ('onclick="window.location.href = \'BackEnd_Speiseplan.php?kw=');
                    echo ($kw - 1);
                    echo ('\'"');
                } ?> alt="">

                <button id="editor" class="button" onclick="OpenEdit()">Gerichte bearbeiten</button>
                <button class="button" id="expButton" onclick="openPDF(<?php echo ($kw) ?>)">Exportieren</button>

                <!-- You can expand the if with more '$aktuelle_kw + X == $kw' to be able to move further into the future/past -->
                <img src="IMG/front.png" class="back_front_img" <?php if ($aktuelle_kw - 1 == $kw || $aktuelle_kw == $kw || $aktuelle_kw + 1 == $kw) {
                    echo ('onclick="window.location.href = \'BackEnd_Speiseplan.php?kw=');
                    echo ($kw + 1);
                    echo ('\'"');
                } ?> alt="">
            </div>

            <table id="Plan">
                <tr id="tableHeader">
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
                    <td class="gericht MonRow" id="Mon_Veg" onclick="OpenOverlay(0, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 1, "Monday"); ?>
                    </td>
                    <td class="gericht DieRow" id="Die_Veg" onclick="OpenOverlay(2, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 1, "Tuesday"); ?>
                    </td>
                    <td class="gericht MitRow" id="Mit_Veg" onclick="OpenOverlay(4, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 1, "Wednesday"); ?>
                    </td>
                    <td class="gericht DonRow" id="Don_Veg" onclick="OpenOverlay(6, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 1, "Thursday"); ?>
                    </td>
                    <td class="gericht FreRow" id="Fre_Veg" onclick="OpenOverlay(8, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 1, "Friday"); ?>
                    </td>
                    <td class="gericht SamRow" id="Sam_Veg" onclick="OpenOverlay(10, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 1, "Saturday"); ?>
                    </td>
                    <td class="gericht SonRow" id="Son_Veg" onclick="OpenOverlay(12, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 1, "Sunday"); ?>
                    </td>
                </tr>
                <tr>
                    <th id="Fleisch">Fleisch</th>
                    <td class="gericht MonRow" id="Mon_Fle" onclick="OpenOverlay(1, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 0, "Monday"); ?>
                    </td>
                    <td class="gericht DieRow" id="Die_Fle" onclick="OpenOverlay(3, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 0, "Tuesday"); ?>
                    </td>
                    <td class="gericht MitRow" id="Mit_Fle" onclick="OpenOverlay(5, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 0, "Wednesday"); ?>
                    </td>
                    <td class="gericht DonRow" id="Don_Fle" onclick="OpenOverlay(7, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 0, "Thursday"); ?>
                    </td>
                    <td class="gericht FreRow" id="Fre_Fle" onclick="OpenOverlay(9, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 0, "Friday"); ?>
                    </td>
                    <td class="gericht SamRow" id="Sam_Fle" onclick="OpenOverlay(11, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 0, "Saturday"); ?>
                    </td>
                    <td class="gericht SonRow" id="Son_Fle" onclick="OpenOverlay(13, <?php echo ($kw) ?>)">
                        <?php GerichteAnzeigen($gerichte, 0, "Sunday"); ?>
                    </td>
                </tr>
            </table>

            <!-- HTML structure of the Overlay to add or create new dishes-->
            <?php
            for ($i = 1; $i <= 14; $i++) {
                $date = GetDateForGericht(date('W'), $i, $differenz);
                if ($i % 2 === 0) {
                    $fleischlos = 0;
                } else {
                    $fleischlos = 1;
                }
                switch ($i) {
                    case '1':
                        $OverlayTitle = "Montag Vegetarisch";
                        break;
                    case '2':
                        $OverlayTitle = "Montag Fleisch";
                        break;
                    case '3':
                        $OverlayTitle = "Dienstag Vegetarisch";
                        break;
                    case '4':
                        $OverlayTitle = "Dienstag Fleisch";
                        break;
                    case '5':
                        $OverlayTitle = "Mittwoch Vegetarisch";
                        break;
                    case '6':
                        $OverlayTitle = "Mittwoch Fleisch";
                        break;
                    case '7':
                        $OverlayTitle = "Donnerstag Vegetarisch";
                        break;
                    case '8':
                        $OverlayTitle = "Donnerstag Fleisch";
                        break;
                    case '9':
                        $OverlayTitle = "Freitag Vegetarisch";
                        break;
                    case '10':
                        $OverlayTitle = "Freitag Fleisch";
                        break;
                    case '11':
                        $OverlayTitle = "Samstag Vegetarisch";
                        break;
                    case '12':
                        $OverlayTitle = "Samstag Fleisch";
                        break;
                    case '13':
                        $OverlayTitle = "Sonntag Vegetarisch";
                        break;
                    case '14':
                        $OverlayTitle = "Sonntag Fleisch";
                        break;
                }
                ?>

                <div class="FlexThatTape">
                    <div class='Overlay' id='Overlay<?php echo ($i); //Für unique Ids immer $i dahinter setzen ?>'>
                        <form
                            action='PHP/SaveGerichtToSP.php?date=<?php echo ($date) ?>&fleischlos=<?php echo ($fleischlos); ?>'
                            class='MainForm' id='MainForm<?php echo ($i); ?>' method='post'>

                            <div class="GerichtName">
                                <p><?php echo ($OverlayTitle); ?></p>
                                <img class='OverlayBild' id="OverlayBildBackend<?php echo ($i); ?>" src='' alt=''>
                                <p id="OverlayGerichtNameBackend<?php echo ($i); ?>"></p>
                                <p id="OverlayZutaten<?php echo ($i); ?>"></p>
                                <p class="AllergeneText"><span id="OverlayAllergeneBackend<?php echo ($i); ?>"></span> </p>
                                <p id="OverlayDessertBackend<?php echo ($i); ?>"></p>
                            </div>

                            <label for='GerichtInput'>Gericht Überschreiben:</label>
                            <select class='chosen-select' id='GerichtInput<?php echo ($i); ?>' name='GerichtInput' required>
                                <option value=''></option>
                                <?php GerichteListeOverlay($fleischlos); ?>
                            </select>
                            <div class='OverlayRow'>
                                <p id="EmptyWarning<?php echo ($i); ?>" class="EmptyWarning">Das Gerichtsfeld darf nicht leer
                                    sein!</p>
                            </div>
                            <?php DessertAnzeigen($i); ?> <!-- Checkboxes for desert-selection -->

                            <div class='OverlayRow'>
                                <button style="margin-left: 0px;" class="BetterButton" onclick="FormCheck(<?php echo ($i); ?>)">Auswahl bestätigen</button>
                                <button style="margin-left: 0px;" class="BetterButton" onclick="rmvFromSpeiseplan('<?php echo ($date); ?>', '<?php echo ($i); ?>')">Gericht Entfernen</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php } ?>

            <!--------------------------------------------------------------------------------------------------------------------------------->
        <!-- EDIT OVERLAY START -->
            <!--------------------------------------------------------------------------------------------------------------------------------->

        <div class="FlexThatTape">
            <div class="Overlay" id="edit_overlay">

                <!-- GERICHTE -->
                    <!-- Bearbeiten von Gerichten -->
                    <div id="edit_gerichte" class='edit_content2'>
                        <img id='edit_gericht_back_button' src="IMG/backWhite.png" class="back_front_img left"
                            onclick='GerichtEditOverlayNextPage()'></img>

                        <!-- Neues Gericht Erstellen -->
                        <div id="edit_gerichte_new" class="edit_content_form">
                            <div id="edit_gerichte_new_fields">
                                <ul>
                                    <br>
                                    <li>
                                        <h3><b>Neues Gericht Erstellen</b></h3>
                                    </li>
                                    <li>
                                        <label for='NeuesGerichtKurz'>Kurzform</label>
                                        <textarea id='NeuesGerichtKurz' cols='20' rows='1' name='NeuesGerichtKurz'
                                            maxlength="50"></textarea>
                                    </li>
                                    <li>
                                        <label for='NeuesGerichtName'>Name des Gerichts</label>
                                        <textarea id='NeuesGerichtName' cols='20' rows='2' name='NeuesGerichtName'
                                            maxlength="150"></textarea>
                                    </li>
                                    <p id="ErrorName_edit" class="left ErrorZutaten">Sie müssen einen Namen hinzufügen</p>
                                    <li class="top-margin-20">
                                        <label for="fleischlos_g">Fleisch</label>
                                        <label class='container edit_checkmark'>
                                            <input type='checkbox' id='fleischlos_g' name='fleischlos_g'>
                                            <span class='checkmark'></span>
                                        </label>

                                        <input type="file" class="BetterButton right margin-none" id="fileUnique"
                                            name="file" accept="image/*"></input>
                                        <img src="IMG\BBWLogoText.png" alt="Default Bild" id="StandartBild" class="hidden">
                                        <p id="ErrorImg_edit" class="left ErrorZutaten"></p>
                                    </li>
                                    <li>
                                        <label for="edit_Gericht_Kcal">Kcal des Gerichts</label>
                                        <input type="number" class="Kcal_input left" name="edit_Gericht_Kcal"
                                            id="edit_Gericht_Kcal" value="0" min="0">
                                    </li>
                                    <li>
                                        <label for='ZutatenInput'>Zutaten (+Grammanzahl)</label>
                                        <textarea id='ZutatenInput' name='ZutatenInput'></textarea>
                                    </li>
                                    <li class="top-margin-20">
                                        <label for='AllergenInput'>Allergen</label>
                                        <select class='chosen-select' id='AllergenInput_edit' name='AllergenInput'>
                                            <option value=''></option>
                                            <?php AllergenListeOverlay(); ?>
                                        </select>
                                    </li>
                                    <li>
                                        <button class="BetterButton margin-none"
                                            onclick="AddAllergene('')">hinzufügen</button>
                                        <button class="BetterButton margin-none"
                                            onclick="DelAllergene('')">entfernen</button>
                                    </li>
                                    <li>
                                        <div class="left">Allergen: </div>
                                        <p id="AllergenAufgelistet"></p>
                                    </li>
                                    <hr>
                                    <li>
                                        <button class="BetterButton" onclick="NewGericht()">Gericht hinzufügen</button>
                                    </li>
                                    <hr>
                                    <input type="hidden" name="edit_Allergene_IdsAufgelistet"
                                        id="edit_Allergene_IdsAufgelistet" class="hidden">
                                </ul>
                            </div>
                        </div>

                        <!-- Gerichten Bearbeiten -->
                        <div id='edit_gerichte_edit' class='edit_content_form hidden'>
                            <br>
                            <h3><b>Gericht Bearbeiten</b></h3>
                            <label for='GerichtInput'>Gericht</label>
                            <select class='chosen-select' id='GerichtInput_edit' name='GerichtInput'
                                onchange="OpenSpecialDiv('.gericht_edit_form', '#GerichtInput_edit', '#gericht_edit_form_')">
                                <option value=''></option>
                                <?php GerichteListeOverlay(""); ?>
                            </select>

                            <?php
                            for ($i = 0; $i < count($alle_gerichte); $i++) {
                                if ($alle_gerichte[$i]['fleischlos'] == "1") {
                                    $fleisch = "";
                                } else {
                                    $fleisch = "checked";
                                }
                                ?>

                                <div id="gericht_edit_form_<?php echo ($alle_gerichte[$i]['gerichtID']) ?>"
                                    class="edit_form gericht_edit_form hidden">
                                    <ul class="edit_edit_ul">
                                        <li>
                                            <label
                                                for='NeuesGerichtKurz_edit<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'>Kurzform</label>
                                            <textarea id='NeuesGerichtKurz_edit<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'
                                                cols='20' rows='1' name='NeuesGerichtKurz_edit'
                                                maxlength="50"><?php echo ($alle_gerichte[$i]['kurz']) ?></textarea>
                                        </li>
                                        <li>
                                            <label
                                                for='NeuesGerichtName_edit<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'>Name
                                                des Gerichts</label>
                                            <textarea id='NeuesGerichtName_edit<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'
                                                cols='20' rows='2' name='NeuesGerichtName_edit'
                                                maxlength="150"><?php echo ($alle_gerichte[$i]['gericht']) ?></textarea>
                                        </li>
                                        <p id="ErrorName_edit<?php echo ($alle_gerichte[$i]['gerichtID']) ?>"
                                            class="left ErrorZutaten">Sie müssen einen Namen hinzufügen</p>
                                        <li class="top-margin-20">
                                            <label
                                                for="fleischlos_g<?php echo ($alle_gerichte[$i]['gerichtID']) ?>">Fleisch?</label>
                                            <label class='container edit_checkmark'>
                                                <input type='checkbox'
                                                    id='fleischlos_g<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'
                                                    name='fleischlos_g' <?php echo ($fleisch) ?>>
                                                <span class='checkmark'></span>
                                            </label>
                                            <input type="file" class="BetterButton margin-none right"
                                                id="file<?php echo ($alle_gerichte[$i]['gerichtID']) ?>" name="NeuesBild"
                                                accept="image/*">
                                        </li>
                                        <li>
                                            <label for="edit_Gericht_Kcal">Kcal des Gerichts</label>
                                            <input type="number" class="Kcal_input left" name="edit_Gericht_Kcal"
                                                id="edit_Gericht_Kcal<?php echo ($alle_gerichte[$i]['gerichtID']) ?>"
                                                value="<?php echo ($alle_gerichte[$i]['kcal']) ?>" min="0">
                                        </li>
                                        <li>
                                            <label for='ZutatenInput'>Zutaten (+Grammanzahl)</label>
                                            <textarea id='ZutatenInput_edit<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'
                                                name='ZutatenInput'><?php echo ($alle_gerichte[$i]['Zutaten']) ?></textarea>
                                        </li>
                                        <li class="top-margin-20">
                                            <label
                                                for='AllergenInput<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'>Allergen</label>
                                            <select class='chosen-select'
                                                id='AllergenInput_edit<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'
                                                name='AllergenInput<?php echo ($alle_gerichte[$i]['gerichtID']) ?>'>
                                                <option value=''></option>
                                                <?php AllergenListeOverlay(); ?>
                                            </select>
                                        </li>
                                        <li>
                                            <button class="BetterButton margin-none"
                                                onclick="AddAllergene(<?php echo ($alle_gerichte[$i]['gerichtID']) ?>)">hinzufügen</button>
                                            <button class="BetterButton margin-none"
                                                onclick="DelAllergene(<?php echo ($alle_gerichte[$i]['gerichtID']) ?>)">entfernen</button>
                                        </li>
                                        <li>
                                            <div class="left">Allergen: </div>
                                            <p id="AllergenAufgelistet<?php echo ($alle_gerichte[$i]['gerichtID']) ?>">
                                                <?php echo ($alle_gerichte[$i]['AllergeneName']) ?>,
                                            </p>
                                        </li>
                                        <hr>
                                        <li>
                                            <button class="BetterButton" onclick="ChangeGericht(<?php echo ($alle_gerichte[$i]['gerichtID']) ?>)">Änderung Speichern</button>
                                            <button class="BetterButton" onclick="DeleteIMG(<?php echo ($alle_gerichte[$i]['gerichtID']) ?>)">Bild Löschen</button>
                                            <button class="BetterButton delete_button" onclick="DeleteGericht()">Gericht Löschen</button>
                                        </li>
                                        <hr>
                                        <input type="hidden"
                                            id='NeuesGerichtKurz_edit_hidden<?php echo ($alle_gerichte[$i]["gerichtID"]) ?>'
                                            value='<?php echo ($alle_gerichte[$i]["kurz"]) ?>'>
                                        <input type="hidden" name="edit_Allergene_IdsAufgelistet"
                                            id="edit_Allergene_IdsAufgelistet<?php echo ($alle_gerichte[$i]['gerichtID']) ?>"
                                            class="hidden" value='<?php echo ($alle_gerichte[$i]["AllergeneID"] . ", ") ?>'>
                                    </ul>
                                </div>

                            <?php } ?>

                        </div>

                        <img id='edit_gericht_front_button' src="IMG/frontWhite.png" class="back_front_img right"
                            onclick='GerichtEditOverlayNextPage()'></img>
                    </div>
                </div>
            </div>

            <!-- EDIT OVERLAY END -->

        </main>
    </body>

    </html>

    <?php
} else {
    header('Location: http://10.64.19.16/Speiseplan%202/Essensplan-2023/Login/anmeldung.php');
}
?>