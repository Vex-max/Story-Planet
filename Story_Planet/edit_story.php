<?php

include_once('connection.php');

session_start();

if (!isset($_SESSION['loggedInUser']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
} else {
    $id = $_GET['id'] ?? null;

    $stmt = $pdo->prepare("SELECT * FROM stories WHERE id = :id");
    $stmt->execute(['id' => $id]);

    $story = $stmt->fetch();

    if (!$story) {
        die("Story not found.");
    }

    if (isset($_POST['edit'])) {
        $title = $_POST['title'];
        $genre = $_POST['genre'];
        $rating = $_POST['rating'];
        $author = $_POST['author'];
        $content = $_POST['content'];
        $wordcount = str_word_count($content);

        if ($wordcount < 300 || $wordcount > 5000) {
            $error = "Your story must minimally contain 300 words and a max of 5000, you currently have $wordcount word(s)";
        } else {

            $stmt = $pdo->prepare("UPDATE stories SET title = ?, genre = ?, rating = ?, author = ?, content = ? WHERE id = ?");
            $stmt->execute([$title, $genre, $rating, $author, $content, $id]);

            header("Location: index.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Story Planet (admin editing)</title>
</head>
<style>
    form {
        width: 50%;
        margin: 30px auto;
        padding: 30px;
        background-color: #302747;
        border-radius: 10px;
    }

    input,
    textarea {
        width: 100%;
        padding: 12px;
        margin: 8px 0 20px;
        border: 1px solid #8061A8;
        border-radius: 6px;
        background-color: #3B3052;
        color: white;
        font-size: 16px;
        box-sizing: border-box;
    }

    label {
        color: #E9BC68;
        font-size: 18px;
        display: block;
        margin-top: 10px;
    }

    .Back {
        font-size: 18px;
        padding: 8px 15px;
        display: inline-block;
    }

    button {
        margin-top: 15px;
    }

    #wordCount {
        color: #E9BC68;
        font-size: 16px;
    }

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

    a {
        background-color: #51406D;
        font-size: 18px;
        padding: 8px 15px;
        text-decoration: none;
        color: #E9BC68;
        border: 1px solid white;
        border-radius: 10px;
        display: inline-block;
    }

    .error {
        color: #FF6B81;
        text-align: center;
        font-size: 18px;
        font-weight: bold;
        margin: auto center;
    }

    button {
        background-color: #8061A8;
        color: #E9BC68;
        border: 1px solid white;
        border-radius: 10px;
        padding: 12px 25px;
        cursor: pointer;
        font-size: 18px;
        margin-top: 15px;
    }

    button:hover {
        background-color: #A58BC5;
        color: white;
    }
</style>

<body>

    <h1>Edit <?php echo htmlspecialchars($story['title']); ?></h1>
    <a class="Back" href="index.php">Back</a>
    <?php
    if (isset($error)) {
        echo "<p class='error'>" . htmlspecialchars($error) . "</p>";
    }
    ?>

    <form method="POST">
        <label for="title">Title:</label>
        <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($story['title']); ?>" required>

        <label for="genre">Genre:</label>
        <input type="text" name="genre" id="genre" value="<?php echo htmlspecialchars($story['genre']); ?>" required>

        <label for="rating">Rating:</label>
        <input type="number" name="rating" id="rating" value="<?php echo htmlspecialchars($story['rating']); ?>" required>

        <label for="author">Author:</label>
        <input type="text" name="author" id="author" value="<?php echo htmlspecialchars($story['author']); ?>" required>

        <label for="content">Content:</label>
        <textarea name="content" id="content" rows="15" required><?php echo htmlspecialchars($story['content']); ?></textarea>

        <p id="wordCount">Word count: 0 / 5000 (minimum 300)</p>
        <script>
            const content = document.getElementById('content');
            const wordCount = document.getElementById('wordCount');

            content.addEventListener('input', function() {
                let words = content.value.trim().split(/\s+/);

                let count = content.value.trim() === '' ? 0 : words.length;

                wordCount.textContent = "Word count: " + count + " / 5000 (minimum 300)";
            });
        </script>

        <button type="submit" name="edit">Save changes</button>
    </form>

</body>

</html>