<?php
// PHP section at the top

$title = "My First PHP Website";
$welcomeMessage = "Welcome to my website!";
$date = date("l, F j, Y"); // Current date
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?php echo $title; ?></title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background-color: #f4f4f4;
        }

        header {
            background: #333;
            color: white;
            padding: 20px;
            text-align: center;
        }

        nav {
            background: #555;
            padding: 10px;
            text-align: center;
        }

        nav a {
            color: white;
            margin: 10px;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 40px;
        }

        footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 10px;
        }
    </style>
</head>

<body>

<header>
    <h1><?php echo $welcomeMessage; ?></h1>
    <p>Today is <?php echo $date; ?></p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
</nav>

<main>
    <h2>Home Page</h2>
    <p>This is the homepage of my PHP website.</p>

    <?php
    // Example PHP logic
    $hour = date("H");

    if ($hour < 12) {
        echo "<p>Good morning! ☀️</p>";
    } elseif ($hour < 18) {
        echo "<p>Good afternoon! 🌤️</p>";
    } else {
        echo "<p>Good evening! 🌙</p>";
    }
    ?>
</main>

<footer>
    <p>© <?php echo date("Y"); ?> My Website</p>
</footer>

</body>
</html>