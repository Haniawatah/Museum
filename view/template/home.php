<div class="hero">
    <div class="container">
        <h2>Välkommen till Begravningsmuseum Online</h2>
        <p>En samling föremål och berättelser om begravningsseder från 1800- och tidigt 1900-tal.</p>
    </div>
</div>

<section class="intro">
    <div class="container">
        <p class="intro-text">Här visar vi kistor, minnestavlor, annonser och traditioner. Utforska föremål och läs artiklar som sätter dem i sitt historiska sammanhang.</p>
    </div>
</section>

<section class="featured">
    <div class="container">
        <h2>Utvalda föremål</h2>
        <div class="cards-container">
            <?php foreach ($featuredObjects as $object) : ?>
                <div class="card">
                    <div class="card-image">
                        <?= generateImage($object['image'], $object['title'], "card-img") ?>
                    </div>
                    <div class="card-content">
                        <h3><?= htmlentities($object['title']) ?></h3>
                        <p><?= getExcerpt(htmlentities($object['description']), 100) ?></p>
                        <a href="object.php?id=<?= $object['id'] ?>" class="read-more">Läs mer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="see-all"><a href="objects.php">Se alla föremål</a></p>
    </div>
</section>

<section class="featured articles-section">
    <div class="container">
        <h2>Senaste artiklarna</h2>
        <div class="cards-container">
            <?php foreach ($featuredArticles as $article) : ?>
                <div class="card">
                    <?php if (!empty($article['image'])) : ?>
                    <div class="card-image">
                        <?= generateImage($article['image'], $article['title'], "card-img") ?>
                    </div>
                    <?php endif; ?>
                    <div class="card-content">
                        <h3><?= htmlentities($article['title']) ?></h3>
                        <?php if (!empty($article['created'])) : ?>
                            <p class="article-date">Publicerad: <?= formatDate($article['created']) ?><?= !empty($article['author']) ? " · " . htmlentities($article['author']) : "" ?></p>
                        <?php endif; ?>
                        <p><?= getExcerpt(strip_tags($article['content']), 120) ?></p>
                        <a href="article.php?id=<?= $article['id'] ?>" class="read-more">Fortsätt läsa</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
