-- create_database.sql

PRAGMA foreign_keys = OFF;

-- Drop old tables if they exist (in dependency order)
DROP TABLE IF EXISTS article;
DROP TABLE IF EXISTS items;
DROP TABLE IF EXISTS category;

PRAGMA foreign_keys = ON;

-- Create category table
CREATE TABLE category (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL
);

-- Insert categories relevant to the collection
INSERT INTO category (name) VALUES
('Sorg och kläder'),
('Minnestavlor'),
('Processioner och gravar'),
('Begravningsbyråer'),
('Fordon'),
('Dokument och annonser'),
('Förtäring');

-- Create items table
CREATE TABLE items (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    description TEXT,
    image TEXT,
    category_id INTEGER,
    FOREIGN KEY (category_id) REFERENCES category(id)
);

-- Items mapped to the provided image filenames
INSERT INTO items (title, description, image, category_id) VALUES
('Sorgkläder med slöja', 'Exempel på svart sorgdräkt med slöja, vanlig under sent 1800-tal/tidigt 1900-tal.', 'sorgesloja.jpg', 1),
('Sorgbrosch och nät', 'Sorgsmycke med svart nät och brosch som bars vid begravningar.', 'parlkrans.jpg', 1),
('Gravmonument med obelisk', 'Obeliskformat gravmonument omgivet av kransar.', 'parlkrans_vid_grav.jpg', 3),
('Minnestavla i ram', 'Minnestavla till minne av den avlidne, ofta uppsatt i hemmet.', 'minnestavla.jpg', 2),
('Hästdragen likvagn', 'Praktfull likvagn med dekorationer för högtidliga begravningar.', 'likvagn.jpg', 5),
('Begravningsprocession', 'Begravningsprocession på landsbygden.', 'begravningsfolje.jpg', 3),
('Församlingsblad', 'Exempel på församlingsblad med information om kyrkliga händelser.', 'hakarpsforsamlingsblad20083.png', 6),
('Gravöl', 'Pilsner och glas serverade vid gravöl efter begravningen.', 'gravol.jpg', 7),
('Dödsannonser', 'Tryckta dödsannonser med bibelcitat och upplysningar.', 'dodsannonser.jpg', 6),
('Begravningsfölje', 'Samlat följe vid kistan med sörjande släkt och vänner.', 'begravningsfolje.jpg', 3),
('Begravningsbyrå – skylt', 'Skylt från Upsala Nya Begravningsbyrå.', 'begravningsbyra_skylt.jpg', 4),
('Byggnad med begravningsbyrå', 'Snickerifabrik/Begravningsbyrå med personal framför byggnaden.', 'begravningsbyra_medarbetare.jpg', 4),
('Begravningsbil', 'Modernare likbil/transportfordon för kistor.', 'begravningsbil.jpg', 5),
('Barnbegravning', 'Begravning av barn med särskild utsmyckning och följe.', 'begravning_1800.jpg', 3),
('Uppsala annons', 'Annons för Upsala Begravnings-Byrå, tidigt 1900-tal.', 'annons_begravningsbyra.jpg', 6);

-- Create article table
CREATE TABLE article (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    content TEXT,
    image TEXT,
    created TEXT,
    updated TEXT,
    related_object_id INTEGER,
    FOREIGN KEY (related_object_id) REFERENCES items(id) ON DELETE SET NULL
);

