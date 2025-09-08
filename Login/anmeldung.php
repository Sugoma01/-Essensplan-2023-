<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="img/BBWLogo.ico">
    <link rel="stylesheet" type="text/CSS" href="CSS\bootstrap.min.css">
    <link rel="stylesheet" type="text/CSS" href="CSS\styles.css">
    <script src="JS\bootstrap.min.js"></script>
    <script src="JS\jquery.js"></script>
    <script src="JS\scripts.js"></script>
    <title>Anmeldung</title>
</head>

<div class="content rgb-animate" id="RGBLogin">
    <div id="IdNichtAnfassen">
        <div id="wrapper">
            <br><br><br><br><br>
            <a id="Logo" href='../UserWebsite_Küche/User_Speiseplan.php'><img src='IMG/BBWlogo.png' class="icon"></a>
            <h1>Login</h1>
            <form action="PHP/check.php" method="post">
                <br>
                <input type="text" name="username" placeholder="Benutzername" id="user">
                <br><br>
                <input type="password" name="passwort" placeholder="Passwort" id="pass">
                <br>
                <p id="CapsWarning">WARNING! Caps lock is ON.</p><br>
                <button type="submit" name="submit" class="button" id="login">Anmelden</button>
            </form>
        </div>
    </div>
</div>

</html>