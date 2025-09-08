
Date.prototype.getWeekNumber = function() {
    var date = new Date(Date.UTC(this.getFullYear(), this.getMonth(), this.getDate()));
    var dayNum = date.getUTCDay() || 7;
    date.setUTCDate(date.getUTCDate() + 4 - dayNum);
    var yearStart = new Date(Date.UTC(date.getUTCFullYear(), 0, 1));
    return Math.ceil((((date - yearStart) / 86400000) + 1) / 7)
}
const Heute = new Date;
var DatumBerechnung = Heute;
var Wochenausgraung = Heute.toString().slice(0, 3);
var lastClicked = "8005874"
var StartDatum = new Date(DatumBerechnung.setDate(DatumBerechnung.getDate() - DatumBerechnung.getDay() + 1)).toUTCString().slice(5, 7);
var EndDatum = new Date(DatumBerechnung.setDate(DatumBerechnung.getDate() - DatumBerechnung.getDay() + 7)).toUTCString().slice(5, 16);
var KW = Heute.getWeekNumber();
let AuswlAllerie = 1000 //Overlay Position
// Assigns the correct color for the calorie value to the borders of the cells
function KalorienAmpel(td_id) {

    var calreturn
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
            $(td_id).css("border", "0.6vw  solid gray");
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
    var Farbe = ""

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
        url: '../../Essensplan-2023/UserWebsite/PHP/OverlayAktualisieren.php',
        type: 'POST',
        data: {kw: kw},
        success: function (DataArray) {
            // console.log(DataArray)
            var DataArray = JSON.parse(DataArray);
            $("#OverlayTitle").text(Tag);
            $("#OverlayBild").attr("src", DataArray[ID]["imgSrc"]);
            $("#OverlayGerichtName").text(DataArray[ID]["gericht"]);
            $("#OverlayZutaten").text(DataArray[ID]["Zutaten"]);

            $.ajax({
                url: '../../Essensplan-2023/UserWebsite/PHP/DessertArray.php',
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
                url: '../UserWebsite/PHP/AllergeneArray.php',
                type: 'POST',
                data: { GerichtID: DataArray[ID]["gerichtID"] },
                success: function (AllergeneArray) {
                    var AllergeneArray = JSON.parse(AllergeneArray)

                    // console.log(AllergeneArray)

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
        }
    });



}

function OpenDB() {
    $("#Speiseplan, #Legende, .FlexThatTape, #Überschrift").css("display", "none");
    $("html, body").css("overflow", "visible");

    $("#ILikeTrains, #Überschrift2").css("display", "revert");
}

function OpenSP() {
    $("#ILikeTrains, #Überschrift2").css("display", "none");
    $("html, body").css("overflow", "hidden");

    $("html, body").animate({ scrollTop: 0 }, 1);

    $("#Speiseplan, #Legende, .FlexThatTape, #Überschrift").css("display", "revert");
}

var lastCheck = 0
var checked = false
let dbAll = Array();
async function test() {
    const tbChecks = 15
    if (Math.floor((new Date() - lastCheck) / 1000) < tbChecks) {
        // console.log("last check was not less than ", tbChecks, "seconds ago, please wait")
        return
    }

    let ausprobieren

    try {
        ausprobieren = JSON.parse(await callAPI())
        lastCheck = new Date()
        // console.log(ausprobieren)
    }
    catch (error) {
        console.error('Oops, something went wrong:', error)
        $(".connections").css("display", "none")
        $(".headline").css("display", "none")
        $(".navigation").css("display", "none")
        $(".filter").css("display", "none")
        $("#errorField").css("display", "block")
        $("#errorField > p").text(error.toString())
        return
    }

    let apiResponse = ausprobieren
    let dbTrains = Array();
    let dbBuses = Array();
    dbAll = Array();

    for (let i = 0; i < apiResponse.length; i++) {
        var temp = Array(12);
        if (apiResponse[i].prognosedPlatform == undefined) {
            temp[0] = apiResponse[i].plannedPlatform;
        }
        else {
            temp[0] = apiResponse[i].prognosedPlatform;
        }
        if (temp[0] == null) {
            temp[0] = "1"
        }
        temp[1] = apiResponse[i].line.name;
        temp[2] = apiResponse[i].direction;
        temp[3] = apiResponse[i].plannedWhen;
        //temp[3]= "2024-03-20T14:00:00+01:00";
        if (apiResponse[i].delay == null) {
            temp[4] = 0
        } else {
            temp[4] = apiResponse[i].delay / 60
        }
        if (apiResponse[i].cancelled !== undefined) {
            temp[5] = apiResponse[i].cancelled
        } else if (apiResponse[i].remarks.code == "journey-cancelled") {
            temp[5] = true
        } else {
            temp[5] = false
        }
        if (apiResponse[i].prognosedWhen == undefined) { temp[6] = null; }
        else { temp[6] = apiResponse[i].prognosedWhen; }
        temp[7] = apiResponse[i].line.mode
        temp[8] = apiResponse[i].line.fahrtNr
        temp[9] = apiResponse[i].stop.name
        temp[10] = apiResponse[i].tripId
        if (!apiResponse[i].line.operator) apiResponse[i].line.operator = ""
        switch (apiResponse[i].line.operator.id) {
            case "db-regio-ag-nord":
                temp[11] = "./IMG/dbLogo.png"
                break;
            case "db-fernverkehr-ag":
                temp[11] = "./IMG/iceLogo.png"
                break;
            case "erixx":
                temp[11] = "./IMG/erixxLogo.png"
                break;
            case "autokraft":
                temp[11] = "./IMG/autokraftLogo.png"
                break;
            case "nordbahn":
                temp[11] = "./IMG/nordbahnLogo.png"
                break;
            case "s-bahn-hamburg":
                temp[11] = "./IMG/sBahnLogo.png"
                break;
            case "metronom":
                temp[11] = "./IMG/metronomLogo.png"
                break;
            case "nahreisezug":
                switch (apiResponse[i].line.adminCode) {
                    case "ak_SVL":
                        temp[11] = "./IMG/svlLogo.png"
                        break;
                    case "hvvhha":
                        temp[11] = "./IMG/hvvLogo.png"
                        break;
                    case "hvvHHA":
                        temp[11] = "./IMG/hvvLogo.png"
                        break;
                    case "hvvVHH":
                        temp[11] = "./IMG/hvvLogo.png"
                        break;
                    case "hvv001": //U-Bahn
                        temp[11] = "./IMG/hochbahnLogo.png"
                        break;
                    case "akKVGK":
                        temp[11] = "./IMG/kvgLogo.png"
                        break;
                    case "ak_VKP":
                        temp[11] = "./IMG/vkpLogo.png"
                        break;
                    case "ak_AK_":
                        temp[11] = "./IMG/autokraftLogo.png"
                        break;
                    case "akSFKK":
                        temp[11] = "./IMG/sfkLogo.png"
                        break;
                }
                break;
        }

        if (temp[7] == "bus") {
            dbBuses.push(temp);
        } else if (temp[7] == "train") {
            dbTrains.push(temp);
        }
        dbAll.push(temp)
    }

    dbAll.sort((a, b) => { return Date.parse(a[3]) - Date.parse(b[3])})
    dbTrains.sort((a, b) => { return Date.parse(a[3]) - Date.parse(b[3])})
    dbBuses.sort((a, b) => { return Date.parse(a[3]) - Date.parse(b[3])})

    const connectionsCount = 50

    for (let index = 0; index < connectionsCount; index++) {
        if ($("#Tconnection" + index).hasClass("connection-canceled")) {
            $("#Tconnection" + index).removeClass("connection-canceled")
            $("#Tdelay" + index).css("display", "none")
            $("#Tdelay" + index).text("")
            $("#Ttarget" + index).css("color", "rgb(250, 160, 0)")
            $("#Tplatform" + index).css("color", "rgb(0, 100, 255)")
        }
        if ($("#Bconnection" + index).hasClass("connection-canceled")) {
            $("#Bconnection" + index).removeClass("connection-canceled")
            $("#Bdelay" + index).css("display", "none")
            $("#Bdelay" + index).text("")
            $("#Btarget" + index).css("color", "rgb(250, 160, 0)")
            $("#Bplatform" + index).css("color", "rgb(0, 100, 255)")
        }
        $("#Bicon" + index).removeAttr("src")
        $("#Ticon" + index).removeAttr("src")
    }
    for (let index = 0; index < connectionsCount; index++) {
        if ($("#connection" + index).hasClass("connection-canceled")) {
            $("#connection" + index).removeClass("connection-canceled")
            $("#delay" + index).css("display", "none")
            $("#delay" + index).text("")
            $("#target" + index).css("color", "rgb(250, 160, 0)")
            $("#platform" + index).css("color", "rgb(0, 100, 255)")
        }
        $("#icon" + index).removeAttr("src")
    }

    if (dbTrains.length < connectionsCount) {
        for (let index = dbTrains.length; index < connectionsCount; index++) {
            $("#Tconnection" + index).css("display", "none")
        }
    }
    else {
        for (let index = 0; index < connectionsCount; index++) {
            $("#Tconnection" + index).css("display", "flex")
        }
    }

    if (dbBuses.length < connectionsCount) {
        for (let index = dbBuses.length; index < connectionsCount; index++) {
            $("#Bconnection" + index).css("display", "none")
        }
    }
    else {
        for (let index = 0; index < connectionsCount; index++) {
            $("#Bconnection" + index).css("display", "flex")
        }
    }

    if (dbAll.length < connectionsCount) {
        for (let index = dbAll.length; index < connectionsCount; index++) {
            $("#connection" + index).css("display", "none")
        }
    }
    else {
        for (let index = 0; index < connectionsCount; index++) {
            $("#connection" + index).css("display", "flex")
        }
    }

    for (let index = 0; index < dbTrains.length; index++) {

        // dbTrains[index][0]
        let time = dbTrains[index][3].toString().substring(11).substring(0, 5)
        $('#Tdeparture' + index).text(time)
        let target = dbTrains[index][2]

        $('#Ttarget' + index).text(target)

        if (dbTrains[index][4] != null && dbTrains[index][4] > 0) {
            $("#Tdelay" + index).text(dbTrains[index][4] + " min Verspätung")
            if (dbTrains[index][6] != null) {
                $('#Tdeparture' + index).text(dbTrains[index][6].toString().substring(11, 16))
                $("#Tplanned" + index).text(dbTrains[index][3])
            }
            else {
                $("#Tplanned" + index).css("display", "none")
            }
        }
        else {
            $("#Tdelay" + index).css("display", "none")
            $("#Tplanned" + index).css("display", "none")
        }

        if (dbTrains[index][5] == true) {
            $("#Tdelay" + index).css("display", "flex")
            $("#Tdelay" + index).text("Fällt aus")
            $("#Tconnection" + index).addClass("connection-canceled")
            $("#Ttarget" + index).css("color", "var(--clr-hover)")
            $("#Tplatform" + index).css("color", "var(--clr-hover)")
        }

        $('#Tplatform' + index).text('Gleis ' + dbTrains[index][0]);
        $('#Ttrain' + index).text(dbTrains[index][1]);

        if (dbTrains[index][8]) $("#Tnumber" + index).text("Fahrt: " + dbTrains[index][8])
        if (dbTrains[index][9]) { $("#Tsection" + index).text(dbTrains[index][9].split(",")[0]) }
        // else { // console.log("no section was found") }

        $("#Ticon" + index).attr("src", dbTrains[index][11])
    }

    // console.log("dbTrains:", dbTrains);


    for (let index = 0; index < dbBuses.length; index++) {
        // dbBuses[index][0]
        let time

        time = dbBuses[index][3].toString().substring(11).substring(0, 5)
        $('#Bdeparture' + index).text(time)

        let target = dbBuses[index][2]

        $('#Btarget' + index).text(target)

        if (dbBuses[index][4] != null && dbBuses[index][4] > 0) {
            $("#Bdelay" + index).text(dbBuses[index][4] + " min Verspätung")
            if (dbBuses[index][6] != null) {
                $('#Bdeparture' + index).text(dbBuses[index][6].toString().substring(11, 16))
                $("#Bplanned" + index).text(dbBuses[index][3])
            }
            else {
                $("#Bplanned" + index).css("display", "none")
            }
        }
        else {
            $("#Bdelay" + index).css("display", "none")
            $("#Bplanned" + index).css("display", "none")
        }

        if (dbBuses[index][5] == true) {
            $("#Bdelay" + index).css("display", "flex")
            $("#Bdelay" + index).text("Fällt aus")
            $("#Bconnection" + index).addClass("connection-canceled")
            $("#Btarget" + index).css("color", "var(--clr-hover)")
            $("#Bplatform" + index).css("color", "var(--clr-hover)")
        }

        $('#Bplatform' + index).text(dbBuses[index][1].substring(0, 3).replace(/\s/g, ""));
        $('#Btrain' + index).text(dbBuses[index][1].substring(3).replace(/\s/g, ""));

        if (dbBuses[index][8]) $("#Bnumber" + index).text("Fahrt: " + dbBuses[index][8])
        if (dbBuses[index][9]) { $("#Bsection" + index).text(dbBuses[index][9].split(",")[0]) }
        // else { // console.log("no section was found") }

        $("#Bicon" + index).attr("src", dbBuses[index][11])
    }

    // console.log("dbBusses:", dbBuses);


    for (let index = 0; index < dbAll.length; index++) {
        // dbAll[index][0]
        let time

        time = dbAll[index][3].toString().substring(11).substring(0, 5)
        $('#departure' + index).text(time)

        let target = dbAll[index][2]

        $('#target' + index).text(target)

        if (dbAll[index][4] !== null && dbAll[index][4] > 0) {
            $("#delay" + index).text(dbAll[index][4] + " min Verspätung")
            if (dbAll[index][6] != null) {
                $('#departure' + index).text(dbAll[index][6].toString().substring(11, 16))
                $("#planned" + index).text(time)
            }
            else {
                $("#planned" + index).css("display", "none")
            }
        }
        else {
            $("#delay" + index).css("display", "none")
            $("#planned" + index).css("display", "none")
        }

        if (dbAll[index][5] == true) {
            $("#delay" + index).css("display", "flex")
            $("#delay" + index).text("Fällt aus")
            $("#connection" + index).addClass("connection-canceled")
            $("#target" + index).css("color", "var(--clr-hover)")
            $("#platform" + index).css("color", "var(--clr-hover)")
        }

        if (dbAll[index][7] == "train") {
            $('#platform' + index).text('Gleis ' + dbAll[index][0]);
            $('#train' + index).text(dbAll[index][1]);
        }
        else if (dbAll[index][7] == "bus") {
            $('#platform' + index).text(dbAll[index][1].substring(0, 3).replace(/\s/g, ""));
            $('#train' + index).text(dbAll[index][1].substring(3).replace(/\s/g, ""));
        }
        else if (dbAll[index][7] == "watercraft") {
            $("#platform" + index).text("Steg " + dbAll[index][0])
        }

        if (dbAll[index][8]) { $("#number" + index).text("Fahrt: " + dbAll[index][8]) }
        if (dbAll[index][9]) { $("#section" + index).text(dbAll[index][9].split(",")[0]) }
        // else { // console.log("no section was found") }

        $("#icon" + index).attr("src", dbAll[index][11])
    }

    // console.log("dbAll:", dbAll);
    // console.log("lastCheck:", lastCheck)

    // console.log("1time:", new Date(Date.parse(dbAll[0][3])).toString())
    // console.log("2time:", new Date(Date.parse(dbAll[0][3]) + 120000).toString())
    // console.log("3time:", Math.floor(new Date(Date.parse(dbAll[0][3]) + 120000)))
    // console.log("4time:", Date.now())
}

function startCheck() {
    setTimeout(() => {
        if (Math.floor(new Date(Date.parse(dbAll[0][3]) + 120000)) < Date.now()) {
            // console.log("5time:", true)
            // console.log("6time: Der ", dbAll[0][7].substring(0, 1).toUpperCase() + dbAll[0][7].substring(1), " nach ", dbAll[0][2], " ist um ", dbAll[0][3].substring(11).substring(0, 5), " Uhr abgefahren. Ausgeführt um ", new Date().toTimeString().substring(0, 5))
            test()
        }
        else {
            // console.log("5time:", false)
        }
        startCheck()
    }, 30000)
}

function addEventListeners() {
    const options = document.getElementById("stations").children
    for (let i = 0; i < options.length; i++) {
        options[i].addEventListener("click", () => {
            if (lastClicked != options[i].value) {
                lastClicked = options[i].value
                lastCheck = 0
                test()
            }
        })
    }
}

function callAPI() {
    return $.ajax({
        url: './XML/BackendAPI.php', // Your PHP script URL
        type: 'POST',
        data: { station: document.getElementById("stations").value }, // Send the selected value as 'station' in POST data
    });
}

function openAll() {
    $("#bus").css("display", "none")
    $("#train").css("display", "none")
    $("#all").css("display", "flex")

    $("#trainButton").removeClass("active");
    $("#busButton").removeClass("active");
    $("#allButton").addClass("active");
}
function openTrain() {
    $("#train").css("display", "flex")
    $("#bus").css("display", "none")
    $("#all").css("display", "none")

    $("#trainButton").addClass("active");
    $("#busButton").removeClass("active");
    $("#allButton").removeClass("active");

}
function openBus() {
    $("#train").css("display", "none")
    $("#bus").css("display", "flex")
    $("#all").css("display", "none")

    $("#trainButton").removeClass("active");
    $("#busButton").addClass("active");
    $("#allButton").removeClass("active");
}

function openLink(link, target) {
    const a = document.createElement("a")
    a.href = link
    if (target) a.target = target
    a.click()
}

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

    var td_ids = Array("#Mon_Veg", "#Mon_Fle", "#Die_Veg", "#Die_Fle", "#Mit_Veg", "#Mit_Fle", "#Don_Veg", "#Don_Fle", "#Fre_Veg", "#Fre_Fle", "#Sam_Veg", "#Sam_Fle", "#Son_Veg", "#Son_Fle");

    for (var i = 0; i < td_ids.length; i++) {
        KalorienAmpel(td_ids[i]);
    }

    // close Overlay view
    $(document).mouseup(function (overlay) {
        if ($(overlay.target).closest(".Overlay").length === 0) {
            $(".Overlay").css("scale", "0")
        }
    });

    test()
    startCheck()
    addEventListeners()

    // Hard refresh page after 1h
    setTimeout(function () { location.reload(true) }, 3600000);
});