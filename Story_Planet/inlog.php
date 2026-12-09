
<?php

session_start();

include_once("connection.php");

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !empty($_POST['gebruikersnaam']) &&
    !empty($_POST['wachtwoord'])
) {

    $username = $_POST['gebruikersnaam'];
    $password = $_POST['wachtwoord'];

    $stmt = $pdo->prepare(
        "SELECT * FROM accounts WHERE naam = :naam"
    );

    $stmt->bindParam(':naam', $username);

    $stmt->execute();

    $result = $stmt->fetch();

    if ($result !== false && password_verify($password, $result['wachtwoord'])) {

        $_SESSION['loggedInUser'] = $result['id'];
        $_SESSION['username'] = $result['naam'];
        $_SESSION['role'] = $result['rol'];

        unset($_SESSION['error']);

        header("Location: index.php");
        exit();

    } else {

        $_SESSION['error'] = "Wrong username or password.";

    }

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $_SESSION['error'] = "Please fill in both username and password.";

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Story Planet</title>
</head>
<style>
    body {
        background-image: url(Story_Planet.jpg);
        background-size: cover;
        background-repeat: no-repeat;
        background-position: 95% 5%;
    }

    h1 {
        text-align: center;
        color: white;
        font-size: 60px;
    }

    h3 {
        text-align: center;
        color: white;
        font-size: 30px;
    }

    #gebruikersnaam {
        margin-left: 200px;
        border-radius: 10px;
        border-style: solid white;
        background: black;
        color: white;
        padding: 15px 25px;
        font-size: 20px;
        width: 285px;
    }

    #gebruikersnaam::placeholder {
        color: white;
    }

    #wachtwoord {
        margin-left: 200px;
        margin-top: 0px;
        border-radius: 10px;
        border-style: solid white;
        background: black;
        color: white;
        padding: 15px 25px;
        font-size: 20px;
        width: 285px;
    }

    #wachtwoord::placeholder {
        color: white;
    }

    #wachtwoord::-ms-reveal {
        filter: invert(1);
    }

    input {
        display: block;
    }

    #login {
        margin-left: 200px;
        width: 170px;
        border-radius: 10px;
        border-style: solid white;
        background: black;
        color: white;
        cursor: pointer;
        padding: 15px 25px;
        font-size: 20px;
        display: inline-block;
    }

    #registreren {
        margin-left: -5px;
        width: 170px;
        border-radius: 10px;
        border-style: solid white;
        background: black;
        color: white;
        cursor: pointer;
        padding: 15px 25px;
        font-size: 20px;
        display: inline-block;
    }

    h4 {
        text-align: center;
        font-size: 20px;
        color: white;
        margin-top: -15px;
    }

    #error {
        margin-left: 200px;
        margin-top: 10px;
        margin-bottom: 10px;
        color: red;
        font-size: 28px;
    }
</style>

<body>
    <h1>Welcome to Story Planet</h1>
    <h3>A world with endless stories to be told</h3>
    <h4>Please log in or register to continue</h4>
    <?php if (isset($_SESSION['error'])) { ?>
        <div style="color: red;" id="error">
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>
        <?php unset($_SESSION['error']); ?>
    <?php } ?>
    <form method="POST">
        <label for="gebruikersnaam"></label>
        <input id="gebruikersnaam" type="text" placeholder="Username" name="gebruikersnaam">
        <label for="wachtwoord"></label>
        <input id="wachtwoord" type="password" placeholder="Password" name="wachtwoord">
        <label for="submit"></label>
        <input id="login" type="submit" value="Sign in">
        <label for="registreren"></label>
        <button id="registreren" type="button" onclick="window.location.href='register.php'">
            Register
        </button>
    </form>

</body>

</html>