-- BMO: extra legacy texts merged into modern article table
INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Begravningskonfekt',
'<p>Seden att bjuda på sorgekonfekt spred sig under senare hälften av 1800-talet från adeln till borgarfamiljerna i de större städerna. Från 1800-talets slut och fram till 1930-talet var det en vedertagen sedvänja i stora delar av vårt land. Begravningskonfekten beställdes antingen på ortens konditori eller från någon av bygdens karamellgummor. Innehållet i högtidskonfekterna tycks alltid ha varit en tjock glasyr, ibland med någon essens i. Den avlidnes initialer kunde skrivas i svart glasyr ovanpå.</p>
<p>Konfekten hade omslag av svart eller vitt krusat papper och dekor av tyll och spets. Ofta dekorerades de med sentimentala texter som monterades på konfekternas ovansida med en liten änglabild, ett kors eller något liknande. Vanligtvis serverades konfekten före begravningen men även direkt då gästerna återvänt till sorgehuset efter begravningshögtiden. Ofta sparades begravningskonfekten till minne av den avlidne och lades undan i stället för att ätas upp.</p>',
'begravningskonfekt_svart_tro_hopp_karlekx2.jpg', '2010-10-14', '2010-10-14', NULL);

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Minnestavlor',
'<p>Bruket med begravningstavlor får allt större utbredning i början av 1800-talet och är vanligast i sydvästra Sverige, Halland, västra Småland och sydöstra Skåne. Seden upphörde under 1900-talets första decennier. Minnestavlorna består ofta av namn på den döde, födelsedatum, dödsdatum och en hyllningstext i form av en vers som omges av kors, kistor, änglar, sorgtråd, urnor m.m.</p>
<p>Bland dem som målade minnestavlor fanns ofta i äldre tider skollärare och indelta soldater som lärt sig skriva, ibland också församlingens klockare. Efter folkskolestadgans införande 1842 lärde sig allt flera att läsa och skriva, vilket gjorde att även lantbrukare kunde måla minnestavlor vid sidan av sitt ordinarie arbete. En bygdekonstnär som hade en egen personlig stil kunde bli tongivande i en hel trakt och hans tavlor kom att pryda väggarna i många hem till minne av en kär anhörig som gått bort.</p>',
'minnestavla.jpg', '2010-10-14', '2010-10-14', NULL);

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Pärlkransar',
'<p>Kransar gjorda av glaspärlor hängdes på gravkorset eller lades på graven. Den tunna tråden med glaspärlor formades till spiraler, blad eller blommor. Bruket kom ursprungligen från Italien och Frankrike men började förekomma i Sverige under senare delen av 1800-talet. Man lade den på kistan i hemmet och sedan följde kransen kistan till gravsättningen då man lade kransen på graven.</p>
<p>Trots att metalltråden rostade och glaspärlorna kunde gå sönder av frosten varade kransarna längre än de av naturligt material. Efter en tid tog man hem kransen och förvarade den på loge eller vind för att användas vid nästa dödsfall. Först på 30-talet försvann de från kyrkogårdarna; på landsbygden kunde de dock ses ända in på 50- och 60-talen.</p>',
'parlkrans.jpg', '2010-10-14', '2010-10-14', NULL);

