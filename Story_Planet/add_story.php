<?php

include_once('connection.php');

session_start();

if (!isset($_SESSION['loggedInUser'])) {
    header('Location: inlog.php');
    die();
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $genre = trim($_POST['genre']);
    $rating = $_POST['rating'];
    $content = $_POST['content'];
    $wordcount = str_word_count($content);

    if (!preg_match("/^[a-zA-Z\s-]+$/", $genre)) {
        $error = "Genre can only contain letters and dashes.";
    } elseif ($wordcount < 300 || $wordcount > 5000) {
        $error = "Your story must minimally contain 300 words and a max of 5000, you currently have $wordcount word(s)";
    } else {

        if ($_POST['authorChoice'] === "Self") {
            $userStmt = $pdo->prepare("SELECT naam FROM accounts WHERE id = :id");
            $userStmt->execute(['id' => $_SESSION['loggedInUser']]);
            $userRow = $userStmt->fetch();
            $author = $userRow['naam'];
        } else {
            $author = $_POST['author'];
        }

        $stmt = $pdo->prepare("INSERT INTO stories (title, genre, rating, author, content) VALUES (:title, :genre, :rating, :author, :content)");
        $stmt->execute([
            'title' => $title,
            'genre' => $genre,
            'rating' => $rating,
            'author' => $author,
            'content' => $content
        ]);

        header('Location: index.php');
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Story Planet (Add Story)</title>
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

    label {
        color: #E9BC68;
        font-size: 18px;
    }

    h2 {
        color: #E9BC68;
        font-size: 43px;
        text-align: center;
    }

    body>a {
        background-color: white;
        border: solid black;
        border-radius: 10px;
        text-decoration: none;
        margin-top: -50px;
        font-size: 32px;
        display: inline-block;
        transform: translateX(50px)
    }

    input {
        background-color: #302747;
        color: white;
        border: 1px solid #8061A8;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
    }

    form {
        width: 50%;
        margin: 40px auto;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    textarea {
        background-color: #302747;
        color: white;
        border: 1px solid #8061A8;
        border-radius: 8px;
        padding: 12px;
        font-size: 16px;
        font-family: Arial, sans-serif;
        resize: vertical;
    }

    button {
        background-color: #8061A8;
        color: white;
        border: 1px solid white;
        border-radius: 10px;
        padding: 12px;
        cursor: pointer;
        font-size: 18px;
    }

    button:hover {
        background-color: #A83248;
    }
</style>

<body>
    <h2>Add a story</h2>
    <a href="logout.php">Logout</a>
    <a class="Back" href="index.php">Back</a>

    <?php if (isset($error)): ?>
        <p style="color: #E9BC68; text-align: center; font-size: 18px;"><?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="title">Story title:</label>
        <input type="text" name="title" id="title" required class="title" placeholder="Insert a title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">

        <label for="genre">Genre:</label>
        <input type="text" name="genre" id="genre" required class="genre" placeholder="Insert a genre" pattern="[A-Za-z\s-]+" title="Genre must contain letters only" value="<?php echo htmlspecialchars($_POST['genre'] ?? ''); ?>">

        <label for="rating">Rating (1-5):</label>
        <input type="number" name="rating" id="rating" required class="rating" min="1" max="5" placeholder="Insert a rating from 1 to 5" value="<?php echo htmlspecialchars($_POST['rating'] ?? ''); ?>">
        <label>Who wrote this story?</label>

        <label>
            <input type="radio" name="authorChoice" value="Self" required
                <?php echo (($_POST['authorChoice'] ?? '') === 'Self') ? 'checked' : ''; ?>>
            I wrote this story myself
        </label>

        <label>
            <input type="radio" name="authorChoice" value="other"
                <?php echo (($_POST['authorChoice'] ?? '') === 'other') ? 'checked' : ''; ?>>
            Someone else wrote this story
        </label>

        <div id="otherAuthor" style="display: none;">
            <label for="author">Author name:</label>
            <input type="text" name="author" id="author" value="<?php echo htmlspecialchars($_POST['author'] ?? ''); ?>">
        </div>

        <script>
            const authorRadios = document.querySelectorAll('input[name="authorChoice"]');
            const otherAuthor = document.getElementById('otherAuthor');

            authorRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    otherAuthor.style.display =
                        this.value === 'other' ? 'block' : 'none';
                });
            });

            const selectedAuthor = document.querySelector('input[name="authorChoice"]:checked');

            if (selectedAuthor && selectedAuthor.value === 'other') {
                otherAuthor.style.display = 'block';
            }
        </script>

        <label for="content">Story:</label>
        <textarea name="content" id="content" rows="15" required placeholder="Add your story here (min 300 words. Max 5000 words)"><?php echo htmlspecialchars($_POST['content'] ?? ''); ?></textarea>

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
        <button type="submit" name="submit">Submit Story</button>
    </form>
</body>

</html>