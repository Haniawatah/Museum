<div class="hero">
    <div class="container">
        <h2>Om Begravningsmuseum Online</h2>
        <p>Digitalt museum för begravningsseder och bruk.</p>
    </div>
</div>

<div class="container">
    <div class="about-container">
        <div class="about-content">
            <?php if (!empty($aboutHtml)) : ?>
                <?= $aboutHtml ?>
            <?php else : ?>
                <h2>Vårt uppdrag</h2>
                <p>Vi samlar och visar föremål, bilder och texter om hur man tog farväl förr i tiden.</p>

                <h2>Kort om samlingen</h2>
                <p>Här finns kistor, minnestavlor, annonser, sorgkläder och fotografier. Mycket kommer från privata samlingar och arkiv.</p>

                <h2>Teknik</h2>
                <p>Sidan är byggd i PHP och SQLite. Mer om det på dokumentationssidan.</p>
            <?php endif; ?>

            <h2>Statistik</h2>
            <p>Just nu finns <?= (int) ($itemCount ?? 0) ?> föremål, <?= (int) ($articleCount ?? 0) ?> artiklar och <?= (int) ($categoryCount ?? 0) ?> kategorier.</p>

            <h2>Om webbplatsen</h2>
            <p>Sidan är enkel och snabb. Varje sida är en liten PHP-fil som hämtar data och skickar den till en mall.</p>
            <p>Strukturen är rak: public för sidor, view för mallar, src för funktioner och db för databasen.</p>
            <p>Bilder laddas med alt-texter och lazy loading. Bildtexter hämtas från captions.json eller paras ihop med en lista i bildtexter.md.</p>
            <p>Stilen ligger i public/css/style.css. Layouten justerar sig på mobil.</p>

            <p class="note"><a href="doc.php">Läs mer i dokumentationen</a></p>
        </div>

        <div class="about-image">
            <?= generateImage($featuredImage ?: "begravningsbyra_skylt.jpg", $featuredTitle ?: "Begravningsprocession") ?>
        </div>
    </div>

    <div class="about-container">
        <div class="about-image">
            <?= generateImage("hani1.jpg", "Hani vid skrivbordet") ?>
        </div>
        <div class="about-content">
            <h2>Om mig</h2>
            <p>Jag heter Hani och har byggt den här sidan som en del av mina studier. Jag gillar historia och webbutveckling.</p>
        </div>
    </div>
</div>