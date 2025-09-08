
Date.prototype.getWeekNumber = function () {
    let date = new Date(Date.UTC(this.getFullYear(), this.getMonth(), this.getDate()));
    let dayNum = date.getUTCDay() || 7;
    date.setUTCDate(date.getUTCDate() + 4 - dayNum);
    let yearStart = new Date(Date.UTC(date.getUTCFullYear(), 0, 1));
    return Math.ceil((((date - yearStart) / 86400000) + 1) / 7)
};

const Heute = new Date;
let DatumBerechnung = Heute;
let Wochenausgraung = Heute.toString().slice(0, 3);

let StartDatum = new Date(DatumBerechnung.setDate(DatumBerechnung.getDate() - DatumBerechnung.getDay() + 1)).toUTCString().slice(5, 7);
let EndDatum = new Date(DatumBerechnung.setDate(DatumBerechnung.getDate() - DatumBerechnung.getDay() + 7)).toUTCString().slice(5, 16);
let KW = Heute.getWeekNumber();

//OverlayAnimation
let AuswlAllerie = 1000 //Overlay Position
let preventOverlab = true; // true = up, false = down


// Assigns the correct color for the calorie value to the borders of the cells
function KalorienAmpel(td_id) {

    let calreturn
    $(".cal").each(function () {
        $text = $(this).text();
        $cal = $text.split(" ")[2];

        if ($(td_id).has(this).length > 0) {
            check = true
            calreturn = parseInt($cal);
        }
    })

    // Use a switch statement to set the border color based on the calorie value
    switch (true) {
        case calreturn > 0 && calreturn < 891:
            $(td_id).css("border", "0.6vw solid rgba(60,200,0,0.7)");
            break;
        case calreturn > 890 && calreturn < 1249:
            $(td_id).css("border", "0.6vw solid rgba(246, 255, 0,0.8)");
            break;
        case calreturn > 1250:
            $(td_id).css("border", "0.6vw solid rgba(255,0,0,0.62)");
            break;
        default:
            $(td_id).css({"border": "0.6vw solid gray"});
            $(td_id + ' .kcal_al').css("display", "none");
            break;
    }
}

//// Alergene Beschreibung öffnen ////
function AlergeneText(AID, TID) {
    if (!AID == AuswlAllerie) {
        $(".AllergeneText").css("display", "none")
        $("#AllergeneText" + AID + "-" + TID).css("display", "block")
        AuswlAllerie = AID
    }
    else {
        $(".AllergeneText").css("display", "none")
        $("#AllergeneText" + AID + "-" + TID).css("display", "none")
        AuswlAllerie = 0
    }
}

