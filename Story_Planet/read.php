<?php

include_once('connection.php');

session_start();

if (!isset($_SESSION['loggedInUser'])) {
    header('Location: inlog.php');
    die();
}

$stmt = $pdo->prepare("SELECT * FROM stories WHERE id = :id");
$stmt->execute(['id' => $_GET['id']]);
$story = $stmt->fetch();
if ($story === false) {
    echo "Story not found";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Story Planet (Read)</title>
</head>
<style>
    body {
        margin: 0;
        padding: 30px;
        background: linear-gradient(135deg, #17132B, #302044);
        font-family: Arial, sans-serif;
        color: white;
    }

    body>h1 {
        text-align: center;
        font-size: 32px;
        color: #E9BC68;
        ;
    }

    body>h3 {
        text-align: center;
        font-size: 23px;
        color: #E9BC68;
        ;
    }

    p {
        font-size: 20px;
        background-color: #F4EBD8;
        color: #302044;
        border-radius: 10px;
        border: 2px solid #D6C49E;
        font-family: Georgia, serif;
        line-height: 1.1;
        padding: 10px;
        max-width: 1200px;
        margin: 20px auto;
    }

    body>a {
        background-color: white;
        border: solid black;
        border-radius: 10px;
        text-decoration: none;
        margin-top: -25px;
        font-size: 32px;
        display: inline-block;
        transform: translateX(50px);
        margin-left: -50px;
    }
</style>

<body>
    <h1><?php echo htmlspecialchars($story['title']); ?></h1>
    <h3>By <?php echo htmlspecialchars($story['author']); ?></h3>
    <a href="index.php">Back</a>

    <p><?php echo nl2br(htmlspecialchars($story['content'])); ?></p>
</body>

</html>