<div class="container">
    <div class="detail-container">
        <?php if (!empty($article['image'])) : ?>
        <div class="detail-image">
            <?= generateImage($article['image'], $article['title'], "detail-img") ?>
        </div>
        <?php endif; ?>
        <div class="detail-content">
            <h2><?= htmlentities($article['title']) ?></h2>
            <div class="meta">
                <?php if (!empty($article['created'])) : ?>
                    <span>Publicerad: <?= formatDate($article['created']) ?></span>
                <?php endif; ?>
                <?php if (!empty($article['updated']) && $article['created'] !== $article['updated']) : ?>
                    <span> | Uppdaterad: <?= formatDate($article['updated']) ?></span>
                <?php endif; ?>
                <?php if (!empty($article['author'])) : ?>
                    <span> | Av: <?= htmlentities($article['author']) ?></span>
                <?php endif; ?>
                <?php if (!empty($article['object_title'])) : ?>
                    <p>Relaterad till: <a href="object.php?id=<?= $article['related_object_id'] ?>"><?= htmlentities($article['object_title']) ?></a></p>
                <?php endif; ?>
            </div>
            
            <div class="article-content">
                <?= $article['content'] /* content may contain HTML */ ?>
            </div>
            
            <div class="back-link">
                <a href="articles.php">&larr; Tillbaka till artiklar</a>
            </div>
        </div>
    </div>
    
    <?php //visa relaterat objekt om det finns
    if (!empty($article['related_object_id'])) : ?>
        <div class="related-content">
            <h3>Relaterat föremål</h3>
            <div class="cards-container">
                <div class="card">
                    <div class="card-image">
                        <?= generateImage($article['object_image'], $article['object_title'], "card-img") ?>
                    </div>
                    <div class="card-content">
                        <h3><?= htmlentities($article['object_title']) ?></h3>
                        <a href="object.php?id=<?= $article['related_object_id'] ?>" class="read-more">Visa föremål</a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>