function OpenOverlay(ID, kw) {
    var Tag = "";
    var Farbe = "";

    switch (ID) {
        case 0:
            Tag = "Montag - Vegetarisch";
            break;
        case 1:
            Tag = "Montag - Fleisch";
            break;

        case 2:
            Tag = "Dienstag - Vegetarisch";
            break;
        case 3:
            Tag = "Dienstag - Fleisch";
            break;

        case 4:
            Tag = "Mittwoch - Vegetarisch";
            break;
        case 5:
            Tag = "Mittwoch - Fleisch";
            break;

        case 6:
            Tag = "Donnerstag - Vegetarisch";
            break;
        case 7:
            Tag = "Donnerstag - Fleisch";
            break;

        case 8:
            Tag = "Freitag - Vegetarisch";
            break;
        case 9:
            Tag = "Freitag - Fleisch";
            break;

        case 10:
            Tag = "Samstag - Vegetarisch";
            break;
        case 11:
            Tag = "Samstag - Fleisch";
            break;

        case 12:
            Tag = "Sonntag - Vegetarisch";
            break;
        case 13:
            Tag = "Sonntag - Fleisch";
            break;
    }

    $.ajax({
        url: './Essensplan-2023/UserWebsite/PHP/OverlayAktualisieren.php',
        type: 'POST',
        data: { kw: kw },
        success: function (DataArray) {

            var DataArray = JSON.parse(DataArray)
            // console.log("Whole Array: " + DataArray)

            $("#OverlayTitle").text(Tag)
            $("#OverlayGerichtName").text(DataArray[ID]["gericht"]);
            $("#OverlayBild").attr("src", DataArray[ID]["imgSrc"]);
            $("#OverlayZutaten").text(DataArray[ID]["Zutaten"]);

            $.ajax({
                url: './Essensplan-2023/UserWebsite/PHP/DessertArray.php',
                type: 'POST',
                data: { TagesID: DataArray[ID]["id"] },
                success: function (DessertArray) {
                    var DessertArray = JSON.parse(DessertArray)
                    // console.log("Dessert Array: " + DessertArray)

                    if (0 < DessertArray.length) { var output = "Dessert: "; }
                    else { var output = ""; }

                    for (var d = 0; d < DessertArray.length; d++) {
                        if (d === DessertArray.length - 1) {
                            output += DessertArray[d]["name"];
                        } else {
                            output += DessertArray[d]["name"] + ", ";
                        }
                    }
                    $("#OverlayDessert").text(output)
                }
            });

            $("#Overlaykcal").text("Kcal: " + DataArray[ID]["kcal"])
            switch (true) {
                case DataArray[ID]["kcal"] > 0 && DataArray[ID]["kcal"] < 891:
                    Farbe = "rgba(60,200,0,0.7)";
                    break;
                case DataArray[ID]["kcal"] > 890 && DataArray[ID]["kcal"] < 1249:
                    Farbe = "rgba(246, 255, 0,0.8)";
                    break;
                case DataArray[ID]["kcal"] > 1250:
                    Farbe = "rgba(255,0,0,0.62)";
                    break;
                default:
                    $("#Overlaykcal").text("")
            }
            $("#Overlaykcal").css("background-color", Farbe)


            $.ajax({
                url: './Essensplan-2023/UserWebsite/PHP/AllergeneArray.php',
                type: 'POST',
                data: { GerichtID: DataArray[ID]["gerichtID"] },
                success: function (AllergeneArray) {
                    // console.log("Allergene Array: " + AllergeneArray)
                    var AllergeneArray = JSON.parse(AllergeneArray)
                    // console.log("Allergene Array: " + AllergeneArray)


                    if (0 < AllergeneArray.length) { var output = "Allergene: "; }
                    else { var output = ""; }

                    for (var d = 0; d < AllergeneArray.length; d++) {
                        if (d === AllergeneArray.length - 1) {
                            output += AllergeneArray[d]["allergeneName"];
                        } else {
                            output += AllergeneArray[d]["allergeneName"] + ", ";
                        }
                    }
                    $("#OverlayAllergene").text(output)

                }
            });

            $("#Overlay").css("scale", "1")
            $("Table").css("filter", "blur(0.1rem)")
        }
    });



}


function OpenPDF(kw) {
    window.location.href = "http://10.64.19.16/Speiseplan%202/Essensplan-2023/PdfConverter/ToPdf-Vorschau.php?kw=" + kw
};

////Main////
$(document).ready(function () {
    $("#Plan").css("background-color", "white");
    switch (Wochenausgraung) {
        case "Mon":
            $(".MonRow").css("background-color", "rgb(222, 222, 222)");
            break;
        case "Tue":
            $(".DieRow").css("background-color", "rgb(222, 222, 222)");
            break;
        case "Wed":
            $(".MitRow").css("background-color", "rgb(222, 222, 222)");
            break;
        case "Thu":
            $(".DonRow").css("background-color", "rgb(222, 222, 222)");
            break;
        case "Fri":
            $(".FreRow").css("background-color", "rgb(222, 222, 222)");
            break;
        case "Sat":
            $(".SamRow").css("background-color", "rgb(222, 222, 222)");
            break;
        case "Sun":
            $(".SonRow").css("background-color", "rgb(222, 222, 222)");
            break;
    }

    let td_ids = Array("#Mon_Veg", "#Mon_Fle", "#Die_Veg", "#Die_Fle", "#Mit_Veg", "#Mit_Fle", "#Don_Veg", "#Don_Fle", "#Fre_Veg", "#Fre_Fle", "#Sam_Veg", "#Sam_Fle", "#Son_Veg", "#Son_Fle","#Mon_Veg2", "#Mon_Fle2", "#Die_Veg2", "#Die_Fle2", "#Mit_Veg2", "#Mit_Fle2", "#Don_Veg2", "#Don_Fle2", "#Fre_Veg2", "#Fre_Fle2", "#Sam_Veg2", "#Sam_Fle2", "#Son_Veg2", "#Son_Fle2");

    for (let i = 0; i < td_ids.length; i++) {
        KalorienAmpel(td_ids[i]);
    }

    // close Overlay view
    $(document).mouseup(function (overlay) {
        if ($(overlay.target).closest(".Overlay").length === 0) {
            $(".Overlay").css("scale", "0")
            $("table").css("filter", "blur(0rem)")
        }
    });
});
