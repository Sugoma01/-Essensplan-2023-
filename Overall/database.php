<?php

class Database
{
    private function DBConnection() {
        /* Database credentials. Assuming you are running MySQL
        server with default setting (user 'root' with no password) */

        //webserver
        $host = '10.64.18.209';
        $username = 'admin-ticket';
        $password = 'IT$C20!7ts';
        $database = 'ita_prod';

        /* Attempt to connect to MySQL database */
        $db_link = mysqli_connect($host, $username, $password, $database);

        // Check connection
        if ($db_link === false) {
            die("Kaput :( " . mysqli_connect_error());
        }
        return $db_link;
    }

    function ChangeGericht($id, $newkurz, $newname, $fleischlos, $ImgName, $newkcal, $newzutaten, $Allergene_Array) {
        $db_link = $this->DBConnection();

        if ($ImgName == '') {
            $sql = "UPDATE gerichte SET GerichtName = '$newname', GerichtNameKurz = '$newkurz', fleischlos = '$fleischlos', kcal = '$newkcal', Zutaten = '$newzutaten' WHERE GerichtID = '$id'";
        } else {
            $ImgPath = 'http://10.64.19.16/Speiseplan 2/Essensplan-2023/FoodPics/' . $ImgName;
            $sql = "UPDATE gerichte SET GerichtName = '$newname', GerichtNameKurz = '$newkurz', fleischlos = '$fleischlos', BildLink = '$ImgPath', kcal = '$newkcal', Zutaten = '$newzutaten' WHERE GerichtID = '$id'";
        }

        if ($db_link->query($sql) === TRUE) {
            $sqlDel = "DELETE FROM gerichte_allergene WHERE GerichtID = '$id'";
            if ($db_link->query($sqlDel) === TRUE) {
                for ($i = 0; $i < count($Allergene_Array); $i++) {
                    if ($Allergene_Array[$i] != "") {
                        $Allergene = $Allergene_Array[$i];
                        $sql_zutaten = "INSERT INTO gerichte_allergene (GerichtID, AllergeneID) VALUES ($id, $Allergene)";
                        if ($db_link->query($sql_zutaten) === TRUE) {
                        }
                    }
                }
            }
        }
        mysqli_close($db_link);
        return $id;
    }
    function DeleteGericht($id) {
        $db_link = $this->DBConnection();
        $sql = "DELETE FROM gerichte WHERE GerichtID = '$id'";
        if ($db_link->query($sql) === TRUE) {
        }
    }
    function DeleteLastSpeiseplan() {
        $db_link = $this->DBConnection();
        $kw = date("W");
        $sql = "SELECT * FROM speiseplan WHERE KW NOT IN (" . implode(',', range($kw - 2, $kw + 5)) . ")";
        $db_erg = mysqli_query($db_link, $sql);
        $data = array();
        $check = False;
        while ($row = mysqli_fetch_assoc($db_erg)) {
            array_push($data, $row["TagesID"]);
            $check = True;
        }
        if ($check == True) {
            $sql_delete = "DELETE FROM dessert_speiseplan WHERE SpeiseplanID IN (" . implode(',', $data) . ")";
            if ($db_link->query($sql_delete) === TRUE) {
                $sql_delete2 = "DELETE FROM speiseplan WHERE TagesID IN (" . implode(',', $data) . ")";
                if ($db_link->query($sql_delete2) === TRUE) {

                }
            }
        }
    }
    function GetAlleAllergene() {
        $db_link = $this->DBConnection();
        $sql = "SELECT * FROM allergene ORDER BY AllergeneID ASC";
        $db_erg = mysqli_query($db_link, $sql);
        $data = array();
        while ($row = mysqli_fetch_assoc($db_erg)) {
            $allergene = array(
                "id" => $row["AllergeneID"],
                "Name" => $row["AllergikumName"],
                "Text" => $row["Beschreibung"]
            );
            array_push($data, $allergene);
        }
        mysqli_close($db_link);
        return $data;
    }
    function GetAlleDessert() {
        $db_link = $this->DBConnection();
        $sql = "SELECT * FROM dessert ORDER BY DessertName ASC";
        $db_erg = mysqli_query($db_link, $sql);
        $data = array();
        while ($row = mysqli_fetch_assoc($db_erg)) {
            $dessert = array(
                "id" => $row["DessertID"],
                "name" => $row["DessertName"],
                "art" => $row["DessertArt"]
            );
            array_push($data, $dessert);
        }
        mysqli_close($db_link);
        return $data;
    }
    function GetAlleDessertsFromDay($day) {
        $db_link = $this->DBConnection();
        $sql = "SELECT * FROM dessert_speiseplan
                JOIN dessert ON dessert.DessertID = dessert_speiseplan.DessertID
                WHERE dessert_speiseplan.SpeiseplanID = $day;";
        $db_erg = mysqli_query($db_link, $sql);
        $data = array();
        while ($row = mysqli_fetch_assoc($db_erg)) {
            $dessert = array(
                "id" => $row["DessertID"],
                "name" => $row["DessertName"],
                "art" => $row["DessertArt"]
            );
            array_push($data, $dessert);
        }
        mysqli_close($db_link);
        return $data;
    }
    function GetAlleGerichte() {
        $db_link = $this->DBConnection();
        $sql = "SELECT gerichte.*,
                   GROUP_CONCAT(allergene.AllergeneID SEPARATOR ', ') AS AllergeneID,
                   GROUP_CONCAT(CONCAT(allergene.AllergikumName, ' (', allergene.AllergeneID, ')') SEPARATOR ', ') AS AllergikumName
            FROM gerichte
            LEFT JOIN gerichte_allergene ON gerichte.GerichtID = gerichte_allergene.GerichtID
            LEFT JOIN allergene ON gerichte_allergene.AllergeneID = allergene.AllergeneID
            GROUP BY gerichte.GerichtID
            ORDER BY gerichte.GerichtName ASC";
        $db_erg = mysqli_query($db_link, $sql);
        $data = array();
        while ($row = mysqli_fetch_assoc($db_erg)) {
            $gericht = array(
                "gerichtID" => $row["GerichtID"],
                "kurz" => $row["GerichtNameKurz"],
                "gericht" => $row["GerichtName"],
                "fleischlos" => $row["fleischlos"],
                "Zutaten" => $row["Zutaten"],
                "kcal" => $row["kcal"],
                "Date" => $row["Date"],
                "AllergeneID" => $row["AllergeneID"],
                "AllergeneName" => $row["AllergikumName"]
            );
            array_push($data, $gericht);
        }
        mysqli_close($db_link);
        return $data;
    }
    function GetAllergeneFromGericht($gericht_id) {
        $db_link = $this->DBConnection();
        $sql = "SELECT allergene.* FROM allergene
                JOIN gerichte_allergene ON allergene.AllergeneID = gerichte_allergene.AllergeneID
                JOIN gerichte ON gerichte_allergene.GerichtID = gerichte.GerichtID
                WHERE gerichte.GerichtID = '$gericht_id'
                GROUP BY allergene.AllergeneID;";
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
        return $data;
    }
    function GetGerichteFromKW($kw) {
        $db_link = $this->DBConnection();
        $sql = "SELECT speiseplan.TagesID, speiseplan.Datum, speiseplan.KW, gerichte.fleischlos, gerichte.GerichtID,
            gerichte.GerichtName, gerichte.GerichtNameKurz, gerichte.kcal FROM speiseplan JOIN gerichte ON speiseplan.Vegetarisch = gerichte.GerichtID OR speiseplan.Fleisch = gerichte.GerichtID WHERE KW = $kw ORDER BY speiseplan.Datum, gerichte.fleischlos DESC;";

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
                "kcal" => $row["kcal"],
                "gerichtKurz" => $row["GerichtNameKurz"]
            );
            array_push($data, $gericht);
        }

        mysqli_close($db_link);
        return $data;
    }
    function GetKalorienForGericht($gericht_id) {
        $db_link = $this->DBConnection();
        $sql = "SELECT kcal FROM gerichte WHERE GerichtID = $gericht_id;";
        $db_erg = mysqli_query($db_link, $sql);
        while ($row = mysqli_fetch_assoc($db_erg)) {
            $data = $row["kcal"];
        }
        mysqli_close($db_link);
        return $data;
    }
    function GetUser() {
        $db_link = $this->DBConnection();
        $sql = "SELECT users.Email, users.PasswordHash, userpermissions.Permission From users JOIN userpermissions ON users.ID = userpermissions.UserID";
        $db_erg = mysqli_query($db_link, $sql);
        $data = array();
        while ($row = mysqli_fetch_assoc($db_erg)) {
            $nutzer = array(
                "username" => $row["Email"],
                "passwort" => $row["PasswordHash"],
                "Perm" => $row["Permission"]
            );
            array_push($data, $nutzer);
        }
        mysqli_close($db_link);
        return $data;
    }
    function InsertGerichtToSpeiseplan($date, $fleischlos, $gericht, $desserts) {
        $db_link = $this->DBConnection();
        $kw = date('W', strtotime($date));

        $sql = "SELECT * FROM speiseplan WHERE speiseplan.Datum = '$date';";
        $new = True;
        $db_erg = mysqli_query($db_link, $sql);
        while ($row = mysqli_fetch_assoc($db_erg)) {
            $new = False;
            $id = $row["TagesID"];
        }

        if ($new == True) {
            if ($fleischlos == 1) {
                $sql_insert = "INSERT INTO speiseplan (Datum, KW, Vegetarisch)
                                VALUES ('$date', '$kw', '$gericht')";
            } else {
                $sql_insert = "INSERT INTO speiseplan (Datum, KW, Fleisch)
                                VALUES ('$date', '$kw', '$gericht')";
            }

            if ($db_link->query($sql_insert) === TRUE) {
                $sql_check = "SELECT * FROM speiseplan WHERE speiseplan.Datum = '$date';";
                $db_erg = mysqli_query($db_link, $sql_check);
                while ($row2 = mysqli_fetch_assoc($db_erg)) {
                    $id = $row2["TagesID"];
                }
                for ($i = 0; $i < count($desserts); $i++) {
                    $dessert_id = $desserts[$i];
                    $dessert_sql = "INSERT INTO dessert_speiseplan (DessertID, SpeiseplanID) VALUES ($dessert_id, $id)";
                    if ($db_link->query($dessert_sql) === TRUE) {

                    }
                }
            }
        } else {
            if ($fleischlos == 1) {
                $sql_insert = "UPDATE speiseplan SET Vegetarisch = $gericht WHERE Datum = '$date'";
                if ($db_link->query($sql_insert) === TRUE) {
                }
            } else {
                $sql_insert = "UPDATE speiseplan SET Fleisch = $gericht WHERE Datum = '$date'";
                if ($db_link->query($sql_insert) === TRUE) {
                }
            }


            $sql_check = "SELECT * FROM speiseplan WHERE speiseplan.Datum = '$date';";
            $db_erg = mysqli_query($db_link, $sql_check);
            while ($row2 = mysqli_fetch_assoc($db_erg)) {
                $id = $row2["TagesID"];
            }

            $sql_insert2 = "DELETE FROM dessert_speiseplan WHERE SpeiseplanID = $id";
            if ($db_link->query($sql_insert2) === TRUE) {
            }

            for ($i = 0; $i < count($desserts); $i++) {
                $dessert_id = $desserts[$i];
                $dessert_sql = "INSERT INTO dessert_speiseplan (DessertID, SpeiseplanID) VALUES ($dessert_id, $id)";
                if ($db_link->query($dessert_sql) === TRUE) {
                }
            }
        }
    }
    function InsertNewGericht($kurz, $name, $fleischlos, $ImgName, $kcal, $Zutaten, $Allergene_Array) {
        $db_link = $this->DBConnection();
        $ImgPath = 'http://10.64.19.16/Speiseplan 2/Essensplan-2023/FoodPics/' . $ImgName;
        $sql = "INSERT INTO gerichte (GerichtName, GerichtNameKurz, fleischlos, BildLink, kcal, Zutaten) VALUES ('$name', '$kurz', '$fleischlos', '$ImgPath', '$kcal', '$Zutaten')";
        if ($db_link->query($sql) === TRUE) {
            $sql_id = "SELECT GerichtID FROM gerichte WHERE GerichtName = '$name'";
            $db_erg = mysqli_query($db_link, $sql_id);
            while ($row = mysqli_fetch_assoc($db_erg)) {
                $id = $row["GerichtID"];
            }
            for ($i = 0; $i < count($Allergene_Array); $i++) {
                $Allergene = $Allergene_Array[$i];
                $sql_zutaten = "INSERT INTO gerichte_allergene (GerichtID, AllergeneID) VALUES ('$id', '$Allergene')";
                if ($db_link->query($sql_zutaten) === TRUE) {
                }
            }
        }
        mysqli_close($db_link);
    }
    function PDFGetAllergene() {
        $db_link = $this->DBConnection();
        $sql = "SELECT * FROM allergene";

        $db_erg = mysqli_query($db_link, $sql);
        $data = array();

        while ($row = mysqli_fetch_assoc($db_erg)) {
            $gericht = array(
                "id" => $row["AllergeneID"],
                "Name" => $row["AllergikumName"],
                "Text" => $row["Beschreibung"]
            );
            $data[] = $gericht;
        }

        mysqli_close($db_link);
        return $data;
    }
    function UpdateDateFromGericht($Date, $GerichtID) {
        $db_link = $this->DBConnection();
        $sql = "UPDATE gerichte SET Date = '$Date' WHERE GerichtID = '$GerichtID'";
        if ($db_link->query($sql) === TRUE) {
            mysqli_close($db_link);
        }
    }
}