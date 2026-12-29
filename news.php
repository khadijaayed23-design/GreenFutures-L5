
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Latest News | GreenFutures</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>GreenFutures</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="get_involved.php">Get Involved</a>
        <a href="news.php">Latest News</a>
        <a href="legal.php#privacy">Privacy</a>
    </nav>
</header>

<main>

    <section class="latest-news-page">

        <h1>Latest News</h1>

        <p>
            Read about GreenFutures projects,
            environmental developments and renewable energy.
        </p>

        <div class="news-container">

            <?php
            require_once __DIR__ . '/includes/news-data.php';

            displayNews();
            ?>

        </div>

    </section>

</main>

<footer>
    <p>&copy; 2026 GreenFutures. All rights reserved.</p>
    <a href="index.php">Back to Home</a>
</footer>

</body>
</html>
