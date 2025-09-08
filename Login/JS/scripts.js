
function reset(input, note) {
    $(note).html("");
    $(input).css("background-color", "rgb(255, 255, 255)").css("border-color", "rgb(118, 118, 118)");
};

function getCookie(c_name) {
    if (document.cookie.length > 0) {
        c_start = document.cookie.indexOf(c_name + "=");
        if (c_start != -1) {
            c_start = c_start + c_name.length + 1;
            c_end = document.cookie.indexOf(";", c_start);
            if (c_end == -1) c_end = document.cookie.length;
            return unescape(document.cookie.substring(c_start, c_end));
        }
    }
    return "";
}

function setCookie(c_name, value, expiredays) {
    let exdate = new Date();
    exdate.setDate(exdate.getDate() + expiredays);
    document.cookie = c_name + "=" + escape(value) + ((expiredays == null) ? "" : ";expires=" + exdate.toGMTString() + ";path=/");
}

function usrname() {
    let user = getCookie("usrname");
    if (user != "") {
        $("#user").attr("value", user);
        console.log(user);
    } else(console.log("cookie not eaten"));
    document.cookie = "usrname=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; SameSite=None; secure=on";
}

function errors() {
    let errmsg = getCookie("error");
    if (errmsg != "") {
        alert(errmsg);
    };
    document.cookie = "error=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/; SameSite=None; secure=on";
}

function classslc() {
    //Store HTML-Elements in letiables
    let login = document.getElementById("login");
    let selecter = document.getElementById("classselect");
    //Get the available userclasses of the account
    let classlist = getCookie("userclasses");
    console.log(classlist);
    if (classlist != "") {
        classlist = classlist.split(",");
        //Create dropdown list for userclasses
        let select = document.createElement("select");
        select.name = "classes";
        select.id = "classes";
        for (const cls of classlist) {
            let option = document.createElement("option");
            option.value = cls;
            option.text = cls;
            select.appendChild(option);
        }
        document.getElementById("clascism").appendChild(select);
        selecter.className = "tabcontentshown";
        console.log("select")
    } else {
        login.className = "tabcontentshown";
        console.log("login");
    }
}

document.addEventListener('keyup', (e) => {
    if (e.getModifierState('CapsLock')) {
        $("#CapsWarning").css("display", "block");
        $("#wrapper").css("height", "650px");
    } else {
        $("#CapsWarning").css("display", "none");
        $("#wrapper").css("height", "600px");
    }
});