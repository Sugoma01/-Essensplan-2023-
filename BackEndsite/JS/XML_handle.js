////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// Datei zum interagieren mit PHP und SQL in JavaSkript/JQuery mithilfe ajax
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
// ajax Template:
//
// var formData = new FormData();
// formData.append('name', varible);
//  $.ajax({
//      url: './PHP/Funktions.php',
//      type: 'POST',
//      data: formData,
//      success: function (response) {
//          console.log('Server response:', response);
//          // do something if successfull
//      },
//      error: function (xhr, status, error) {
//          console.error("An error occurred:", error);
//          console.log("XHR object:", xhr);
//          console.log("Status:", status);
//      },
//      processData: false,
//      contentType: false,
//  });
////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

function DeleteGericht() {
    id = $('#GerichtInput_edit').val();

    var xhr = new XMLHttpRequest();

    xhr.open('GET', "PHP/DeleteGericht.php?id=" + encodeURIComponent(id), true);

    xhr.onload = function () {
        if (xhr.status >= 200 && xhr.status < 400) {
            alert("Gericht wurde gelöscht");
            reloadPage();
        } else {
            console.error('Error: ' + xhr.status);
        }
    }

    xhr.onerror = function () {
        console.error('Network Error');
    };

    xhr.send();
}

function DeleteIMG() {

    var formData = new FormData();
    formData.append('id', $('#GerichtInput_edit').val());

    $.ajax({
        url: './PHP/DeleteIMG.php',
        type: 'POST',
        data: formData,
        success: function (response) {
            // console.log('Server response:', response);
            window.location.reload();
        },
        error: function (xhr, status, error) {
            console.error("An error occurred:", error);
            console.log("XHR object:", xhr);
            console.log("Status:", status);
        },
        processData: false,
        contentType: false,
    });
}

function ChangeGericht(GID) {

    var formData = new FormData();
    formData.append('id', GID);
    formData.append('newkurz', $('#NeuesGerichtKurz_edit' + GID).val());
    formData.append('newname', $('#NeuesGerichtName_edit' + GID).val());
    formData.append('fleischlos', $('#fleischlos_g' + GID).prop('checked') ? 0 : 1);
    formData.append('IMG', $('#file' + GID)[0].files[0]);
    formData.append('newkcal', $('#edit_Gericht_Kcal' + GID).val());
    formData.append('newzutaten', $('#ZutatenInput_edit' + GID).val());
    formData.append('Allergene', $('#edit_Allergene_IdsAufgelistet' + GID).val());
    console.log($('#edit_Allergene_IdsAufgelistet' + GID).val())

    $.ajax({
        url: './PHP/ChangeGericht.php',
        type: 'POST',
        data: formData,
        success: function (response) {
            // console.log('Server response:', response);
            window.location.reload();
        },
        error: function (xhr, status, error) {
            console.error("An error occurred:", error);
            console.log("XHR object:", xhr);
            console.log("Status:", status);
        },
        processData: false,
        contentType: false,
    });
}

function rmvFromSpeiseplan(TagesID, Modulo) {
    if (Modulo % 2 === 0) {
        Table = "Fleisch";
    } else {
        Table = "Vegetarisch";
    }
    var formData = new FormData();
    formData.append('TagesID', TagesID);
    formData.append('Table', Table);

    $.ajax({
        url: './PHP/rmvFromSpeiseplan.php',
        type: 'POST',
        data: formData,
        success: function (response) {
            // console.log('Server response:', response);
            window.location.reload();
        },
        error: function (xhr, status, error) {
            console.error("An error occurred:", error);
            console.log("XHR object:", xhr);
            console.log("Status:", status);
        },
        processData: false,
        contentType: false,
    });
}

async function NewGericht(event) {
    if ($('#NeuesGerichtName').val().length > 0 && $('#NeuesGerichtKurz').val().length > 0) {
        $('#ErrorName_edit').css('display', 'none');
    } else {
        $('#ErrorName_edit').css('display', 'block');
        event.preventDefault();
    }

    var formData = new FormData();
    formData.append('kurz', $('#NeuesGerichtKurz').val());
    formData.append('name', $('#NeuesGerichtName').val());
    formData.append('fleischlos', $('#fleischlos_g').prop('checked') ? 0 : 1);
    formData.append('IMG', $('#fileUnique')[0].files[0]);
    formData.append('kcal', $('#edit_Gericht_Kcal').val());
    formData.append('Zutaten', $('#ZutatenInput').val());
    formData.append('Allergene', $('#edit_Allergene_IdsAufgelistet').val());


    $.ajax({
        url: './PHP/NewGericht.php',
        type: 'POST',
        data: formData,
        success: function (response) {
            // console.log('Server response:', response);
            window.location.reload();
        },
        error: function (xhr, status, error) {
            console.error("An error occurred:", error);
            console.log("XHR object:", xhr);
            console.log("Status:", status);
        },
        processData: false,
        contentType: false,
    });
}