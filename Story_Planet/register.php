<?php

include_once("connection.php");

session_start();

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    !empty($_POST['gebruikersnaam']) &&
    !empty($_POST['wachtwoord'])
) {

    $registeredUsername = $_POST['gebruikersnaam'];
    $registeredPassword = password_hash($_POST['wachtwoord'], PASSWORD_DEFAULT);

    $stmt = $pdo->prepare(
        "INSERT INTO accounts (naam, wachtwoord) VALUES (:naam, :wachtwoord)"
    );

    $stmt->bindParam(':naam', $registeredUsername);
$stmt->bindParam(':wachtwoord', $registeredPassword);

try {

    $stmt->execute();

    $_SESSION['success'] = "Account successfully created!";

} catch (PDOException $e) {

    echo "Database error: " . $e->getMessage();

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

    #registreren {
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

    a {
        background-color: white;
        border: solid black;
        border-radius: 10px;
        text-decoration: none;
        margin-top: -50px;
        font-size: 32px;
        display: inline-block;
        transform: translateX(50px)
    }

    div {
        margin-left: 200px;
        font-size: 20px;
    }
</style>

<body>
    <h1>Story Planet registration</h1>
    <h3>Make your account to access the planet of stories</h3>
    <a href="index.php">Back</a>
    <?php if (isset($_SESSION['success'])) { ?>

        <div style="color: green;">
            <?= htmlspecialchars($_SESSION['success']); ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php } ?>

    <?php if (isset($_SESSION['error'])) { ?>

        <div style="color: red;">
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php } ?>
    <form method="POST">
        <label for="gebruikersnaam"></label>
        <input id="gebruikersnaam" type="text" placeholder="Username" name="gebruikersnaam">
        <label for="wachtwoord"></label>
        <input id="wachtwoord" type="password" placeholder="Password" name="wachtwoord">
        <label for="registreren"></label>
        <input id="registreren" type="submit" value="Register" name="Register">
    </form>
</body>

</html>