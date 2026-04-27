<div class="hero">
    <div class="container">
        <h2>Museiföremål</h2>
        <p>Utforska vår samling av historiska begravningsföremål från olika perioder och kategorier.</p>
    </div>
</div>

<div class="container">
    <div class="filters">
        <h3>Filtrera efter kategori</h3>
        <div class="category-filters">
            <a href="objects.php" <?= !isset($_GET['category']) ? 'class="active"' : '' ?>>Alla</a>
            <?php foreach ($categories as $category) : ?>
                <a href="objects.php?category=<?= $category['id'] ?>" 
                   <?= isset($_GET['category']) && $_GET['category'] == $category['id'] ? 'class="active"' : '' ?>>
                    <?= htmlentities($category['name']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="cards-container">
        <?php if (empty($objects)) : ?>
            <p>Inga föremål hittades i denna kategori.</p>
        <?php else : ?>
            <?php foreach ($objects as $object) : ?>
                <div class="card">
                    <div class="card-image">
                        <?= generateImage($object['image'], $object['title'], "card-img") ?>
                    </div>
                    <div class="card-content">
                        <h3><?= htmlentities($object['title']) ?></h3>
                        <p class="meta">Kategori: <?= htmlentities($object['category_name'] ?? 'Okategoriserad') ?></p>
                        <p><?= getExcerpt(htmlentities($object['description']), 100) ?></p>
                        <a href="object.php?id=<?= $object['id'] ?>" class="read-more">Visa detaljer</a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>