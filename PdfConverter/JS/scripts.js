
Date.prototype.getWeekNumber = function () {
    var date = new Date(Date.UTC(this.getFullYear(), this.getMonth(), this.getDate()));
    var dayNum = date.getUTCDay() || 7;
    date.setUTCDate(date.getUTCDate() + 4 - dayNum);
    var yearStart = new Date(Date.UTC(date.getUTCFullYear(), 0, 1));
    return Math.ceil((((date - yearStart) / 86400000) + 1) / 7)
};

const Heute = new Date;
var DatumBerechnung = Heute;
var Wochenausgraung = Heute.toString().slice(0, 3);

var StartDatum = new Date(DatumBerechnung.setDate(DatumBerechnung.getDate() - DatumBerechnung.getDay() + 1)).toUTCString().slice(5, 11);
var EndDatum = new Date(DatumBerechnung.setDate(DatumBerechnung.getDate() - DatumBerechnung.getDay() + 7)).toUTCString().slice(5, 16);
if (KW === undefined){
    var KW = Heute.getWeekNumber();
}
// Inhalte nur Beispiel -> wird Überschrieben Siehe $(document).ready(
var allergieTexte = [ // [Überschrift, Text], [...]
    ["1. Glutenhaltiges Getreide", "Glutenhaltiges Getreide, namentlich Weizen, Roggen, Gerste, Hafer, Dinkel, Karmut oder Hybridstämme davon, sowie daraus hergestellte Erzeugnisse, ausgenommen Glukosesirupe auf Weizenbasis einschließlich Dextrose,Maltodextrine auf Weizenbasis, Glukosesirupe auf Gerstenbasis und Getreide zur Herstellung von alkoholischen Destillaten einschließlich Ethylakohol landwirtschaftlichen Ursprungs."],
    ["2. Krebstiere", "Krebstiere und daraus gewonnene Erzeugnisse."],
    ["3. Eier", "Eier und daraus gewonnene Erzeugnisse."]
];

var colerVals = [];


