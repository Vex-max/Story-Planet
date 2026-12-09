
<?php

session_start();

include_once("connection.php");

if (!isset($_SESSION['loggedInUser']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

// Delete account
if (isset($_POST['delete'])) {

    $id = $_POST['id'];

    $stmt = $pdo->prepare("SELECT id, rol FROM accounts WHERE id = ?");
    $stmt->execute([$id]);

    $account = $stmt->fetch();

    if ($account && $account['rol'] !== 'admin') {

        $stmt = $pdo->prepare("DELETE FROM accounts WHERE id = ?");
        $stmt->execute([$id]);

    }

    header("Location: admin.php");
    exit();

}

$stmt = $pdo->prepare("SELECT id, naam, rol FROM accounts");

$stmt->execute();

$accounts = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Story Planet Admin</title>
</head>
<style>
    body {
        margin: 0;
        padding: 30px;
        background: linear-gradient(135deg, #17132B, #302044);
        font-family: Arial, sans-serif;
        color: white;
    }

    h1 {
        text-align: center;
        font-size: 42px;
        color: #E9BC68;
    }

    h2 {
        color: #E9BC68;
        margin-top: 40px;
        margin-left: 150px;
    }

    table {
        width: 80%;
        margin: 20px auto;
        border-collapse: collapse;
        background-color: #302747;
        border-radius: 10px;
        overflow: hidden;
    }

    th {
        background-color: #8061A8;
        color: white;
        padding: 18px;
        font-size: 18px;
    }

    td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid #514365;
    }

    tr:nth-child(even) {
        background-color: #3B3052;
    }

    tr:hover {
        background-color: #51406D;
    }

    td {
        color: #F5F0FA;
    }

    a {
        background-color: #51406D;
        font-size: 32px;
        text-decoration: none;
        color: #E9BC68;
        border: solid white;
        border-radius: 10px;
        border-width: 1px;
    }

    button {
        background-color: #A83248;
        color: white;
        border: solid white;
        border-width: 1px;
        border-radius: 10px;
        padding: 8px 15px;
        cursor: pointer;
        font-size: 16px;
    }

    button:hover {
        background-color: #D04458;
    }

</style>

<body>

    <h1>Admin Dashboard</h1>

    <a href="index.php">Back</a>

    <h2>Registered accounts</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

        <?php foreach ($accounts as $account) { ?>

            <tr>
                <td><?= htmlspecialchars((string)$account['id']); ?></td>

                <td><?= htmlspecialchars($account['naam']); ?></td>

                <td><?= htmlspecialchars($account['rol']); ?></td>

                <td>

                    <?php if ($account['rol'] !== 'admin') { ?>

                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this account?');">

                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$account['id']); ?>">

                            <button type="submit" name="delete">Delete</button>

                        </form>

                    <?php } else { ?>

                        Protected

                    <?php } ?>

                </td>
            </tr>

        <?php } ?>

    </table>

</body>

</html>
