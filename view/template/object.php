<div class="container">
    <div class="detail-container">
        <div class="detail-image">
            <?= generateImage($object['image'], $object['title'], "detail-img") ?>
        </div>
        <div class="detail-content">
            <h2><?= htmlentities($object['title']) ?></h2>
            <p class="meta">Kategori: <?= htmlentities($object['category_name'] ?? 'Okänd kategori') ?></p>
            <p><?= nl2br(htmlentities($object['description'])) ?></p>
            
            <div class="back-link">
                <a href="objects.php">&larr; Tillbaka till föremål</a>
            </div>
        </div>
    </div>
    
    <?php # Kolla om det finns relaterade artiklar att visa
    if (!empty($relatedArticles)) : ?>
        <div class="related-content">
            <h3>Relaterade artiklar</h3>
            <div class="cards-container">
                <?php foreach ($relatedArticles as $article) : ?>
                    <div class="card">
                        <?php if (!empty($article['image'])) : ?>
                        <div class="card-image">
                            <?= generateImage($article['image'], $article['title'], "card-img") ?>
                        </div>
                        <?php endif; ?>
                        <div class="card-content">
                            <h3><?= htmlentities($article['title']) ?></h3>
                            <p><?= getExcerpt(htmlentities($article['content']), 100) ?></p>
                            <a href="article.php?id=<?= $article['id'] ?>" class="read-more">Läs artikel</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>