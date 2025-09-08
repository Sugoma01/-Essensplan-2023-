var currentPageNumber = 0

$(document).ready(function () {
    createButtons();
    $(".HeaderLeft").click(function () { window.location.href = "../BackEndsite/BackEnd_Speiseplan.php"; })
});


function createButtons() {
    $.getJSON("JS/entry.json", function (data) {
        var wz = 0
        $.each(data, function (key, value) {
            $("#Nav").append("<button id='" + "but" + wz + "' onclick='lookupEntry(" + wz + ")'" + ">" + key + "</button>");
            wz++
        });
    });
    var LocalEntryNumber = localStorage.getItem('EntryNumber');
    if (LocalEntryNumber === null || LocalEntryNumber === undefined) {
        LocalEntryNumber = 0;
    } else {
        LocalEntryNumber = parseInt(LocalEntryNumber);
    }
    lookupEntry(LocalEntryNumber)
    scrollEffectNav()

}

function lookupEntry(currentPage) {
    currentPageNumber = currentPage
    $.getJSON("JS/entry.json", function (data) {
        removeEntrys()
        for (var i = 0; i < Object.values(data)[currentPage].length; i++) {
            $("#contend").append(Object.values(data)[currentPage][i]);
        }
        bigPictureOnClick();
    }
    );
}

function removeEntrys() {
    var contendDiv = document.getElementById("contend");
    while (contendDiv.firstChild) {
        contendDiv.removeChild(contendDiv.firstChild);
    }
}

function bigPictureOnClick() {
    $('div#contend img').on('click', function () {
        $(this).addClass("imgIsBig").css("filter", "saturate(1)");
        $('div#contend img').off("click")
        smallPictureOnClick(); addGreayFilter();
    });
}
function smallPictureOnClick() {
    $('.imgIsBig').on('click', function () {
        $(this).removeClass("imgIsBig")
        bigPictureOnClick(); clearGreayFilter()
    });
}


function addGreayFilter() {
    $("body").css("background-color", "#bbbbbb"); $("div#contend img").css("filter", "saturate(0.3)")
}

function clearGreayFilter() {
    $("body").css("background-color", "#FFFFFF"); $("img").css("filter", "saturate(1)")
}

function scrollEffectNav() {
    const nav = $("#Nav");
    $(window).scroll(function () {
        var st = $(this).scrollTop();

        if (st > 20) {
            nav.addClass("hidden").removeClass("visible");
        } else {
            nav.addClass("visible").removeClass("hidden");
        }
        lastScrollTop = st;
    });
}


window.addEventListener("beforeunload", function (e) {
    localStorage.setItem('EntryNumber', currentPageNumber);
});