-- Cleaned legacy articles (removed broken CSV dump)

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Om BMO',
'<p>Begravningsmuseum Online (BMO) finns för att vårda ett kulturarv av seder och bruk kring begravningar. Vilka var de seder och bruk som användes vid begravningar för ett eller två sekel sedan? Vi glömmer snabbt. BMO finns för att vårda minnen av gångna tiders seder och bruk. Förhoppningsvis ger det oss en förståelse för hur det var på farfars och mormors tid, kanske kan det även hjälpa oss att nyansera vår bild av hur vi gör idag.</p>
<p>Denna webbplats är resultat av ett samarbete mellan Ronny Holm, Mikael Roos och studenter på kursen "Databaser, HTML, CSS och skriptbaserad PHP-programmering" vid Blekinge Tekniska Högskola.</p>
<p>Texterna på BMO är skapade av Ronny Holm och Mikael Roos, om inte annat anges. Bilderna som används är från Ronny Holms privata samling. De objekt som finns på BMO är från Ronny Holms privata samling om inget annat anges.</p>
<p>Varje student har skapat ett eget BMO, mer eller mindre inspirerade av sina med-studenters arbeten, input från Ronny Holm i sin funktion som kund samt input och feedback från kursens lärare.</p>
<p>Text och material på denna webbplats är publicerat enligt licensen <a href="http://creativecommons.org/licenses/by-sa/3.0/">Creative Commons Attribution Share-Alike License v3.0</a> om inte annat anges.</p>
<p>Denna webbplatsen har ingen koppling till det befintliga Begravningsmuseum som fortfarande finns i Ljungby.</p>',
NULL, '2011-04-13', '2011-04-13', NULL);

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Begravningsfest och Gravöl - ett stort kalas',
'<p>När ett dödsfall inträffat, fick de närmaste anhöriga bråda dagar. Den döde skulle med heder och aktning komma i jorden. Men det gällde också att rusta för begravningskalaset. Ofta skedde bjudningen på själva begravningsdagen. Inbjudning skickades ut i samband med att dödsfallet meddelades. De som var bjudna dök oftast upp, man tackade hellre nej till bröllop än till en begravning.</p>
<p>Vid större begravningskalas hade gästerna med sig "förning", husmödrarna rådslog vilken förning som skulle medtagas så att det blev lagom mycket av varje sort. vanliga matvaror i en förningskorg var bröd, mjölk, smör, ost, ägg, gröt, färdiga stekar, fårlår, höns, fläsk, äggpannkakor, puddingar, tårtor och kakor.</p>
<p>Ett begravningskalas var lika ståtligt och storartat som ett bröllop. Man dukade i vitt och svart i husets finaste rum, detta var ofta samma rum som den döde stått lik i, på detta sätt ansåg man att man hedrade den avlidne. Var huset för litet så dukade man även hos grannen. Ett kalas kunde pågå i två gårdar samtidigt.</p>
<p>Borden prålade av maträtter och dryck. Man åt i omgångar, smårgåsbord, soppa, varmrätt och efterätt.</p>
<p>Vid en begravning anno 1795 skrev Märta Helena Reenstierna följande om maten:</p>
<p>"Efter jordfästningen kommo alla hit, och undfägnades först med Renskt vin och Confect, sedan med en Soupée af 10 rätter, Désere, Sylt, Pounch, Biscop (bål), och viner."</p>
<p>Känsloläget var ofta långt ifrån bedrövat vid dessa tillställningar. Man kunde höra gästerna säga "Det var en riktigt trevlig begravning!". Det var inte alla bröllop som nådde samma nivå av glädje och uppslupenhet. Man skämtade, berättade historier, gissade gåtor och spelade kort. Ibland dansade man till och med.</p>
<p>Källa: "Seder och bruk vid livets slut, bok av Lars Bondeson"</p>',
'gravol.jpg', '2011-04-13', '2011-04-13', NULL);

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Begravningsseder och bruk – Bakgrund',
'<p>Följande artikel är skriven av Maggy Larsson och är publicerad i "Hakarps Församlingsblad, Höst, Nr 3 - 2008". Maggy har gett sin tillåtelse att vi använder den.</p>
<p>Artikeln skrevs efter att församlingen gjorde en resa till Begravningsmuséet i Ljungby. Därefter anordnade församlingen en egen utställning. Som avslutning på utställningen berättade kyrkogårdschefen och grundaren av begravningsmuséet, Ronny Holm, om gamla begravningsseder.</p>
<p>Artikeln bygger på Ronny Holm''s anförande och återges med hjälp av texter från Begravningsmuséet i Ljungby och från boken ”Begravningsseder i förändring”.</p>
<p>Bilderna kommer från Ronny Holms samling och är redigerade av Mikael Roos som även skrivit bildtexterna samt redigerat artikel för webb-bruk.</p>',
'begravning_1800.jpg', '2010-09-10', '2010-09-10', NULL);

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Förr i tiden',
'<p>Begravningen skedde förr i tiden ganska snart efter dödsfallet och den döde bars från hemmet till graven. Kring mitten av 1800-talet blev det allt vanligare att man körde den döde till kyrkan med häst och vagn.</p>',
'begravningsfolje.jpg', '2010-09-10', '2010-09-10', 6);

-- Split into separate articles

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Den första likvagnen i Hakarp',
'<p>Den första likvagnen i Hakarp tillverkades av Granlunds Vagnfabrik i Gränna. Fabriken var berömd för leveranser till hovet, Finland och Ryssland. Vagnarna gjordes helt för hand. Kyrkoherden Knut Anders Sandström (präst i Hakarp 1903-1923) skänkte vagnen till församlingen 1907. Vagnen användes i Hakarp mellan åren 1907 och 1948. Som ny kostade vagnen ca 700 kronor. Men då vagnen så småningom ansågs ”livsfarlig” med dåliga bromsar överlämnades den till länsmuseet. För 1 krona inköptes Huskvarnaförsamlingens likvagn. I Huskvarna anska</p>',
'likvagn.jpg', '2010-09-10', '2010-09-10', NULL);


INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Gravöl',
'<p>Att ställa till med stort kalas i sorgehuset efter begravningen var förr en självklarhet. Det är först under 1900-talets gång som begravningar och gravöl omformats till minnesstunder i form av stillsamma och lågmälda samkväm, ofta i litet format. Tidigt på begravningsdagens morgon samlades alla inbjudna gäster i sorgehuset för att äta frukost. Efter jordfästningen och gudstjänsten var det åter dags att bege sig till sorgehuset. Det var nu den stora festen skulle börja. Festens form vid ett gravöl skilde sig inte nämnvärt från ett bröllop i äldre tid.</p>
<p>Gästerna skulle ha förning med sig. Vanliga matvaror i förningen var bröd, smör, ost, ägg, gröt, kött, fläsk, pudding och ostkakor. Gästerna skulle ha förning med sig tillbaka när bjudningen var över. Många gånger bestod den av smakbitar av de övriga gästernas förning men det förekom också att värdinnan ställde till med brödbak för att gästerna skulle få något med sig hem. Det var vanligt med stora begravningskringlor – sockerkringlor – av vete eller saffran. I regel var de så väl tilltagna, att de kunde hängas på armen. Ju större, desto bättre blev anseendet för värdfolket och desto mer hedrades den döde.</p>',
'gravol.jpg', '2010-09-10', '2010-09-10', NULL);

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Dödsannonser',
'<p>Dödsannonser förekom i dagstidningarna först på 1850-talet. Från början hade de formen av ett kort och mycket formellt tillkännagivande. Längre fram blev det vanligt att tillfoga uppgifter om tidpunkt och plats för begravningen. I början av 1900-talet uppstod bruket att sätta ut de sörjandes förnamn i annonsen. Det blev också vanligt att referera till en bibel- eller psalmvers. På 1930-talet bortföll uträkningen av den avlidnes exakta ålder liksom uppgiften om klockslaget då döden inträffade.</p>
<p>Vid tiden kring sekelskiftet kunde man se de första korsen i annonserna, men först vid mitten på 1900-talet hade korssymbolen slagit igenom helt. Nyårsaftonen 1977 förekom den första blomman i en dödsannons och idag har vi många symboler att välja bland, mer än 250 stycken. Valet av symbol motiveras oftast av att det ska passa in på den döda.</p>',
'dodsannonser.jpg', '2010-09-10', '2010-09-10', NULL);

INSERT INTO article (title, content, image, created, updated, related_object_id) VALUES
('Klädsel',
'<p>Det ansågs allmänt att de anhöriga skulle sörja den döde ett år. Under den tiden skulle festliga tillställningar undvikas. Den sörjande borde också bära en särskild klädedräkt för att utåt visa sin sorg. Svart är av traditionen sorgens färg och den svarta sorgdräkten blev vanlig i slutet av 1600-talet. Inom de borgerliga samhällsklasserna var frack och hög hatt långt fram i vår egen tid det vanliga sorgplagget för män.</p>
<p>Det mest slående inslaget i den kvinnliga sorgdräkten har annars varit sorgslöjan, som de närmast anhöriga bar under hela sorgetiden. Slöjans längd skulle stå i proportion till sorgens ”djup”. Den svarta, kvinnliga sorgdräkten kompletterades förr i tiden av vita förkläden, en sed som först brukats i samband med hovsorg. Men många hade inte fler plagg än som de bar. För dem blev sorgförklädet en möjlighet att klä sig i sorg. Högborgerliga kvinnor bar ”Smäck och gravor”, snibbmössor med flor, vid begravningar och kondoleansvisiter.</p>',
'sorgesloja.jpg', '2010-09-10', '2010-09-10', NULL);
