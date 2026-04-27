<div class="documentation">
    <h1>Dokumentation</h1>

    <h2>Vad är det här?</h2>
    <p>Den här webbplatsen samlar föremål och texter om gamla begravningsseder. Den är byggd i PHP med SQLite och enkla mallar.</p>

    <h2>Hur sidan är uppbyggd</h2>
    <p>I mappen public ligger sidorna (t.ex. home.php och objects.php). De hämtar data och skickar vidare till en mall i view/template. Hjälpfunktioner och databasanslutning finns i src. Databasen och SQL-seed finns i db.</p>

    <h2>Sidor</h2>
    <ul>
        <li>home.php – start med några utvalda föremål och artiklar</li>
        <li>objects.php – lista med filter per kategori</li>
        <li>object.php?id=… – detaljer för ett föremål</li>
        <li>article.php – lista artiklar / article.php?id=… för en artikel</li>
        <li>about.php – om-sida, kan läsa text från databasen</li>
        <li>doc.php – den här sidan</li>
    </ul>

    <h2>Bilder</h2>
    <p>Bilder hanteras av generateImage(). Den lägger till alt-text och lazy loading och försöker hitta filen även om man bara skriver basnamnet.</p>

    <h2>Databasen</h2>
    <p>SQLite via PDO. Tre tabeller: category, items och article. Artiklar kan kopplas till ett föremål. SQL för att skapa och fylla tabellerna finns i db/create_database.sql.</p>

    <h2>Utseende</h2>
    <p>Stil finns i public/css/style.css. Layouten är responsiv och fungerar på mobil, surfplatta och dator.</p>

    <h2>Tillgänglighet</h2>
    <p>Vi försöker använda alt-texter, tydliga rubriker och bra kontraster.</p>

    <h2>Framåt</h2>
    <p>Planer: sökfunktion, enkel admin och fler bilder i flera storlekar.</p>

    <p class="sign-off">— Hani, 2025-02-15</p>
</div>