
<?php

function getNewsArticles() {

    $file = __DIR__ . '/../news.json';

    if (!file_exists($file)) {
        return [];
    }

    $json = file_get_contents($file);

    $articles = json_decode($json, true);

    if (!is_array($articles)) {
        return [];
    }

    // Newest articles first.
    usort($articles, function ($a, $b) {
        return strtotime($b['date'] ?? '') <=>
               strtotime($a['date'] ?? '');
    });

    return $articles;
}

function displayNews($limit = null) {

    $articles = getNewsArticles();

    if ($limit !== null) {
        $articles = array_slice($articles, 0, $limit);
    }

    if (empty($articles)) {
        echo '<p>No news articles available.</p>';
        return;
    }

    foreach ($articles as $article) {

        $title = htmlspecialchars(
            $article['title'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $date = htmlspecialchars(
            $article['date'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $description = htmlspecialchars(
            $article['description'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $image = htmlspecialchars(
            $article['image'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        $link = htmlspecialchars(
            $article['link'] ?? '',
            ENT_QUOTES,
            'UTF-8'
        );

        echo '<article class="news-card">';

        if ($image !== '') {
            echo '<img src="' . $image .
                 '" alt="Image related to ' . $title . '">';
        }

        echo '<div class="news-card-content">';

        echo '<h3>' . $title . '</h3>';

        echo '<time datetime="' . $date . '">' .
             $date . '</time>';

        echo '<p>' . $description . '</p>';

        if ($link !== '') {
            echo '<a href="' . $link .
                 '" target="_blank" rel="noopener noreferrer">' .
                 'Read More</a>';
        }

        echo '</div>';

        echo '</article>';
    }
}
?>
