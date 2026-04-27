<div class="hero">
    <div class="container">
        <h2>Artiklar om begravningsseder</h2>
        <p>Upptäck fascinerande berättelser och insikter om begravningsseder och bruk genom tiderna.</p>
    </div>
</div>

<div class="container">
    <div class="cards-container">
        <?php foreach ($articles as $article) : ?>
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
                    <?php if (!empty($article['object_title'])) : ?>
                        <p class="meta">Relaterad till: <?= htmlentities($article['object_title']) ?></p>
                    <?php endif; ?>
                    <p><?= getExcerpt(strip_tags($article['content']), 100) ?></p>
                    <a href="article.php?id=<?= $article['id'] ?>" class="read-more">Läs mer</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>