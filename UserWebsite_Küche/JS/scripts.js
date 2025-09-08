function OpenOverlay_küche(ID, kw) {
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
        url: '../UserWebsite/PHP/OverlayAktualisieren.php',
        type: 'POST',
        data: { kw: kw },
        success: function (DataArray) {
            var DataArray = JSON.parse(DataArray)
            // console.log(DataArray);

            $("#OverlayTitle").text(Tag)
            $("#OverlayGerichtName").text(DataArray[ID]["gericht"]);
            $("#OverlayBild").attr("src", DataArray[ID]["imgSrc"]);
            $("#OverlayZutaten").text(DataArray[ID]["Zutaten"]);

            $.ajax({
                url: '../UserWebsite/PHP/DessertArray.php',
                type: 'POST',
                data: { TagesID: DataArray[ID]["id"] },
                success: function (DessertArray) {
                    var DessertArray = JSON.parse(DessertArray)

                    // console.log(DessertArray)

                    var output = "";
                    for (var d = 0; d < DessertArray.length; d++) {
                        if (d === DessertArray.length - 1) {
                            output += DessertArray[d]["name"];
                        } else {
                            output += DessertArray[d]["name"] + ", ";
                        }
                    }
                    $("#OverlayDessert").text(output)
                },
            });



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
            }

            $("#Overlaykcal").css("background-color", Farbe)
            $("#Overlaykcal").text(DataArray[ID]["kcal"])


            $.ajax({
                url: '../UserWebsite/PHP/AllergeneArray.php',
                type: 'POST',
                data: { GerichtID: DataArray[ID]["gerichtID"] },
                success: function (AllergeneArray) {
                    var AllergeneArray = JSON.parse(AllergeneArray)

                    // console.log(AllergeneArray)

                    var output = "";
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
        },
        error: function (xhr, status, error) {
            console.error("An error occurred:", error);
            console.log("XHR object:", xhr);
            console.log("Status:", status);
        },
    });
};

function OpenPDF(kw) {
    window.location.href = "http://10.64.19.16/Speiseplan%202/Essensplan-2023/PdfConverter/ToPdf-Vorschau.php?kw=" + kw
};

function OpenBackend(kw) {
    window.location.href = "http://10.64.19.16/Speiseplan%202/Essensplan-2023/BackEndsite/BackEnd_Speiseplan.php?kw=" + kw;
};
