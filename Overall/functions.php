<?php
    function GerichteAnzeigen($gerichte_array, $fleischlos, $day) {
        global $database;
        global $rowcount;
        $rowcount = true;

        switch ($day) {
            case 1:
            case 8:
                $day = 'Monday';
                break;
            case 2:
            case 9:
                $day = 'Tuesday';
                break;
            case 3:
            case 10:
                $day = 'Wednesday';
                break;
            case 4:
            case 11:
                $day = 'Thursday';
                break;
            case 5:
            case 12:
                $day = 'Friday';
                break;
            case 6:
            case 13:
                $day = 'Saturday';
                break;
            case 7:
            case 14:
                $day = 'Sunday';
                break;
        }

        // $jsonString = json_encode($gerichte_array);
        // Output JavaScript to log JSON string to console
        // echo "<script>";
        // echo "console.log('PHP Array:', $jsonString);";
        // echo "</script>";

        for ($i=0; $i < count($gerichte_array); $i++) {
            $tag = date("l", strtotime($gerichte_array[$i]["date"]));
            $output = "";
            if ($gerichte_array[$i]["fleischlos"] == $fleischlos && $day == $tag) {
                $output .= "<div class='gericht_text'>";
                $output .= $gerichte_array[$i]["gerichtKurz"];
                $output .= "</div> <div class='kcal_al'>";

                $allergene = $database -> GetAllergeneFromGericht($gerichte_array[$i]["gerichtID"]);
                $aller_string = "Al. ";
                for ($a=0; $a < count($allergene); $a++) {
                    if (count($allergene) - 1 == $a) {
                        $aller_string .= $allergene[$a]["allergeneID"];
                    } else {
                        $aller_string .= $allergene[$a]["allergeneID"] . ", ";
                    }
                }
                $output .= "<div> $aller_string </div>";

                if ($gerichte_array[$i]["kcal"] > 0) {
                    $output .= "<div class='cal' id='" . $gerichte_array[$i]["gerichtID"] . "-cal'> kcal: ".$gerichte_array[$i]["kcal"]."</div> </div>";
                } else {
                    $cal = $database->GetKalorienForGericht($gerichte_array[$i]["gerichtID"]);
                    $output .= "<div class='cal' id='" . $gerichte_array[$i]["gerichtID"] . "-cal'> kcal: $cal </div> </div>";
                }

                echo($output);
                break;
            }
        }
    }

    function isNegative($num) {
        return $num < 0;
    }