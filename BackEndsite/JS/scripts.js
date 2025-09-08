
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


// Assigns the correct color for the calorie value to the borders of the cells
function KalorienAmpel(td_id) {
    let calreturn
    $(".cal").each(function () {
        $text = $(this).text();
        $cal = $text.split(" ")[2];
        // console.log($cal);

        if ($(td_id).has(this).length > 0) {
            // console.log(parseInt($cal));
            check = true
            calreturn = parseInt($cal);
        }
    })

    switch (true) {
        case calreturn > 0 && calreturn < 891:
            $(td_id).css("border", "11px solid rgba(60,200,0,0.7)");
            break;
        case calreturn > 890 && calreturn < 1249:
            $(td_id).css("border", "11px solid rgba(246, 255, 0,0.8)");
            break;
        case calreturn > 1250:
            $(td_id).css("border", "11px solid rgba(255,0,0,0.62)");
            break;
        default:
            $(td_id).css("border", "11px solid gray");
            break;
    }
}

// OnClick/OnTapp functions for the detailed editing overlay
function OpenOverlay(count, kw) {
    var count2 = count + 1;

    var Farbe = "";
    // console.log('Count value:', count);
    $.ajax({
        url: '../UserWebsite/PHP/OverlayAktualisieren.php',
        type: 'POST',
        data: {kw: kw},
        success: function (DataArray) {
            var DataArray = JSON.parse(DataArray)
            // console.log('Count value:', count);
            // console.log('Count value2:', count2);
            // console.log('hier: ')
            // console.log(DataArray)
            // console.log('Count value:', count);
            $("#OverlayGerichtNameBackend" + count2).text(DataArray[count]["gericht"]);
            $("#OverlayZutaten" + count2).text(DataArray[count]["Zutaten"]);
            $("#OverlayBildBackend" + count2).attr("src", DataArray[count]["imgSrc"]);

            switch (true) {
                case DataArray[count]["kcal"] > 0 && DataArray[count]["kcal"] < 891:
                    Farbe = "rgba(60,200,0,0.7)";
                    break;
                case DataArray[count]["kcal"] > 890 && DataArray[count]["kcal"] < 1249:
                    Farbe = "rgba(246, 255, 0,0.8)";
                    break;
                case DataArray[count]["kcal"] > 1250:
                    Farbe = "rgba(255,0,0,0.62)";
                    break;
            }

            $("#OverlaykcalBackend" + count2).css("background-color", Farbe)
            $("#OverlaykcalBackend" + count2).text(DataArray[count]["kcal"])


            $.ajax({
                url: '../UserWebsite/PHP/AllergeneArray.php',
                type: 'POST',
                data: { GerichtID: DataArray[count]["gerichtID"] },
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
                    $("#OverlayAllergeneBackend" + count2).text(output)

                }
            });
        }
    });

    $("#Overlay" + count2).css("scale", "1")

    countToDay = ["Mon_Veg", "Mon_Fle", "Die_Veg", "Die_Fle", "Mit_Veg", "Mit_Fle", "Don_Veg", "Don_Fle", "Fre_Veg", "Fre_Fle", "Sam_Veg", "Sam_Fle", "Son_Veg", "Son_Fle"]
    dessertList = ["Kuchen", "Pudding", "Joghurt", "Eis", "Obstbar", "Salatbar"];


    for (let ID = 0; ID < dessertList.length; ID++) {
        if (count2 % 2 != 1) {
            if ($("#" + countToDay[count2]).find("#dessertID" + dessertList[ID]).length > 0 || $("#" + countToDay[count2 + 1]).find("#dessertID" + dessertList[ID]).length > 0) {
                $('#' + dessertList[ID] + count2).prop('checked', true);
            }
            else {
                $('#' + dessertList[ID] + count2).prop('checked', false);
            }
        }
        else {
            if ($("#" + countToDay[count2]).find("#dessertID" + dessertList[ID]).length > 0 || $("#" + countToDay[count2 - 1]).find("#dessertID" + dessertList[ID]).length > 0) {
                $('#' + dessertList[ID] + count2).prop('checked', true);
            }
            else {
                $('#' + dessertList[ID] + count2).prop('checked', false);
            }
        }
    }
}

function OpenEdit() { $(edit_overlay).css("scale", "1"); }