////Main////
$(document).ready(function () {
    $("#remove").click(function () {window.location.href = `http://10.64.19.16/Speiseplan%202/Essensplan-2023/PdfConverter/ToPdf-Vorschau.php`});
    $("#butÜbernehmen").click(function () {
        var kwEingabe = $("#kwInput").val()
        if (kwEingabe > 53||kwEingabe < 0){
            $("#warningEntry").css("display", "block");
        }
        else{
            window.location.href = `http://10.64.19.16/Speiseplan%202/Essensplan-2023/PdfConverter/ToPdf-Vorschau.php?kw=${kwEingabe}`;
        }
    });
    selectAndIterateTable()
    $('#KW').text(KW);
    $('#StartDatum').text(StartDatum);
    $('#EndDatum').text(EndDatum);
    for (let i = 0; i < jsArray.length; i++) {
        allergieTexte[i] = [jsArray[i]["Name"], jsArray[i]["Text"]];
    }
    //gernerates the pdf file
    function generate() {

        let docString = createDocument().output('datauristring');
        let embedElement = "<embed width='100%' height='100%' src='" + docString + "'/>"
        let output = window.open();

        output.document.open();
        output.document.write(embedElement);
        output.document.close();

        setTimeout(function () {
            window.history.back();
        }, 1000);
    }

    function createTableStructure(doc) {
        // Ensure the element with ID 'Plan' exists
        let elem = document.getElementById('Plan');
        if (!elem) {
            console.error("Element with ID 'Plan' not found.");
            return doc; // Return early if element does not exist
        }
    
        // Convert HTML table to JSON format for autoTable
        let data = doc.autoTableHtmlToJson(elem);
        
        // Check if data is structured correctly
        console.log("Table Data: ", data);
    
        // Create the autoTable
        doc.autoTable(data.columns, data.rows, {
            styles: {
                lineColor: [44, 62, 80],
                lineWidth: 1.5,
                borderColor: [255, 165, 0],
                minCellWidth: 50,
                valign: 'middle',
                overflow: 'linebreak',

            },
            headerStyles: {
                fillColor: [255, 165, 0],
                fontSize: 15,
                textColor: 50,
                cellPadding: 9,
            },
            bodyStyles: {
                cellPadding: 5,
                textColor: 50,
                padding: 10,
                minCellHeight: 20,
            },
            columnStyles: {
                0: { cellWidth: 'auto' }, // Set to a number for fixed width
                1: { cellWidth: 'auto' }, // Auto width
                2: { cellWidth: 'auto' }, // Auto width
            },
            createdCell: function (cell, data) {
                // Check if colerVals is defined and has enough elements
                if (!Array.isArray(colerVals) || colerVals.length < 14) {
                    console.error("colerVals array is not defined or has insufficient colors.");
                    return; // Return early if colors are insufficient
                }
    
                // Assign default color
                const defaultColor = [255, 255, 255]; // White or any other default color
                cell.styles.fillColor = defaultColor;
    
                // Color logic based on row and column indices
                if (data.column.index === 0 && data.row.index < 7) {
                    cell.styles.fillColor = [255, 240, 200]; // Color for first column rows
                } else if (data.column.index === 1) {
                    cell.styles.fillColor = colerVals[data.row.index * 2] || defaultColor; // Color for second column
                } else if (data.column.index === 2) {
                    cell.styles.fillColor = colerVals[data.row.index * 2 + 1] || defaultColor; // Color for third column
                }
            }
        });
    
        return doc; // Return the modified document
    }
    
    function createDocument() {
        let doc = new jsPDF('p', 'pt', 'a4');
        doc.text("Speiseplan Kalenderwoche " + KW, 40, 30);
        doc = createTableStructure(doc);
        doc.addPage();
        doc.setFontSize(10);
        doc.text(createAllergieString(), 30, 30);
        doc.setFont('Lato-Regular', 'normal');
        return doc; // Return the created document
    }

    

    //Converts the Array "allergieTexte" into one  B I G   S T R I N G
    function createAllergieString() {
        var allergieString = "Allergie(Al.)"
        for (let i = 0; i < allergieTexte.length; i++) {
            allergieString = allergieString + "\n"
            for (let x = 0; x < 2; x++) {
                let currentString = formatString(allergieTexte[i][x])
                if (x == 0) {
                    currentString = (i + 1) + ". " + currentString
                }
                allergieString = allergieString + "\n" + currentString

            }
        }

        return allergieString
    }


    $('#pdbutText').html("Ausgewählte Kalenderwoche: " + KW)
    $('#pdbut').click(function (e) {
        e.preventDefault();
        generate();
    });
});



//adds \n after a given chunksize
function formatString(inputString) {
    var maxLineLength = 100;
    let outputString = '';

    for (let i = 0; i < inputString.length; i++) {
        outputString += inputString[i];

        if (outputString.length >= maxLineLength) {


            if (inputString[i] === ' ') {
                outputString = outputString.slice(0, -1);
                outputString += '\n';
                maxLineLength += 100;
            }
            else {
                maxLineLength += 1;
            }

        }

    }

    return outputString;
}



//Cal displays

function selectAndIterateTable() {
    var $table = $('#Plan');
    if ($table.length) {
        var $rows = $table.find('tr');
        $rows.each(function (index, element) {
            if (index > 0 && index <= 8) {
                processCells($(element).find('td'));
            }
        });
    }
}

function processCells($cells) {
    if ($cells.length >= 3) {
        $cells.each(function (index, element) {
            if ($(element).has('p').length > 0) {
                // console.log(element)
                var $divElement = $(element).find('.kcal_al p');
                if ($divElement.length) {
                    processKcalValue($divElement);
                }
            }
            else if ($(element).hasClass('gericht')) {
                colerVals.push([255, 255, 255]);
            }
            else {
                $(element).find('.kcal_al p').text("Keine Angaben")
            }
        });
    }

}

function processKcalValue($divElement) {
    var kcalText = $divElement.text();
    var kcalValue = parseInt(kcalText.replace('kcal: ', ''));

    if (kcalValue >= 50 && kcalValue <= 890) {
        $divElement.addClass('green');
        colerVals.push([120, 255, 120]);
    } else if (kcalValue >= 891 && kcalValue <= 1250) {
        $divElement.addClass('yellow');
        colerVals.push([255, 220, 80]);
    } else if (kcalValue >= 1251){
        $divElement.addClass('red');
        colerVals.push([255, 120, 120]);
    }else {
        $divElement.addClass('gray');
        colerVals.push([220, 220, 220]);
    }

}
