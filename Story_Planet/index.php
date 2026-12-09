<?php

include_once('connection.php');

session_start();

if (!isset($_SESSION['loggedInUser'])) {
    header('Location: inlog.php');
    die();
}

if (isset($_POST['delete']) && $_SESSION['role'] === 'admin') {

    $id = $_POST['id'];

    $stmt = $pdo->prepare("DELETE FROM stories WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: index.php");
    exit();
}

if (isset($_GET['OrderTitle'])) {
    $OrderTitle = $_GET['OrderTitle'];
} else {
    $OrderTitle = "ASC";
}

$NextOrderTitle = ($OrderTitle == "ASC") ? "DESC" : "ASC";

if (isset($_GET['OrderGenre'])) {
    $OrderGenre = $_GET['OrderGenre'];
} else {
    $OrderGenre = "ASC";
}

$NextOrderGenre = ($OrderGenre == "ASC") ? "DESC" : "ASC";

if (isset($_GET['OrderRating'])) {
    $OrderRating = $_GET['OrderRating'];
} else {
    $OrderRating = "DESC";
}

$NextOrderRating = ($OrderRating == "ASC") ? "DESC" : "ASC";

if (isset($_GET['OrderAuthor'])) {
    $OrderAuthor = $_GET['OrderAuthor'];
} else {
    $OrderAuthor = "ASC";
}

$NextOrderAuthor = ($OrderAuthor == "ASC") ? "DESC" : "ASC";

if (isset($_GET['OrderTitle'])) {
} elseif (isset($_GET['OrderGenre'])) {
} elseif (isset($_GET['OrderRating'])) {
} elseif (isset($_GET['OrderAuthor'])) {
}

if (isset($_GET['OrderTitle'])) {
    $OrderBy = 'title';
    $OrderDirection = $OrderTitle;
} elseif (isset($_GET['OrderGenre'])) {
    $OrderBy = "genre";
    $OrderDirection = $OrderGenre;
} elseif (isset($_GET['OrderRating'])) {
    $OrderBy = "rating";
    $OrderDirection = $OrderRating;
} elseif (isset($_GET['OrderAuthor'])) {
    $OrderBy = "author";
    $OrderDirection = $OrderAuthor;
} else {
    $OrderBy = "title";
    $OrderDirection = $OrderTitle;
}


$stmt = $pdo->prepare("SELECT id, title, genre, rating, author FROM stories ORDER BY $OrderBy $OrderDirection");

$stmt->execute();

$stories = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Story Planet</title>
</head>

<body>
    <style>
        body {
            background-image: url(Story_Planet.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            background-position: 95% 5%;
        }

        body>a {
            background-color: white;
            border: solid black;
            border-radius: 10px;
            text-decoration: none;
            margin-top: 50px;
            font-size: 32px;
            display: inline-block;
            transform: translateX(50px)
        }

        h2 {
            text-align: center;
            color: white;
            font-size: 35px;
            margin-top: -20px;
            display: block;
        }

        h3 {
            text-align: center;
            color: white;
            font-size: 25px;
            margin-top: -15px;
        }

        .admin {
            margin-top: -20px;
        }

        table {
            margin: 50px auto;
            width: 50%;
            border-collapse: collapse;
        }

        th {
            padding: 15px 20px;
            color: white;
            font-size: 24px;
            text-align: center;
            border: solid black;
        }

        td {
            padding: 12px 20px;
            text-align: center;
            border: solid black;
            background-color: darkviolet;
        }

        tr {
            color: white;
            font-size: 20px;
            background-color: purple;
            border: solid white;
        }

        th a {
            text-decoration: none;
            color: white;
        }

        th a:hover {
            cursor: pointer;
            color: #007FFF;
        }

        td a {
            text-decoration: none;
            color: white;
        }

        td a:hover {
            color: blue;

        }

        td form {
            display: inline;
            margin: 0;
        }

        td button {
            background: none;
            border: none;
            color: white;
            font-size: 20px;
            cursor: pointer;
            padding: 0;
            font-family: inherit;
        }

        td button:hover {
            color: blue;
        }
    </style>
    <a href="logout.php">Logout</a>
    <a class="add" href="add_story.php">Add story</a>
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <h3>What story are you going to read today?</h3>
    <?php if ($_SESSION['role'] === 'admin') { ?>

        <a href="admin.php" class="admin">Admin panel</a>

    <?php } ?>


    <table>
        <tr>
            <th class="title"><a href="?OrderTitle=<?php echo $NextOrderTitle; ?>">Title</a></th>
            <th class="genre"><a href="?OrderGenre=<?php echo $NextOrderGenre; ?>">Genre</a></th>
            <th class="rating"><a href="?OrderRating=<?php echo $NextOrderRating; ?>">Rating</a></th>
            <th class="author"><a href="?OrderAuthor=<?php echo $NextOrderAuthor; ?>">Author</a></th>
            <?php if ($_SESSION['role'] === 'admin') { ?>
                <th>Actions</th>
            <?php } ?>
        </tr>

        <?php foreach ($stories as $story) { ?>

            <tr>
                <td><a href="read.php?id=<?php echo $story['id']; ?>"><?php echo htmlspecialchars($story['title']); ?></a></td>
                <td><?php echo htmlspecialchars($story['genre']); ?></td>
                <td><?php echo htmlspecialchars($story['rating']); ?></td>
                <td><?php echo htmlspecialchars($story['author']); ?></td>

                <?php if ($_SESSION['role'] === 'admin') { ?>
                    <td>
                        <a href="edit_story.php?id=<?php echo $story['id']; ?>">Edit</a>

                        <form method="POST" onsubmit="return confirm('Are you sure you want to delete this story?');">
                            <input type="hidden" name="id" value="<?php echo $story['id']; ?>">
                            <button type="submit" name="delete">Delete</button>
                        </form>
                    </td>
                <?php } ?>
            </tr>

        <?php } ?>
    </table>
</body>

</html>