function AddAllergene(id) {
    let Allergeneid = $("#AllergenInput_edit" + id).val();

    if (Allergeneid != 0) {
        let Allergene = $("#AllergenInput_edit" + id + " option:selected").text();
        let new_selected_allergene;
        let new_selected_ids;
        let selected_allergene = $("#AllergenAufgelistet" + id).text();
        let selected_ids = $("#edit_Allergene_IdsAufgelistet" + id).val();

        if (!selected_ids.includes(Allergeneid)) {
            new_selected_allergene = selected_allergene + Allergene + ", ";
            $("#AllergenAufgelistet" + id).text(new_selected_allergene);

            new_selected_ids = selected_ids + Allergeneid + ", ";
            $("#edit_Allergene_IdsAufgelistet" + id).attr("value", new_selected_ids);
        }
    }
}

function DelAllergene(id) {
    let Allergeneid = $("#AllergenInput_edit" + id).val();

    if (Allergeneid != 0) {
        let Allergene = $("#AllergenInput_edit" + id + " option:selected").text();
        let new_selected_allergene;
        let new_selected_ids;
        let selected_allergene = $("#AllergenAufgelistet" + id).text();
        let selected_ids = $("#edit_Allergene_IdsAufgelistet" + id).val();

        if (selected_ids.includes(Allergeneid)) {
            new_selected_allergene = selected_allergene.replace(Allergene + ", ", '')
            $("#AllergenAufgelistet" + id).text(new_selected_allergene);

            new_selected_ids = selected_ids.replace(Allergeneid + ", ", '')
            $("#edit_Allergene_IdsAufgelistet" + id).attr("value", new_selected_ids);
        }
    }
}

function FormCheck(id) {
    if ($('#GerichtInput' + id).val() == '') {
        $('#EmptyWarning' + id).css('display', 'block');
    };
}

// all: all divs which can be showen
// trigger: the id of the element who trigger the function
// id_text: id of a unique div without number
function OpenSpecialDiv(all, trigger, id_text) {
    let id = $(trigger).val();

    $(all).css("display", "none");
    $(id_text + id).css("display", "block");
}

function GerichtEditOverlayNextPage(){
    const fields = ['#edit_gerichte_new', '#edit_gerichte_edit']

    if (Gerichtletiable + 1 != fields.length) {
        Gerichtletiable += 1;
        for (let i = 0; i < fields.length; i++) {
            $(fields[i]).css("display", "none");
        }

        $(fields[Gerichtletiable]).css("display", "block");
    } else {
        Gerichtletiable = 0;
        for (let i = 0; i < fields.length; i++) {
            $(fields[i]).css("display", "none");
        }

        $(fields[Gerichtletiable]).css("display", "block");
    }
}

//heilights the current day, can be called multiple times
function MarkDay() {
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
}

// Reload the page after 10min of inactivity
let reloadTimer;
function startReloadTimer() {
    reloadTimer = setTimeout(reloadPage, 600000); // Set the timer for 600000 milliseconds (10 minutes)
}
function reloadPage() {
    location.reload(true); // This reloads the page
}
function resetReloadTimer() {
    clearTimeout(reloadTimer); // Clear the previous timer
    startReloadTimer(); // Start a new timer
}

function openPDF(KW) {
    window.location.href = "../PdfConverter/ToPdf-Vorschau.php?kw=" + KW;
}
////Main////
$(document).ready(function () {

    // Start the initial timer when the page loads
    startReloadTimer();
    // Listen for user activity events
    document.addEventListener('mousemove', resetReloadTimer);
    document.addEventListener('keydown', resetReloadTimer);
    document.addEventListener('click', resetReloadTimer);


    Gerichtletiable = 0;
    Zutatletiable = 0;

    //mark current day
    MarkDay();

    $(".chosen-select").chosen();

    $("#Plan").css("background-color", "white");


    let td_ids = Array("#Mon_Veg", "#Mon_Fle", "#Die_Veg", "#Die_Fle", "#Mit_Veg", "#Mit_Fle", "#Don_Veg", "#Don_Fle", "#Fre_Veg", "#Fre_Fle", "#Sam_Veg", "#Sam_Fle", "#Son_Veg", "#Son_Fle");
    for (let i = 0; i < td_ids.length; i++) {
        KalorienAmpel(td_ids[i]);
    }

    $(document).mouseup(function (e) {
        if ($(e.target).closest(".Overlay").length === 0) {
            $(".Overlay").hide();
            $(".Overlay").css("scale", "0")
        }
        if ($(e.target).closest(".flex_gericht_wrap_box").length === 0) {
            $(".flex_gericht_wrap_box").hide();
        }
        if ($(e.target).closest(".gericht_boxes").length === 0) {
            $(".gericht_boxes").hide();
            $("#flex_gericht_boxes").hide();
        }
    });
    $("#QImg").click(function() {
        window.open("../Wiki/Wiki_Seite.php", "_blank");
    })
});

