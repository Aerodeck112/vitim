<?php
declare(strict_types=1);

/**
 * Conținutul inițial al serviciilor. După instalare se editează din Panou → Conținut → Servicii.
 */
return [
    // =====================================================================
    // IT & SUPORT
    // =====================================================================
    [
        'slug' => 'mentenanta-it',
        'category' => 'it',
        'title' => 'Mentenanță IT pentru firme',
        'h1' => 'Mentenanță IT pentru firme – abonament lunar, fără griji',
        'tagline' => 'Abonament lunar: monitorizare, update-uri, suport',
        'icon' => 'server',
        'onsite' => 1,
        'featured' => 1,
        'excerpt' => 'Abonament lunar de mentenanță IT: monitorizare, actualizări, backup verificat, suport remote nelimitat și intervenții la sediu în Mureș, Bistrița-Năsăud și Alba.',
        'meta_title' => 'Mentenanță IT firme – abonament lunar | Mureș, Bistrița, Alba',
        'meta_description' => 'Mentenanță IT pentru firme cu abonament lunar: monitorizare 24/7, update-uri, backup verificat, suport remote și intervenții la sediu în Mureș, Bistrița-Năsăud și Alba.',
        'keywords' => 'mentenanta it, mentenanta it firme, abonament it, outsourcing it, administrare retea, firma it targu mures',
        'features' => [
            ['icon' => 'eye', 'title' => 'Monitorizare proactivă', 'text' => 'Urmărim starea calculatoarelor, serverelor și a rețelei și intervenim înainte ca o problemă să te oprească din lucru.'],
            ['icon' => 'refresh', 'title' => 'Actualizări gestionate', 'text' => 'Windows, macOS, aplicații, firmware de router și imprimante – aplicate controlat, fără surprize în mijlocul zilei.'],
            ['icon' => 'database', 'title' => 'Backup verificat', 'text' => 'Backup automat, cu copii în afara sediului și teste periodice de restaurare. Nu presupunem că merge – verificăm.'],
            ['icon' => 'headset', 'title' => 'Suport remote inclus', 'text' => 'Echipa ta ne sună sau ne scrie și rezolvăm de la distanță, de obicei în câteva minute.'],
            ['icon' => 'map', 'title' => 'Intervenții la sediu', 'text' => 'Ore de intervenție on-site incluse în abonament, cu prioritate față de clienții fără contract.'],
            ['icon' => 'file', 'title' => 'Inventar și rapoarte', 'text' => 'Evidența echipamentelor, licențelor și garanțiilor, plus un raport lunar clar cu ce am făcut.'],
        ],
        'faq' => [
            ['q' => 'Cât costă un abonament de mentenanță IT?', 'a' => 'Prețul depinde de numărul de stații de lucru, servere și de câte ore de intervenție la sediu vrei incluse. După un audit gratuit primești o ofertă fixă pe lună, fără costuri ascunse.'],
            ['q' => 'Ce se întâmplă dacă am o urgență?', 'a' => 'Clienții cu abonament au prioritate. Preluăm urgența remote imediat, iar dacă e nevoie de deplasare, venim cu prioritate în Mureș, Bistrița-Năsăud sau Alba.'],
            ['q' => 'Pot păstra IT-istul intern?', 'a' => 'Da. Putem lucra ca suport de nivel 2 pentru omul tău de IT: preluăm serverele, securitatea și proiectele mari, iar el se ocupă de problemele de zi cu zi.'],
            ['q' => 'Există perioadă minimă de contract?', 'a' => 'Recomandăm minimum 3 luni pentru ca monitorizarea și optimizările să își arate efectul, dar discutăm flexibil în funcție de nevoile firmei.'],
        ],
        'body' => <<<'HTML'
<h2>De ce abonament de mentenanță IT și nu „chemăm pe cineva când se strică”?</h2>
<p>Pentru o firmă, fiecare oră în care calculatoarele, serverul sau internetul nu funcționează înseamnă bani pierduți: angajați care nu pot lucra, facturi care nu pleacă, clienți care așteaptă. Modelul „reparăm când se strică” pare ieftin până în ziua în care se strică ceva important.</p>
<p>Cu un <strong>abonament de mentenanță IT</strong> plătești un cost fix lunar, iar noi avem grijă ca problemele să nu apară. Monitorizăm, actualizăm, facem backup și intervenim din timp. Tu știi exact cât te costă IT-ul în fiecare lună.</p>

<h2>Ce include mentenanța IT VITIM</h2>
<ul>
<li><strong>Stații de lucru</strong> – Windows și macOS: actualizări, antivirus/EDR, optimizare, conturi de utilizator, imprimante.</li>
<li><strong>Servere și NAS</strong> – Windows Server, Linux, Synology/QNAP: monitorizare, actualizări, spațiu de stocare, drepturi de acces.</li>
<li><strong>Rețea și internet</strong> – routere, firewall, Wi-Fi, switch-uri, VPN pentru lucru de acasă.</li>
<li><strong>Email și conturi</strong> – Microsoft 365 sau Google Workspace: utilizatori noi, parole, licențe, securitate.</li>
<li><strong>Backup</strong> – copii automate, criptate, cu păstrare în afara sediului și test de restaurare.</li>
<li><strong>Helpdesk</strong> – telefon, email, WhatsApp și conectare remote securizată.</li>
</ul>

<h2>Remote când se poate, la sediu când e nevoie</h2>
<p>Majoritatea solicitărilor se rezolvă remote, în câteva minute, fără deplasare. Pentru restul – un echipament nou, cablare, un server care trebuie înlocuit – venim la sediul tău în <strong>județele Mureș, Bistrița-Năsăud și Alba</strong>: Târgu Mureș, Reghin, Sighișoara, Bistrița, Alba Iulia, Aiud, Blaj, Sebeș și împrejurimi.</p>

<h2>Pentru cine este potrivit</h2>
<ul>
<li>Firme cu 3–100 de calculatoare care nu vor (sau nu pot) angaja un departament IT.</li>
<li>Cabinete medicale, birouri de contabilitate, notariate și cabinete de avocatură, unde datele sunt critice.</li>
<li>Magazine, service-uri, hoteluri și pensiuni care depind de casa de marcat, POS și internet.</li>
<li>Firme cu IT intern care au nevoie de un partener pentru proiecte mari și securitate.</li>
</ul>

<div class="callout"><strong>Primul pas este gratuit:</strong> facem un audit rapid al infrastructurii tale, îți spunem ce riscuri vedem și îți trimitem o ofertă fixă lunară.</div>

<h2>Cum începem colaborarea</h2>
<ol>
<li><strong>Audit și inventar</strong> – vedem ce echipamente, licențe și riscuri ai.</li>
<li><strong>Remedieri inițiale</strong> – rezolvăm problemele urgente găsite (backup lipsă, parole slabe, echipamente neactualizate).</li>
<li><strong>Monitorizare și mentenanță continuă</strong> – intrăm în ritmul lunar, cu raport clar la final de lună.</li>
</ol>
HTML,
    ],
    [
        'slug' => 'suport-it-remote',
        'category' => 'it',
        'title' => 'Suport IT remote',
        'h1' => 'Suport IT remote – problemele rezolvate în minute, de oriunde',
        'tagline' => 'Helpdesk rapid, în toată România',
        'icon' => 'headset',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Helpdesk IT prin telefon, email și conectare remote securizată. Rezolvăm rapid problemele de calculator, email, imprimante și aplicații – oriunde în România.',
        'meta_title' => 'Suport IT remote pentru firme – helpdesk rapid | VITIM',
        'meta_description' => 'Suport IT remote pentru firme și profesioniști: probleme de calculator, email, Office, imprimante și aplicații rezolvate rapid prin conectare securizată. Toată România.',
        'keywords' => 'suport it remote, helpdesk it, asistenta it la distanta, suport tehnic calculator, it support romania',
        'features' => [
            ['icon' => 'zap', 'title' => 'Răspuns rapid', 'text' => 'Preluăm solicitarea imediat în programul de lucru; clienții cu abonament au prioritate.'],
            ['icon' => 'lock', 'title' => 'Conectare securizată', 'text' => 'Conexiune criptată, doar cu acordul tău, și jurnal complet al fiecărei sesiuni.'],
            ['icon' => 'monitor', 'title' => 'Windows, macOS, Linux', 'text' => 'Sisteme de operare, drivere, lentoare, erori, actualizări blocate.'],
            ['icon' => 'mail', 'title' => 'Email și Office', 'text' => 'Outlook, Microsoft 365, Gmail/Google Workspace, Teams, OneDrive, Drive.'],
            ['icon' => 'printer', 'title' => 'Imprimante și periferice', 'text' => 'Instalare, scanare pe email, drivere, partajare în rețea.'],
            ['icon' => 'users', 'title' => 'Conturi și acces', 'text' => 'Utilizatori noi, resetare parole, drepturi de acces, autentificare în doi pași.'],
        ],
        'faq' => [
            ['q' => 'Cum funcționează o sesiune de suport remote?', 'a' => 'Ne suni sau ne scrii, îți trimitem un link de conectare, iar tu aprobi accesul. Vezi tot ce facem pe ecran și poți închide sesiunea oricând.'],
            ['q' => 'Este sigur să las pe cineva să se conecteze la calculatorul meu?', 'a' => 'Da, folosim soluții profesionale cu criptare, conexiune doar cu aprobarea ta și jurnal al sesiunilor. Nu păstrăm acces permanent fără acordul tău scris.'],
            ['q' => 'Oferiți suport remote și persoanelor fizice?', 'a' => 'Ne concentrăm pe firme și profesioniști (PFA, cabinete), dar putem ajuta și persoane fizice pentru probleme punctuale.'],
            ['q' => 'Cum se tarifează?', 'a' => 'Fie inclus în abonamentul de mentenanță, fie per intervenție, cu tarif orar și minim de facturare anunțat dinainte.'],
        ],
        'body' => <<<'HTML'
<h2>Suport IT fără deplasări și fără așteptare</h2>
<p>Cele mai multe probleme IT de zi cu zi – un email care nu pleacă, o imprimantă care nu mai scanează, un program care nu pornește, un calculator lent – se rezolvă <strong>remote, în câteva minute</strong>. Fără să aștepți un tehnician, fără costuri de deplasare.</p>

<h2>Ce rezolvăm remote</h2>
<ul>
<li>Probleme de <strong>Windows și macOS</strong>: erori, lentoare, actualizări blocate, drivere.</li>
<li><strong>Email</strong>: configurare Outlook, căsuțe pline, sincronizare pe telefon, reguli și semnături.</li>
<li><strong>Microsoft 365 și Google Workspace</strong>: licențe, utilizatori, partajare fișiere, Teams și Meet.</li>
<li><strong>Imprimante și scanere</strong>: instalare, scan-to-email, partajare în rețea.</li>
<li><strong>Aplicații de business</strong>: programe de contabilitate, facturare, e-Factura/SPV, semnătură electronică.</li>
<li><strong>Securitate</strong>: verificare de viruși, emailuri suspecte, autentificare în doi pași.</li>
</ul>

<h2>Remote în toată țara</h2>
<p>Suportul remote nu depinde de distanță: lucrăm cu firme din toată România. Pentru clienții din <strong>Mureș, Bistrița-Năsăud și Alba</strong> putem completa oricând cu o intervenție la sediu.</p>

<div class="callout">Ai o problemă acum? Sună-ne și începem imediat, sau scrie-ne pe WhatsApp o captură de ecran cu eroarea.</div>
HTML,
    ],
    [
        'slug' => 'reparatii-it',
        'category' => 'service',
        'title' => 'Reparații IT: PC, laptop, servere',
        'h1' => 'Reparații calculatoare, laptopuri și servere pentru firme',
        'tagline' => 'Diagnoză, reparații și upgrade-uri',
        'icon' => 'wrench',
        'onsite' => 1,
        'featured' => 0,
        'excerpt' => 'Diagnoză și reparații pentru calculatoare, laptopuri, servere, imprimante și echipamente de rețea, plus telefoane și tablete. Upgrade SSD și RAM, reinstalări, reparații pe placa de bază – la sediu sau în atelier.',
        'meta_title' => 'Reparații calculatoare și laptopuri pentru firme | Mureș, Alba, Bistrița',
        'meta_description' => 'Service IT: reparații PC, laptopuri, servere și imprimante, upgrade SSD/RAM, reinstalare Windows, curățare. Intervenții la sediu în Mureș, Bistrița-Năsăud și Alba.',
        'keywords' => 'reparatii calculatoare, reparatii laptop, service it, service calculatoare targu mures, upgrade ssd, reparatii servere',
        'features' => [
            ['icon' => 'search', 'title' => 'Diagnoză clară', 'text' => 'Îți spunem ce s-a stricat, cât costă reparația și dacă merită – înainte să începem.'],
            ['icon' => 'hard-drive', 'title' => 'Upgrade SSD și RAM', 'text' => 'Un calculator de 4–5 ani poate deveni din nou rapid cu un upgrade inteligent.'],
            ['icon' => 'laptop', 'title' => 'Laptopuri', 'text' => 'Ecrane, tastaturi, balamale, baterii, încărcare, supraîncălzire.'],
            ['icon' => 'server', 'title' => 'Servere și NAS', 'text' => 'Discuri RAID, surse, plăci, migrare pe hardware nou fără pierderi de date.'],
            ['icon' => 'printer', 'title' => 'Imprimante și rețea', 'text' => 'Imprimante de birou, routere, switch-uri, access point-uri Wi-Fi.'],
            ['icon' => 'shield', 'title' => 'Datele rămân în siguranță', 'text' => 'Facem copie de siguranță înainte de orice intervenție riscantă.'],
        ],
        'faq' => [
            ['q' => 'Veniți la sediu sau trebuie să aduc echipamentul?', 'a' => 'Ambele variante. Multe reparații le facem direct la sediul tău în Mureș, Bistrița-Năsăud și Alba; pentru reparații complexe preluăm echipamentul și îl aducem înapoi.'],
            ['q' => 'Cât durează o reparație?', 'a' => 'Diagnoza durează de obicei câteva ore. Reparațiile uzuale (SSD, RAM, reinstalare) se fac în 1–2 zile; piesele comandate pot adăuga câteva zile.'],
            ['q' => 'Merită să repar sau să cumpăr un calculator nou?', 'a' => 'Îți spunem sincer. Dacă reparația costă peste 40–50% din valoarea unui echipament nou echivalent, îți recomandăm înlocuirea și te ajutăm să alegi.'],
            ['q' => 'Ce se întâmplă cu datele mele?', 'a' => 'Tratăm datele ca fiind confidențiale. Înainte de intervențiile riscante facem copie de siguranță, iar la cerere semnăm acord de confidențialitate.'],
        ],
        'body' => <<<'HTML'
<h2>Service IT pentru firme, cu diagnoză onestă</h2>
<p>Un calculator care nu mai pornește sau un server care dă erori nu trebuie să-ți blocheze activitatea. Facem <strong>diagnoză rapidă</strong>, îți spunem exact ce e de făcut și cât costă, iar tu decizi. Fără „am schimbat tot, ca să fim siguri”.</p>

<h2>Ce reparăm</h2>
<ul>
<li><strong>Calculatoare desktop și all-in-one</strong>: nu pornesc, se restartează, se supraîncălzesc, sunt lente.</li>
<li><strong>Laptopuri</strong>: ecran, tastatură, baterie, mufă de încărcare, balamale, lichid vărsat.</li>
<li><strong>Servere și NAS</strong>: discuri defecte, RAID degradat, surse, migrare pe hardware nou.</li>
<li><strong>Imprimante și multifuncționale</strong> de birou.</li>
<li><strong>Echipamente de rețea</strong>: routere, switch-uri, Wi-Fi, cablare structurată.</li>
<li><strong>Telefoane și tablete</strong>: vezi <a href="/servicii/reparatii-telefoane-tablete">reparații telefoane și tablete</a>.</li>
</ul>

<h2>Reparații pe placa de bază</h2>
<p>Când defectul e pe placă (nu pornește, scurtcircuit, lichid vărsat), nu schimbăm placa întreagă: o <a href="/servicii/reparatii-placi-de-baza">reparăm la nivel de componentă</a>, cu microscop și stație de lipit profesională. Costă mai puțin și îți păstrezi aparatul.</p>

<h2>Upgrade-uri care chiar se simt</h2>
<p>Cel mai eficient upgrade pentru un calculator mai vechi este înlocuirea hard-diskului clasic cu un <strong>SSD</strong>, plus memorie RAM suplimentară. Diferența de viteză e de multe ori spectaculoasă, la o fracțiune din prețul unui echipament nou.</p>

<h2>Unde intervenim</h2>
<p>La sediul tău în <strong>județele Mureș, Bistrița-Năsăud și Alba</strong>, sau în atelier pentru reparațiile care necesită mai mult timp. Pentru firmele cu abonament de mentenanță, reparațiile au prioritate.</p>

<div class="callout">Calculatorul a căzut sau ai vărsat lichid pe el? <strong>Oprește-l imediat</strong> și nu încerca să-l pornești din nou – crești șansele de reparație și de salvare a datelor.</div>
HTML,
    ],
    [
        'slug' => 'reparatii-placi-de-baza',
        'category' => 'service',
        'title' => 'Reparații plăci de bază (nivel componentă)',
        'h1' => 'Reparații plăci de bază la nivel de componentă: laptop, PC, telefon, tabletă',
        'tagline' => 'Microsoldering, BGA, diagnoză electronică',
        'icon' => 'chip',
        'onsite' => 0,
        'featured' => 1,
        'excerpt' => 'Reparăm plăcile de bază pe care alte service-uri le declară „irecuperabile”: scurtcircuite, lipsă alimentare, urme de lichid, cipuri defecte. Diagnoză electronică și microsoldering pentru laptopuri, calculatoare, telefoane, tablete și console.',
        'meta_title' => 'Reparații plăci de bază laptop, telefon, PC – microsoldering | Târgu Mureș',
        'meta_description' => 'Reparații plăci de bază la nivel de componentă: laptopuri, telefoane, tablete, PC-uri, console. Scurtcircuite, lipsă alimentare, oxidare, BGA, înlocuire cipuri. Diagnoză înainte de orice cost.',
        'keywords' => 'reparatii placa de baza, reparatii placa de baza laptop, reparatii placa de baza telefon, microsoldering, reballing bga, laptop nu porneste, telefon nu porneste, reparatii placi de baza targu mures, service placi de baza',
        'features' => [
            ['icon' => 'microscope', 'title' => 'Microsoldering sub microscop', 'text' => 'Lucrăm pe componente de dimensiunea unui fir de nisip: condensatoare, bobine, conectori, circuite integrate.'],
            ['icon' => 'zap', 'title' => 'Scurtcircuite și lipsă alimentare', 'text' => 'Găsim componenta care a cedat, nu schimbăm placa întreagă „ca să fie sigur”.'],
            ['icon' => 'droplet', 'title' => 'Urme de lichid și oxidare', 'text' => 'Curățare, tratarea coroziunii și refacerea traseelor afectate de apă, cafea sau alte lichide.'],
            ['icon' => 'chip', 'title' => 'Cipuri și BGA', 'text' => 'Înlocuire de circuite de încărcare și alimentare, controlere, cipuri grafice; reballing BGA unde se justifică.'],
            ['icon' => 'smartphone', 'title' => 'Orice tip de aparat', 'text' => 'Laptopuri, calculatoare, telefoane, tablete, console, plăci de la echipamente de birou.'],
            ['icon' => 'hard-drive', 'title' => 'Salvarea datelor', 'text' => 'Uneori placa trebuie readusă la viață doar cât să recuperăm datele. Și asta facem.'],
        ],
        'faq' => [
            ['q' => 'Alt service mi-a spus că placa de bază nu se mai poate repara. Mai are rost să vin?', 'a' => 'Da, merită o evaluare. Multe service-uri doar schimbă placa întreagă sau declară aparatul irecuperabil, pentru că nu lucrează la nivel de componentă. Noi căutăm exact piesa care a cedat și o înlocuim.'],
            ['q' => 'Cât costă reparația unei plăci de bază?', 'a' => 'Depinde de defect: o componentă simplă de pe traseul de alimentare costă mult mai puțin decât o intervenție BGA. După diagnoză îți spunem prețul exact și decizi tu dacă mergem mai departe.'],
            ['q' => 'Laptopul sau telefonul a luat apă. Ce fac?', 'a' => 'Oprește-l imediat, nu-l pune la încărcat și nu-l usca cu foehnul sau în orez. Adu-l cât mai repede: oxidarea avansează în fiecare zi, iar șansele de reparare scad.'],
            ['q' => 'Datele mele rămân pe aparat?', 'a' => 'Reparația pe placă nu afectează datele în mod normal. Dacă aparatul pornește măcar parțial, facem o copie de siguranță înainte de intervențiile riscante.'],
            ['q' => 'Cât durează?', 'a' => 'Diagnoza se face de regulă în 1–2 zile lucrătoare. Reparația depinde de defect și de disponibilitatea componentelor; îți comunicăm termenul odată cu prețul.'],
        ],
        'body' => <<<'HTML'
<h2>Reparăm placa, nu o aruncăm</h2>
<p>Când un laptop, un telefon sau o tabletă nu mai pornește, cele mai multe service-uri îți propun <strong>înlocuirea plăcii de bază</strong> – de multe ori la un preț apropiat de al unui aparat nou – sau îți spun direct că nu se mai poate face nimic. Noi lucrăm <strong>la nivel de componentă</strong>: identificăm piesa care a cedat și o reparăm sau o înlocuim. Rezultatul: cost mai mic, aparatul tău (cu datele tale) înapoi în funcțiune.</p>

<h2>Defecte pe care le reparăm frecvent</h2>
<ul>
<li><strong>Nu pornește deloc</strong> sau pornește și se oprește imediat.</li>
<li><strong>Nu se încarcă</strong>: circuit de încărcare, mufă, controler USB-C, protecții arse.</li>
<li><strong>Scurtcircuit</strong> pe linia de alimentare după o încărcare cu un încărcător neoriginal sau un șoc electric.</li>
<li><strong>Lichid vărsat</strong>: apă, cafea, suc – oxidare și trasee întrerupte.</li>
<li><strong>Fără imagine</strong>: probleme la cipul grafic, la alimentarea ecranului sau la conectori.</li>
<li><strong>Conectori și porturi rupte</strong>: USB, HDMI, alimentare, conectori de display sau baterie.</li>
<li>Defecte apărute după o <strong>reparație nereușită</strong> în alt service.</li>
</ul>

<h2>Cum lucrăm</h2>
<p>Folosim echipamente profesionale de diagnoză și lucru: <strong>microscop, stație de lipit și de aer cald, sursă de laborator, multimetru și scheme electronice</strong> ale plăcilor. Măsurăm, nu ghicim. Astfel găsim defectul chiar și când el nu se vede cu ochiul liber.</p>
<ol>
<li><strong>Diagnoză</strong> – îți spunem ce s-a defectat și cât costă reparația.</li>
<li><strong>Acordul tău</strong> – nu facem nimic fără confirmare.</li>
<li><strong>Reparație și testare</strong> – aparatul este testat complet înainte să ți-l predăm.</li>
</ol>

<h2>Pentru ce aparate</h2>
<p>Laptopuri și calculatoare (inclusiv MacBook), <a href="/servicii/reparatii-telefoane-tablete">telefoane și tablete</a>, console de jocuri și plăci electronice de la echipamente de birou. Dacă placa nu mai poate fi reparată, încercăm să o readucem la viață doar cât să <a href="/servicii/recuperare-date">recuperăm datele</a>.</p>

<h2>De unde preluăm</h2>
<p>Aduci aparatul la noi sau îl preluăm de la sediul firmei tale în <strong>Mureș, Bistrița-Năsăud și Alba</strong>. Pentru restul țării, ne suni înainte și stabilim cum ne trimiți aparatul.</p>

<div class="callout">Aparatul a luat apă? <strong>Nu-l porni și nu-l pune la încărcat.</strong> Fiecare oră contează – sună-ne și îți spunem ce să faci până ajunge la noi.</div>
HTML,
    ],
    [
        'slug' => 'reparatii-telefoane-tablete',
        'category' => 'service',
        'title' => 'Reparații telefoane și tablete',
        'h1' => 'Reparații telefoane și tablete: ecran, baterie, încărcare, placă de bază',
        'tagline' => 'iPhone, Samsung, Xiaomi, iPad și alte mărci',
        'icon' => 'smartphone',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Reparații pentru telefoane și tablete: ecrane sparte, baterii, mufe de încărcare, camere, aparate care au luat apă și defecte pe placa de bază, pe care alții nu le repară. Diagnoză și preț clar înainte de reparație.',
        'meta_title' => 'Reparații telefoane și tablete – ecran, baterie, placă de bază | Târgu Mureș',
        'meta_description' => 'Service telefoane și tablete: înlocuire ecran și baterie, mufă de încărcare, telefon căzut în apă, nu pornește, reparații placă de bază. iPhone, Samsung, Xiaomi, iPad. Preț clar după diagnoză.',
        'keywords' => 'reparatii telefoane, service telefoane targu mures, reparatii tablete, inlocuire ecran telefon, schimbare baterie telefon, telefon cazut in apa, telefon nu se incarca, reparatii iphone, reparatii samsung, reparatii ipad',
        'features' => [
            ['icon' => 'smartphone', 'title' => 'Ecrane și sticlă', 'text' => 'Înlocuim ecrane sparte, cu dungi, pete sau touch care nu mai răspunde.'],
            ['icon' => 'battery', 'title' => 'Baterii', 'text' => 'Baterie umflată, care ține puțin sau telefon care se închide singur la 20%.'],
            ['icon' => 'plug', 'title' => 'Încărcare', 'text' => 'Mufă de încărcare uzată sau murdară, circuit de încărcare defect, încărcare lentă.'],
            ['icon' => 'droplet', 'title' => 'Căzut în apă', 'text' => 'Curățare și tratare a oxidării; cu cât ajunge mai repede la noi, cu atât mai bine.'],
            ['icon' => 'chip', 'title' => 'Placă de bază', 'text' => 'Nu pornește, nu are semnal, nu se încarcă deloc – reparăm la nivel de componentă.'],
            ['icon' => 'tablet', 'title' => 'Tablete', 'text' => 'iPad, Samsung Galaxy Tab, Lenovo și altele: ecran, baterie, încărcare, placă.'],
        ],
        'faq' => [
            ['q' => 'Ce mărci reparați?', 'a' => 'Lucrăm cu telefoanele și tabletele uzuale: iPhone și iPad, Samsung, Xiaomi, Huawei, Motorola, Oppo, Lenovo și altele. Pentru modelele mai rare verificăm disponibilitatea pieselor înainte să îți dăm un preț.'],
            ['q' => 'Cât durează schimbarea ecranului sau a bateriei?', 'a' => 'Când piesa este pe stoc, de regulă în aceeași zi. Dacă piesa trebuie comandată, îți spunem termenul de la început.'],
            ['q' => 'Telefonul meu nu mai pornește deloc. Se poate repara?', 'a' => 'De cele mai multe ori da. Un telefon care nu pornește are adesea un defect pe placa de bază – un domeniu în care suntem specializați. Facem diagnoza și îți spunem sincer dacă merită.'],
            ['q' => 'Îmi pierd datele?', 'a' => 'Schimbarea ecranului, bateriei sau a mufei nu afectează datele. Pentru reparațiile pe placă îți spunem dinainte dacă există vreun risc. Îți recomandăm totuși o copie de siguranță când aparatul încă pornește.'],
            ['q' => 'Reparați și telefoanele angajaților unei firme?', 'a' => 'Da. Pentru firmele cu care colaborăm preluăm și predăm aparatele la sediu în Mureș, Bistrița-Năsăud și Alba și putem configura telefonul nou sau reparat cu emailul și aplicațiile firmei.'],
        ],
        'body' => <<<'HTML'
<h2>Service de telefoane și tablete, cu specialiști pe placa de bază</h2>
<p>Un ecran spart sau o baterie obosită se schimbă în multe locuri. Diferența apare atunci când telefonul <strong>nu mai pornește, nu se mai încarcă sau a luat apă</strong>. Acolo majoritatea service-urilor se opresc, pentru că defectul este pe placa de bază. Noi suntem <a href="/servicii/reparatii-placi-de-baza">specializați în reparații pe plăci de bază</a>, la nivel de componentă, așa că ducem reparația până la capăt.</p>

<h2>Ce reparăm</h2>
<ul>
<li><strong>Ecrane</strong> sparte, cu dungi, pete negre sau touch care nu mai răspunde.</li>
<li><strong>Baterii</strong> umflate sau care nu mai țin.</li>
<li><strong>Mufe de încărcare</strong>, microfon, difuzor, butoane.</li>
<li><strong>Camere</strong> și sticla camerei.</li>
<li><strong>Aparate căzute în apă</strong> sau în alte lichide.</li>
<li><strong>Defecte pe placa de bază</strong>: nu pornește, bootloop, fără semnal, fără Wi-Fi, nu se încarcă deloc.</li>
<li><strong>Probleme software</strong>: aparat blocat, actualizări eșuate, resetare, transfer de date pe un telefon nou.</li>
</ul>

<h2>Telefoane și tablete</h2>
<p>Lucrăm cu <strong>iPhone, Samsung, Xiaomi, Huawei, Motorola, Oppo</strong> și alte mărci, precum și cu tablete <strong>iPad, Samsung Galaxy Tab, Lenovo</strong> și altele. Înainte de orice reparație primești diagnoza și prețul; lucrăm doar după ce ești de acord.</p>

<h2>Și pentru firme</h2>
<p>Dacă firma ta folosește telefoane și tablete de serviciu, le putem include în <a href="/servicii/mentenanta-it">abonamentul de mentenanță IT</a>: reparații cu prioritate, configurare email și aplicații, protecție și ștergere de la distanță pentru aparatele pierdute.</p>

<h2>Datele de pe telefon</h2>
<p>Dacă telefonul nu mai poate fi reparat economic, încercăm să îl readucem la viață cât să <a href="/servicii/recuperare-date">recuperăm pozele, contactele și conversațiile</a>.</p>

<div class="callout">Telefonul a căzut în apă? <strong>Oprește-l, nu-l încărca și nu-l pune în orez.</strong> Adu-l la noi cât mai repede – oxidarea avansează cu fiecare oră.</div>
HTML,
    ],
    [
        'slug' => 'solutii-google-workspace',
        'category' => 'it',
        'title' => 'Google Workspace & soluții Google',
        'h1' => 'Google Workspace și soluții Google pentru firme',
        'tagline' => 'Email pe domeniu, Drive, Meet, Business Profile',
        'icon' => 'google',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Implementăm și administrăm Google Workspace (Gmail pe domeniu, Drive, Meet, Calendar), migrăm emailurile existente și configurăm Google Business Profile, Analytics și Search Console.',
        'meta_title' => 'Google Workspace pentru firme – implementare, migrare, administrare',
        'meta_description' => 'Email profesional pe domeniul firmei cu Google Workspace: implementare, migrare fără pierderi, securitate, Drive partajat, plus Google Business Profile, Analytics și Search Console.',
        'keywords' => 'google workspace, gmail pe domeniu, email firma, migrare email google, google business profile, google drive firma',
        'features' => [
            ['icon' => 'mail', 'title' => 'Email pe domeniul tău', 'text' => 'nume@firmata.ro în Gmail, cu configurare corectă SPF, DKIM și DMARC – emailurile nu mai ajung în spam.'],
            ['icon' => 'refresh', 'title' => 'Migrare fără pierderi', 'text' => 'Mutăm emailurile, contactele și calendarele din vechiul server fără întreruperi.'],
            ['icon' => 'cloud', 'title' => 'Drive-uri partajate', 'text' => 'Structură de foldere pe departamente, drepturi corecte, fără fișiere pierdute pe laptopuri.'],
            ['icon' => 'lock', 'title' => 'Securitate', 'text' => 'Autentificare în doi pași, politici de parole, ștergere de la distanță pe telefoane pierdute.'],
            ['icon' => 'map', 'title' => 'Google Business Profile', 'text' => 'Apari corect pe Google Maps: categorie, program, poze, recenzii, postări.'],
            ['icon' => 'chart', 'title' => 'Analytics & Search Console', 'text' => 'Măsurare corectă a vizitatorilor și a conversiilor, cu acces doar pentru cine trebuie.'],
        ],
        'faq' => [
            ['q' => 'Google Workspace sau Microsoft 365?', 'a' => 'Depinde de cum lucrează echipa ta. Workspace e excelent pentru colaborare în browser; Microsoft 365 e alegerea naturală dacă folosiți intens Excel și Word desktop. Te ajutăm să alegi și lucrăm cu ambele.'],
            ['q' => 'Pierd emailurile vechi la migrare?', 'a' => 'Nu. Migrăm istoricul de emailuri, contactele și calendarele. Trecerea se face planificat, de obicei peste noapte sau în weekend.'],
            ['q' => 'De ce ajung emailurile firmei în spam?', 'a' => 'De cele mai multe ori lipsesc sau sunt greșite înregistrările SPF, DKIM și DMARC ale domeniului. Le configurăm corect și verificăm livrabilitatea.'],
            ['q' => 'Ne ajutați și cu Google Business Profile?', 'a' => 'Da: creare sau revendicare profil, optimizare completă, strategie de recenzii și postări regulate pentru vizibilitate locală în Google Maps.'],
        ],
        'body' => <<<'HTML'
<h2>Lucrul „în Google”, făcut ca la carte</h2>
<p>Multe firme folosesc deja produse Google – Gmail, Drive, Maps, Analytics – dar de multe ori fiecare angajat cu contul lui personal, fără reguli și fără control. Rezultatul: fișiere pierdute când pleacă un angajat, emailuri care ajung în spam și date răspândite peste tot.</p>
<p>Implementăm <strong>Google Workspace</strong> corect, de la zero sau prin migrare, și îl administrăm pentru tine.</p>

<h2>Google Workspace: ce configurăm</h2>
<ul>
<li><strong>Gmail pe domeniul firmei</strong>, cu aliasuri, grupuri (office@, contact@, facturi@) și semnături unitare.</li>
<li><strong>Autentificarea domeniului</strong> – SPF, DKIM, DMARC – pentru livrabilitate și protecție împotriva falsificării.</li>
<li><strong>Drive-uri partajate</strong> pe departamente, cu drepturi de acces clare.</li>
<li><strong>Calendar și Meet</strong> pentru programări și întâlniri online.</li>
<li><strong>Administrarea dispozitivelor</strong>: telefoane și laptopuri securizate, ștergere de la distanță.</li>
<li><strong>Gemini în Workspace</strong>: activare și bune practici pentru folosirea AI în documente și emailuri.</li>
</ul>

<h2>Vizibilitate în Google: Business Profile, Analytics, Search Console</h2>
<p>Pentru afacerile locale, <strong>Google Business Profile</strong> (fostul Google My Business) aduce apeluri și vizite direct din Google Maps. Îl optimizăm complet și îl legăm de site. Configurăm <strong>Google Analytics 4</strong>, <strong>Search Console</strong> și <strong>Tag Manager</strong>, ca să știi exact de unde vin clienții.</p>
HTML,
    ],

    // =====================================================================
    // SECURITATE & DATE
    // =====================================================================
    [
        'slug' => 'securitate-cibernetica',
        'category' => 'securitate',
        'title' => 'Securitate cibernetică',
        'h1' => 'Securitate cibernetică pentru IMM-uri – protecție reală, nu doar antivirus',
        'tagline' => 'Audit, protecție, backup, instruire',
        'icon' => 'shield',
        'onsite' => 1,
        'featured' => 1,
        'excerpt' => 'Audit de securitate, protecție pentru calculatoare și email, firewall, backup imun la ransomware, autentificare în doi pași și instruirea angajaților. Pregătire pentru cerințele NIS2.',
        'meta_title' => 'Securitate cibernetică pentru firme – audit, ransomware, NIS2',
        'meta_description' => 'Protejează-ți firma de ransomware, phishing și furt de date: audit de securitate, EDR, firewall, backup imutabil, 2FA și instruire anti-phishing. Suport pentru conformare NIS2.',
        'keywords' => 'securitate cibernetica, securitate it firme, protectie ransomware, audit securitate it, nis2 romania, phishing',
        'features' => [
            ['icon' => 'search', 'title' => 'Audit de securitate', 'text' => 'Identificăm punctele slabe: parole, acces, echipamente neactualizate, backup, expunere pe internet.'],
            ['icon' => 'shield', 'title' => 'Protecție endpoint (EDR)', 'text' => 'Mai mult decât un antivirus: detecție comportamentală și izolare automată a amenințărilor.'],
            ['icon' => 'mail', 'title' => 'Email securizat', 'text' => 'Filtrare phishing, SPF/DKIM/DMARC, protecție împotriva fraudelor cu facturi false.'],
            ['icon' => 'database', 'title' => 'Backup anti-ransomware', 'text' => 'Copii imutabile, izolate, care nu pot fi criptate de atacatori.'],
            ['icon' => 'key', 'title' => 'Acces și parole', 'text' => 'Autentificare în doi pași, manager de parole, drepturi minime necesare.'],
            ['icon' => 'users', 'title' => 'Instruirea echipei', 'text' => 'Sesiuni practice anti-phishing și simulări, pentru că oamenii sunt prima linie de apărare.'],
        ],
        'faq' => [
            ['q' => 'Suntem o firmă mică. Chiar suntem o țintă?', 'a' => 'Da. Majoritatea atacurilor sunt automatizate și lovesc oricine are o breșă: parole slabe, echipamente neactualizate, angajați care deschid atașamente. Firmele mici sunt ținte tocmai pentru că sunt mai puțin protejate.'],
            ['q' => 'Ce este NIS2 și mă afectează?', 'a' => 'NIS2 este directiva europeană privind securitatea cibernetică, transpusă în România. Se aplică direct entităților din sectoare critice și importante, dar și furnizorilor lor. Te ajutăm să afli dacă ești vizat și ce măsuri trebuie implementate.'],
            ['q' => 'Ce fac dacă am fost deja atacat?', 'a' => 'Deconectează echipamentele afectate de la rețea (fără să le oprești, dacă e posibil) și sună-ne imediat. Izolăm incidentul, evaluăm pagubele și restaurăm din backup-uri curate.'],
            ['q' => 'Cât costă un audit de securitate?', 'a' => 'Pentru IMM-uri, auditul are un preț fix, stabilit în funcție de numărul de echipamente și locații. Primești un raport clar, cu riscurile ordonate după gravitate și pașii de remediere.'],
        ],
        'body' => <<<'HTML'
<h2>Atacurile nu mai sunt o problemă „doar a firmelor mari”</h2>
<p>Ransomware care criptează toate fișierele, emailuri false care cer plata unei facturi într-un alt cont, conturi compromise din cauza unei parole reutilizate – toate acestea se întâmplă zilnic și firmelor mici și mijlocii din România. Un singur incident poate opri activitatea zile întregi.</p>
<p>Abordarea noastră e simplă: <strong>reducem riscul la un nivel rezonabil, cu măsuri practice</strong>, adaptate bugetului și dimensiunii firmei tale.</p>

<h2>Ce facem concret</h2>
<h3>1. Audit și plan de acțiune</h3>
<p>Analizăm infrastructura, conturile, backup-ul și obiceiurile de lucru. Primești un raport pe înțeles, cu riscurile ordonate după impact și cost.</p>
<h3>2. Protecția echipamentelor și a rețelei</h3>
<ul>
<li>Soluții <strong>EDR</strong> gestionate centralizat pe toate calculatoarele și serverele.</li>
<li><strong>Firewall</strong> configurat corect, segmentarea rețelei (oaspeți, angajați, echipamente).</li>
<li>Actualizări de securitate aplicate constant.</li>
</ul>
<h3>3. Protecția identităților și a emailului</h3>
<ul>
<li><strong>Autentificare în doi pași</strong> pe email, VPN și aplicațiile critice.</li>
<li>Manager de parole pentru echipă.</li>
<li>Filtrare anti-phishing și configurarea <strong>SPF, DKIM, DMARC</strong>.</li>
</ul>
<h3>4. Backup care rezistă la ransomware</h3>
<p>Regula 3-2-1: trei copii, pe două tipuri de medii, una în afara sediului – plus copii <strong>imutabile</strong>, care nu pot fi șterse sau criptate de un atacator. Și, foarte important, <strong>teste periodice de restaurare</strong>.</p>
<h3>5. Oamenii</h3>
<p>Instruiri scurte și practice, simulări de phishing și reguli clare pentru echipă. Cele mai multe incidente încep cu un click.</p>

<h2>NIS2 și conformitate</h2>
<p>Directiva <strong>NIS2</strong> impune măsuri de gestionare a riscurilor cibernetice pentru multe sectoare și, indirect, pentru furnizorii acestora. Te ajutăm cu evaluarea, politicile de securitate și măsurile tehnice necesare, în colaborare cu consultantul tău juridic.</p>

<div class="callout"><strong>Ai primit un email suspect sau crezi că ai un incident?</strong> Nu mai da click pe nimic și sună-ne. În securitate, primele ore contează cel mai mult.</div>
HTML,
    ],
    [
        'slug' => 'recuperare-date',
        'category' => 'securitate',
        'title' => 'Recuperare date',
        'h1' => 'Recuperare date de pe HDD, SSD, stick-uri, carduri și servere',
        'tagline' => 'HDD, SSD, RAID, stick, card, ștergeri accidentale',
        'icon' => 'hard-drive',
        'onsite' => 1,
        'featured' => 1,
        'excerpt' => 'Recuperăm fișiere șterse, partiții pierdute și date de pe hard diskuri, SSD-uri, stick-uri, carduri de memorie, NAS și servere RAID. Evaluare gratuită, confidențialitate totală.',
        'meta_title' => 'Recuperare date HDD, SSD, RAID, stick – evaluare gratuită',
        'meta_description' => 'Recuperare date de pe hard disk, SSD, stick USB, card de memorie, NAS și servere RAID. Fișiere șterse, formatări, defecte logice. Evaluare gratuită și confidențialitate.',
        'keywords' => 'recuperare date, recuperare date hard disk, recuperare date ssd, recuperare fisiere sterse, recuperare date raid, recuperare date targu mures',
        'features' => [
            ['icon' => 'search', 'title' => 'Evaluare gratuită', 'text' => 'Analizăm suportul și îți spunem șansele de reușită și costul înainte de orice intervenție.'],
            ['icon' => 'hard-drive', 'title' => 'HDD și SSD', 'text' => 'Defecte logice, partiții pierdute, formatări accidentale, sectoare defecte.'],
            ['icon' => 'server', 'title' => 'NAS și RAID', 'text' => 'Reconstrucție de volume RAID degradate pe Synology, QNAP și servere.'],
            ['icon' => 'box', 'title' => 'Stick-uri și carduri', 'text' => 'Poze, video și documente de pe stick-uri USB, carduri SD și microSD.'],
            ['icon' => 'lock', 'title' => 'Confidențialitate', 'text' => 'Datele tale nu sunt văzute sau păstrate. La cerere semnăm acord de confidențialitate.'],
            ['icon' => 'check-circle', 'title' => 'Plătești doar dacă reușim', 'text' => 'Pentru majoritatea cazurilor, tariful se aplică doar dacă recuperăm datele importante pentru tine.'],
        ],
        'faq' => [
            ['q' => 'Ce fac imediat după ce am pierdut datele?', 'a' => 'Nu mai scrie nimic pe dispozitiv, nu instala programe de recuperare pe el și nu îl mai porni dacă face zgomote ciudate. Fiecare încercare poate reduce șansele de recuperare.'],
            ['q' => 'Se pot recupera datele de pe un SSD?', 'a' => 'Uneori da, dar e mai dificil decât la HDD, din cauza funcției TRIM care șterge definitiv blocurile eliberate. Cu cât ne contactezi mai repede, cu atât șansele sunt mai mari.'],
            ['q' => 'Cât durează recuperarea?', 'a' => 'Evaluarea durează de obicei 1–2 zile lucrătoare. Recuperarea propriu-zisă poate dura de la câteva ore la câteva zile, în funcție de capacitate și de gradul de deteriorare.'],
            ['q' => 'Recuperați și date după un atac ransomware?', 'a' => 'În unele cazuri, da – din copii de umbră, backup-uri sau versiuni anterioare. Prevenția este însă mult mai sigură: backup-ul imutabil este singura garanție reală.'],
        ],
        'body' => <<<'HTML'
<h2>Datele pierdute nu sunt întotdeauna pierdute definitiv</h2>
<p>Un fișier șters din greșeală, un stick formatat, un hard disk care nu mai este recunoscut, un NAS cu RAID degradat – în multe dintre aceste situații <strong>datele pot fi recuperate</strong>, dacă se acționează corect și rapid.</p>

<div class="callout"><strong>Important:</strong> oprește imediat folosirea dispozitivului. Nu mai copia nimic pe el, nu rula programe de „reparare” și nu îl mai porni dacă scoate zgomote (țăcănit, bâzâit). Fiecare încercare poate transforma o recuperare simplă într-una imposibilă.</div>

<h2>Ce tipuri de situații tratăm</h2>
<ul>
<li><strong>Ștergeri accidentale</strong> – fișiere șterse, coș golit, foldere suprascrise.</li>
<li><strong>Formatări și partiții pierdute</strong> – disc formatat din greșeală, partiție dispărută, „discul trebuie formatat”.</li>
<li><strong>Sisteme de fișiere corupte</strong> – după căderi de curent, scoatere bruscă a stick-ului, erori de sistem.</li>
<li><strong>NAS și RAID</strong> – volume degradate, discuri căzute, controlere defecte.</li>
<li><strong>Carduri de memorie și stick-uri</strong> – poze și filmări de pe camere foto, drone, telefoane.</li>
</ul>

<h2>Cum lucrăm</h2>
<ol>
<li><strong>Evaluare gratuită</strong>: analizăm dispozitivul și îți spunem ce se poate recupera și cât costă.</li>
<li><strong>Clonare</strong>: lucrăm pe o copie a discului, nu pe original, ca să nu riscăm deteriorarea suplimentară.</li>
<li><strong>Recuperare și verificare</strong>: extragem datele și verificăm, împreună cu tine, că fișierele importante sunt întregi.</li>
<li><strong>Predare</strong>: pe un suport nou, cu recomandări ca să nu se repete.</li>
</ol>
<p>Pentru defectele mecanice grave (capete de citire, motor), care necesită cameră curată, colaborăm cu laboratoare specializate și îți spunem transparent costul înainte.</p>

<h2>Mai bine să nu ajungi aici</h2>
<p>Cea mai ieftină recuperare de date este un <strong>backup care funcționează</strong>. După recuperare, îți putem configura un sistem de backup automat, verificat, ca să nu mai treci niciodată prin asta.</p>
HTML,
    ],

    // =====================================================================
    // MARKETING, SEO & WEB
    // =====================================================================
    [
        'slug' => 'seo',
        'category' => 'marketing',
        'title' => 'SEO avansat',
        'h1' => 'SEO avansat – clienți din Google, fără să plătești pe fiecare click',
        'tagline' => 'Tehnic, conținut, local, AI search',
        'icon' => 'search',
        'onsite' => 0,
        'featured' => 1,
        'excerpt' => 'Optimizare SEO tehnică, conținut care răspunde la ce caută clienții, SEO local pentru Google Maps și vizibilitate în motoarele AI (ChatGPT, Gemini, Perplexity). Rapoarte clare lunare.',
        'meta_title' => 'Servicii SEO avansat – optimizare Google și AI search | VITIM',
        'meta_description' => 'SEO avansat pentru firme: audit tehnic, Core Web Vitals, date structurate, conținut, SEO local în Google Maps și optimizare pentru ChatGPT, Gemini și Perplexity. Rapoarte lunare.',
        'keywords' => 'seo, optimizare seo, servicii seo, seo targu mures, seo local, agentie seo, optimizare google, seo ai',
        'features' => [
            ['icon' => 'code', 'title' => 'SEO tehnic', 'text' => 'Viteză, Core Web Vitals, indexare, structură URL, date structurate schema.org, sitemap-uri.'],
            ['icon' => 'file', 'title' => 'Conținut strategic', 'text' => 'Pagini și articole construite pe intenția reală de căutare a clienților tăi.'],
            ['icon' => 'map', 'title' => 'SEO local', 'text' => 'Google Business Profile, citări locale, recenzii și pagini pentru fiecare oraș deservit.'],
            ['icon' => 'sparkles', 'title' => 'Vizibilitate în AI', 'text' => 'Optimizare pentru AI Overviews, ChatGPT, Gemini și Perplexity (GEO / AEO).'],
            ['icon' => 'link', 'title' => 'Autoritate', 'text' => 'Link-uri relevante din presă locală, parteneri și directoare de calitate – nu ferme de link-uri.'],
            ['icon' => 'chart', 'title' => 'Raportare clară', 'text' => 'Poziții, trafic, apeluri și cereri de ofertă – nu doar grafice frumoase.'],
        ],
        'faq' => [
            ['q' => 'În cât timp văd rezultate din SEO?', 'a' => 'Primele îmbunătățiri apar de obicei în 2–3 luni, iar rezultatele solide în 6–12 luni, în funcție de concurență și de starea inițială a site-ului. SEO este o investiție pe termen lung, cu cel mai bun randament în timp.'],
            ['q' => 'Garantați locul 1 în Google?', 'a' => 'Nu, și ar trebui să fii precaut cu oricine garantează asta. Nimeni nu controlează algoritmul Google. Garantăm în schimb o muncă transparentă, bune practici și rapoarte cu progresul real.'],
            ['q' => 'Ce este optimizarea pentru căutarea AI?', 'a' => 'Tot mai mulți oameni cer recomandări de la ChatGPT, Gemini sau Perplexity, iar Google afișează răspunsuri generate (AI Overviews). Structurăm conținutul, datele despre firmă și reputația online ca să fii citat și recomandat și acolo.'],
            ['q' => 'Lucrați și pe site-uri făcute de alții?', 'a' => 'Da. Lucrăm pe WordPress, WooCommerce, Shopify și site-uri custom. Dacă platforma limitează serios SEO-ul, îți spunem sincer și îți propunem soluții.'],
        ],
        'body' => <<<'HTML'
<h2>SEO care aduce clienți, nu doar trafic</h2>
<p>Scopul SEO nu e să „fii pe prima pagină” la un cuvânt ales la întâmplare. Scopul e ca <strong>oamenii care au nevoie exact de ce vinzi tu</strong> să te găsească în Google – și acum și în asistenții AI – și să te contacteze.</p>

<h2>Ce include SEO avansat</h2>
<h3>SEO tehnic</h3>
<ul>
<li>Audit complet: indexare, erori, pagini duplicate, redirecționări, canonicalizare.</li>
<li><strong>Viteză și Core Web Vitals</strong> (LCP, INP, CLS) – optimizare reală, nu doar pentru scor.</li>
<li><strong>Date structurate schema.org</strong>: LocalBusiness, Service, FAQ, Article, Breadcrumb, Product.</li>
<li>Sitemap-uri XML, robots.txt, hreflang, arhitectură internă de linkuri.</li>
</ul>
<h3>Conținut</h3>
<ul>
<li>Cercetare de cuvinte cheie pe <strong>intenția de căutare</strong> (informare, comparare, cumpărare).</li>
<li>Pagini de servicii și pagini locale care răspund complet la întrebările clienților.</li>
<li>Articole de blog care atrag, educă și aduc linkuri naturale.</li>
</ul>
<h3>SEO local</h3>
<ul>
<li>Optimizarea completă a <strong>Google Business Profile</strong> și strategie de recenzii.</li>
<li>Consistența datelor firmei (NAP) în directoare și hărți.</li>
<li>Pagini pentru fiecare oraș și județ deservit, fără conținut duplicat.</li>
</ul>
<h3>Optimizare pentru motoarele AI (GEO)</h3>
<p>În 2026, o parte tot mai mare din căutări se termină într-un răspuns generat de AI. Optimizăm entitatea firmei tale, conținutul și semnalele de încredere ca să fii <strong>citat în AI Overviews, ChatGPT, Gemini și Perplexity</strong>, inclusiv prin fișiere dedicate precum <code>llms.txt</code>.</p>

<h2>Cum măsurăm succesul</h2>
<p>Configurăm Google Search Console, Analytics 4 și urmărirea conversiilor (formulare, apeluri, WhatsApp). În raportul lunar vezi <strong>câte cereri de ofertă și apeluri</strong> au venit din căutare organică, nu doar poziții și grafice.</p>
HTML,
    ],
    [
        'slug' => 'marketing-tehnic',
        'category' => 'marketing',
        'title' => 'Marketing tehnic & tracking',
        'h1' => 'Marketing tehnic: tracking corect, date curate, decizii bune',
        'tagline' => 'GA4, GTM, server-side, CRO, automatizări',
        'icon' => 'chart',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Configurăm Google Analytics 4, Tag Manager, tracking server-side, Consent Mode v2, Meta Conversions API și dashboard-uri, ca să știi exact ce campanie îți aduce clienți.',
        'meta_title' => 'Marketing tehnic: GA4, Tag Manager, server-side tracking, CAPI',
        'meta_description' => 'Tracking corect pentru campanii: Google Analytics 4, Google Tag Manager, server-side tagging, Consent Mode v2, Meta Conversions API, dashboard-uri Looker Studio și optimizarea conversiilor.',
        'keywords' => 'marketing tehnic, google analytics 4, google tag manager, server side tracking, consent mode v2, meta conversions api, looker studio',
        'features' => [
            ['icon' => 'chart', 'title' => 'GA4 configurat corect', 'text' => 'Evenimente, conversii, audiențe și filtre – nu doar codul pus pe site.'],
            ['icon' => 'code', 'title' => 'Google Tag Manager', 'text' => 'Toate etichetele într-un singur loc, ușor de controlat și de auditat.'],
            ['icon' => 'server', 'title' => 'Tracking server-side', 'text' => 'Date mai complete, site mai rapid, mai puțin impact de la blocante și restricții de browser.'],
            ['icon' => 'shield', 'title' => 'Consent Mode v2 & GDPR', 'text' => 'Banner de cookies conform, cu măsurare modelată când utilizatorul refuză.'],
            ['icon' => 'target', 'title' => 'Meta CAPI & Enhanced Conversions', 'text' => 'Conversii trimise direct din server către Meta și Google Ads.'],
            ['icon' => 'dashboard', 'title' => 'Dashboard-uri', 'text' => 'Looker Studio cu costuri, lead-uri și vânzări pe canal, actualizate automat.'],
        ],
        'faq' => [
            ['q' => 'De ce diferă cifrele din Google Ads, Meta și Analytics?', 'a' => 'Fiecare platformă atribuie conversiile diferit, iar blocantele de reclame și refuzul cookies-urilor pierd date. Configurăm tracking-ul astfel încât să ai o sursă de adevăr coerentă și explicăm clar diferențele.'],
            ['q' => 'Ce este Consent Mode v2 și e obligatoriu?', 'a' => 'Este mecanismul Google prin care etichetele respectă alegerea utilizatorului privind cookies. Pentru a folosi funcțiile de remarketing și măsurare în Google Ads pentru utilizatorii din UE, implementarea lui este practic necesară.'],
            ['q' => 'Merită tracking server-side pentru o firmă mică?', 'a' => 'Dacă investești lunar sume serioase în reclame, da – datele mai complete îmbunătățesc optimizarea campaniilor. Pentru bugete mici, o configurare client-side corectă e suficientă la început.'],
        ],
        'body' => <<<'HTML'
<h2>Fără date corecte, marketingul e ghicit</h2>
<p>Cele mai multe conturi de Google Ads și Meta Ads pe care le auditam au aceeași problemă: <strong>conversiile nu sunt măsurate corect</strong>. Se numără vizite pe pagina de mulțumire de două ori, apelurile telefonice nu sunt urmărite deloc, iar algoritmii de licitare optimizează pe date greșite.</p>

<h2>Ce implementăm</h2>
<ul>
<li><strong>Google Analytics 4</strong>: evenimente cheie, conversii, audiențe, excluderea traficului intern, legături cu Ads și Search Console.</li>
<li><strong>Google Tag Manager</strong>: structură curată, denumiri clare, versiuni documentate.</li>
<li><strong>Tracking de conversii complet</strong>: formulare, apeluri din site, click pe WhatsApp, email, rezervări, achiziții.</li>
<li><strong>Consent Mode v2</strong> și banner de cookies pentru gestionarea consimțământului (GDPR).</li>
<li><strong>Server-side tagging</strong> și <strong>Meta Conversions API</strong> pentru date mai robuste.</li>
<li><strong>Enhanced Conversions</strong> și importul conversiilor offline din CRM (când un lead devine client).</li>
</ul>

<h2>Optimizarea conversiilor (CRO)</h2>
<p>Trafic ai. Întrebarea e câți vizitatori devin clienți. Analizăm hărți de click, înregistrări de sesiuni și pâlnia de conversie, apoi testăm îmbunătățiri concrete: titluri, formulare, dovezi sociale, viteză.</p>

<h2>Legătura cu CRM-ul</h2>
<p>Fiecare lead are o sursă (Google Ads, Meta, organic, recomandare). Când lead-ul devine client, trimitem informația înapoi în platformele de reclame – astfel algoritmii învață să aducă <strong>clienți</strong>, nu doar formulare completate.</p>
HTML,
    ],
    [
        'slug' => 'google-ads',
        'category' => 'marketing',
        'title' => 'Campanii Google Ads',
        'h1' => 'Campanii Google Ads care aduc clienți, nu doar click-uri',
        'tagline' => 'Search, Performance Max, YouTube, remarketing',
        'icon' => 'target',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Strategie, configurare și optimizare de campanii Google Ads: Search, Performance Max, YouTube, Display și remarketing, cu tracking corect al conversiilor și raportare pe costul per client.',
        'meta_title' => 'Administrare campanii Google Ads – Search, PMax, YouTube',
        'meta_description' => 'Campanii Google Ads administrate profesionist: cercetare cuvinte cheie, Search, Performance Max, YouTube, remarketing, tracking conversii și optimizare continuă pe cost per client.',
        'keywords' => 'google ads, campanii google ads, administrare google ads, reclame google, ppc, performance max, agentie google ads',
        'features' => [
            ['icon' => 'search', 'title' => 'Campanii Search', 'text' => 'Apari exact când cineva caută serviciul tău, cu anunțuri relevante și extensii complete.'],
            ['icon' => 'rocket', 'title' => 'Performance Max', 'text' => 'Acoperire pe toate rețelele Google, cu semnale de audiență și excluderi corecte.'],
            ['icon' => 'youtube', 'title' => 'YouTube & Demand Gen', 'text' => 'Notorietate și remarketing video pentru produse și servicii cu decizie mai lungă.'],
            ['icon' => 'target', 'title' => 'Tracking conversii', 'text' => 'Formulare, apeluri, WhatsApp și conversii offline din CRM.'],
            ['icon' => 'trending', 'title' => 'Optimizare continuă', 'text' => 'Cuvinte negative, teste de anunțuri, ajustări de buget și licitare săptămânal.'],
            ['icon' => 'chart', 'title' => 'Raport pe bani', 'text' => 'Cost per lead, cost per client și rentabilitate – nu doar afișări și click-uri.'],
        ],
        'faq' => [
            ['q' => 'Ce buget minim recomandați pentru Google Ads?', 'a' => 'Depinde de nișă și de costul pe click din domeniul tău. Pentru servicii locale, recomandăm de obicei un buget de pornire care să permită minimum 100–150 de click-uri pe lună, ca algoritmii să aibă date. Îți facem o estimare înainte de a porni.'],
            ['q' => 'Cât timp durează până văd rezultate?', 'a' => 'Campaniile de Search pot aduce lead-uri din prima săptămână. Optimizarea reală se vede după 4–8 săptămâni, când avem suficiente date de conversie.'],
            ['q' => 'Contul de Google Ads rămâne al meu?', 'a' => 'Da, întotdeauna. Contul, datele și istoricul îți aparțin; noi lucrăm cu acces de administrator oferit de tine.'],
            ['q' => 'Faceți și pagini de destinație?', 'a' => 'Da. O pagină rapidă, relevantă pentru anunț și cu un formular simplu poate reduce la jumătate costul pe lead.'],
        ],
        'body' => <<<'HTML'
<h2>Google Ads: vizibil exact în momentul în care clientul caută</h2>
<p>Spre deosebire de alte forme de publicitate, <strong>Google Ads</strong> te arată oamenilor care caută activ ce oferi tu: „reparații laptop Târgu Mureș”, „firmă IT Alba Iulia”, „recuperare date hard disk”. Asta înseamnă intenție mare de cumpărare și rezultate rapide – dacă e configurat corect.</p>

<h2>Cum construim o campanie profitabilă</h2>
<ol>
<li><strong>Cercetare</strong>: cuvinte cheie cu intenție comercială, concurență, costuri estimate.</li>
<li><strong>Structură</strong>: campanii și grupuri de anunțuri separate pe servicii și zone.</li>
<li><strong>Anunțuri</strong>: texte relevante, extensii (apel, locație, linkuri, fragmente), recenzii.</li>
<li><strong>Tracking</strong>: conversii măsurate corect înainte de a cheltui primul leu.</li>
<li><strong>Pagini de destinație</strong>: rapide, specifice, cu un pas clar de urmat.</li>
<li><strong>Optimizare</strong>: săptămânal – cuvinte negative, licitări, teste A/B, bugete.</li>
</ol>

<h2>Tipuri de campanii</h2>
<ul>
<li><strong>Search</strong> – cea mai directă sursă de lead-uri pentru servicii.</li>
<li><strong>Performance Max</strong> – pentru magazine online și pentru acoperire extinsă.</li>
<li><strong>YouTube și Demand Gen</strong> – notorietate și remarketing vizual.</li>
<li><strong>Remarketing</strong> – readucem vizitatorii care nu au cerut încă ofertă.</li>
<li><strong>Campanii locale</strong> – apeluri și vizite, cu extensii de locație din Google Business Profile.</li>
</ul>

<h2>Transparență totală</h2>
<p>Contul rămâne al tău. Primești raport lunar cu <strong>cost per lead și cost per client</strong>, plus recomandări concrete. Fără contracte pe termen lung obligatorii și fără comisioane ascunse din buget.</p>
HTML,
    ],
    [
        'slug' => 'meta-ads',
        'category' => 'marketing',
        'title' => 'Campanii Meta Ads (Facebook & Instagram)',
        'h1' => 'Campanii Meta Ads pe Facebook și Instagram',
        'tagline' => 'Lead-uri, vânzări și notorietate locală',
        'icon' => 'megaphone',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Campanii Facebook și Instagram pentru lead-uri, vânzări și notorietate locală: strategie, creații, audiențe, Pixel + Conversions API și optimizare pe costul per client.',
        'meta_title' => 'Campanii Facebook & Instagram Ads – administrare Meta Ads',
        'meta_description' => 'Administrare campanii Meta Ads (Facebook, Instagram): strategie, creații video și grafice, formulare de lead, Pixel și Conversions API, remarketing și raportare pe cost per client.',
        'keywords' => 'meta ads, facebook ads, reclame facebook, instagram ads, campanii facebook, administrare reclame facebook, lead ads',
        'features' => [
            ['icon' => 'target', 'title' => 'Strategie pe obiectiv', 'text' => 'Lead-uri, mesaje, vânzări sau notorietate – structura campaniei urmează obiectivul de business.'],
            ['icon' => 'image', 'title' => 'Creații care opresc scroll-ul', 'text' => 'Concepte video scurte, carusele și grafice adaptate pentru Reels și Stories.'],
            ['icon' => 'users', 'title' => 'Audiențe inteligente', 'text' => 'Audiențe similare, remarketing, clienți existenți din CRM, targetare locală.'],
            ['icon' => 'inbox', 'title' => 'Lead Ads + CRM', 'text' => 'Formularele din Facebook ajung automat în CRM, cu notificare instant.'],
            ['icon' => 'code', 'title' => 'Pixel + Conversions API', 'text' => 'Măsurare robustă, chiar și cu restricțiile iOS și ale browserelor.'],
            ['icon' => 'chart', 'title' => 'Raportare clară', 'text' => 'Cost per lead, calitatea lead-urilor și rezultate reale în vânzări.'],
        ],
        'faq' => [
            ['q' => 'Facebook Ads sau Google Ads?', 'a' => 'Google Ads captează cererea existentă (oameni care caută deja). Meta Ads creează cerere și e excelent pentru oferte vizuale, evenimente, afaceri locale și remarketing. De multe ori combinația dă cele mai bune rezultate.'],
            ['q' => 'Faceți și creațiile (video, grafică)?', 'a' => 'Da, realizăm concepte și creații adaptate fiecărui format, sau lucrăm cu materialele tale și le optimizăm pentru performanță.'],
            ['q' => 'Lead-urile din Facebook sunt de calitate slabă. Se poate îmbunătăți?', 'a' => 'Da: formulare cu întrebări de calificare, optimizare pe lead-uri calificate prin Conversions API și excluderea audiențelor nepotrivite. Calitatea crește vizibil.'],
        ],
        'body' => <<<'HTML'
<h2>Reclame pe Facebook și Instagram care se transformă în clienți</h2>
<p>Pe <strong>Facebook și Instagram</strong> clienții tăi petrec zilnic zeci de minute. Cu o strategie potrivită, Meta Ads aduce lead-uri, mesaje și vânzări la costuri bune – mai ales pentru afacerile locale și ofertele vizuale.</p>

<h2>Ce facem concret</h2>
<ul>
<li><strong>Strategie</strong>: obiective, oferte, pâlnie de conversie (rece → cald → client).</li>
<li><strong>Creații</strong>: video scurte pentru Reels, carusele, grafice, texte care vând.</li>
<li><strong>Audiențe</strong>: locale, de interes, similare cu clienții existenți, remarketing.</li>
<li><strong>Lead Ads</strong> integrate cu CRM-ul și notificări instant pentru echipa de vânzări.</li>
<li><strong>Pixel Meta + Conversions API</strong> pentru măsurare corectă și optimizare.</li>
<li><strong>Optimizare săptămânală</strong> și teste A/B pe creații și audiențe.</li>
</ul>

<h2>Pentru afacerile locale din Mureș, Bistrița-Năsăud și Alba</h2>
<p>Targetarea pe rază geografică permite campanii eficiente chiar și cu bugete mici: clinici, service-uri, restaurante, pensiuni, magazine, firme de construcții. Combinăm reclamele cu <strong>WhatsApp și Messenger</strong>, ca oamenii să te poată contacta dintr-un singur click.</p>
HTML,
    ],
    [
        'slug' => 'site-uri-web',
        'category' => 'marketing',
        'title' => 'Creare site-uri web',
        'h1' => 'Creare site-uri web în WordPress și pe cod propriu',
        'tagline' => 'WordPress sau cod propriu, cu SEO din start',
        'icon' => 'globe',
        'onsite' => 0,
        'featured' => 1,
        'excerpt' => 'Construim site-uri de prezentare, magazine online și platforme web, în WordPress sau pe cod propriu. Rapide, gândite pentru Google și pentru asistenții AI, cu formularele legate de CRM și cu mentenanță după lansare. Din Târgu Mureș, pentru firme din toată țara.',
        'meta_title' => 'Creare site web Târgu Mureș | WordPress și cod propriu | VITIM',
        'meta_description' => 'Creare site-uri web în WordPress și pe cod propriu: site de prezentare, magazin online, platformă cu CRM. SEO tehnic din start, viteză, mentenanță. Târgu Mureș și toată țara.',
        'keywords' => 'creare site, creare site web, creare site targu mures, web design targu mures, creare site wordpress, site custom, magazin online, firma creare site-uri',
        'features' => [
            ['icon' => 'globe', 'title' => 'WordPress', 'text' => 'Pentru site-uri de prezentare și magazine pe care vrei să le editezi singur, cu o temă construită curat, fără zeci de module.'],
            ['icon' => 'code', 'title' => 'Cod propriu', 'text' => 'Pentru site-uri și platforme cu reguli proprii: programări, configuratoare, abonamente, portal B2B, CRM legat de site.'],
            ['icon' => 'shopping', 'title' => 'Magazine online', 'text' => 'WooCommerce sau magazin pe platformă proprie, cu plată online, curier, facturare și reguli de preț.'],
            ['icon' => 'search', 'title' => 'SEO și GEO din start', 'text' => 'Structură, date structurate, sitemap, redirecționări și rezumat pentru asistenții AI, gândite înainte de design.'],
            ['icon' => 'zap', 'title' => 'Viteză pe telefon', 'text' => 'Imagini optimizate, cod puțin și curat, pagini care se încarcă repede și pe o conexiune slabă.'],
            ['icon' => 'shield', 'title' => 'Mentenanță după lansare', 'text' => 'Actualizări, backup verificat, monitorizare și modificări. Site-ul nu rămâne al nimănui după ce îl predăm.'],
        ],
        'process' => [
            ['title' => 'Analizăm', 'text' => 'Ce vinzi, cui, ce caută oamenii în Google și ce face deja concurența. Stabilim paginile și ce trebuie să facă fiecare.'],
            ['title' => 'Alegem tehnologia', 'text' => 'WordPress sau cod propriu, după ce are nevoie firma, nu după ce e mai comod pentru noi. Îți explicăm de ce.'],
            ['title' => 'Construim', 'text' => 'Design, texte, programare și testare pe telefon. Vezi site-ul pe o adresă de test înainte de lansare.'],
            ['title' => 'Lansăm fără pierderi', 'text' => 'Redirecționări pentru adresele vechi, verificarea indexării, măsurarea cererilor și instruire pentru echipa ta.'],
            ['title' => 'Administrăm', 'text' => 'Actualizări, backup, monitorizare și îmbunătățiri, în abonament sau la cerere.'],
        ],
        'faq' => [
            ['q' => 'Cât costă crearea unui site?', 'a' => 'Depinde de numărul de pagini, de funcții și de cine pregătește textele și fotografiile. După o discuție scurtă primești o ofertă fixă, în scris, cu tot ce include și ce nu include. Nu lucrăm cu prețuri „de la” care se dublează pe parcurs.'],
            ['q' => 'WordPress sau site pe cod propriu?', 'a' => 'WordPress se potrivește când ai nevoie de un site de prezentare sau de un magazin obișnuit, pe care vrei să-l editezi singur. Codul propriu se potrivește când site-ul trebuie să facă ceva specific firmei tale: programări cu reguli, configurator de produs, abonamente, portal pentru clienți, CRM legat de site. Le facem pe amândouă și îți spunem sincer care ți se potrivește.'],
            ['q' => 'Cât durează realizarea unui site?', 'a' => 'Un site de prezentare durează de obicei 2–5 săptămâni, iar un magazin online 4–10 săptămâni, în funcție de complexitate și de cât de repede avem conținutul. Platformele pe cod propriu se stabilesc pe etape, cu livrări intermediare.'],
            ['q' => 'Lucrați doar cu firme din Târgu Mureș?', 'a' => 'Nu. Sediul este în Târgu Mureș, dar lucrăm cu firme din toată țara. Tot procesul se poate face online: discuții video, adresă de test pentru site și instruire la distanță. În județul Mureș ne putem vedea și față în față.'],
            ['q' => 'Voi putea modifica singur site-ul?', 'a' => 'Da. Primești un panou de administrare și o instruire scurtă. Textele, fotografiile, produsele și articolele le poți schimba fără programator.'],
            ['q' => 'Mutați site-ul existent fără să pierd pozițiile din Google?', 'a' => 'Da. Facem inventarul adreselor vechi, redirecționări 301 pentru fiecare, păstrăm conținutul valoros și urmărim indexarea după lansare. Pozițiile nu pot fi garantate de nimeni, dar o migrare făcută corect evită pierderile care apar de obicei la schimbarea site-ului.'],
            ['q' => 'Site-ul va apărea în Google și în răspunsurile asistenților AI?', 'a' => 'Îl construim ca să poată fi găsit și înțeles: structură clară, date structurate, pagini de întrebări frecvente și un rezumat al firmei pentru asistenții AI. Poziția în Google și recomandarea de către un asistent AI nu se pot garanta; se pot însă pregăti corect și urmări în timp.'],
            ['q' => 'Ce se întâmplă cu site-ul după lansare?', 'a' => 'Îl putem administra noi: actualizări, backup verificat, monitorizare și modificări. Dacă preferi să-l administrezi singur, primești toate accesele și documentația.'],
            ['q' => 'Al cui este site-ul?', 'a' => 'Al tău. Domeniul, găzduirea și conținutul sunt pe numele firmei tale, iar la final primești toate accesele.'],
        ],
        'body' => <<<'HTML'
<h2>Un site care aduce cereri, nu doar arată bine</h2>
<p>Un site bun răspunde în câteva secunde la întrebarea vizitatorului, „mă poate ajuta firma asta?”, și îi face ușor pasul următor: un apel, un mesaj, o cerere de ofertă, o programare sau o comandă. Pentru asta trebuie să fie <strong>rapid, clar, credibil și ușor de găsit</strong>.</p>
<p>VITIM construiește site-uri din Târgu Mureș pentru firme din toată țara. Lucrăm atât în <a href="/servicii/creare-site-wordpress">WordPress</a>, cât și pe <a href="/servicii/site-uri-custom-cod-propriu">cod propriu</a>, și alegem împreună cu tine varianta potrivită.</p>

<h2>Ce construim</h2>
<ul>
<li><strong>Site-uri de prezentare</strong> pentru firme de servicii, clinici, producători și restaurante.</li>
<li><strong><a href="/servicii/creare-magazin-online">Magazine online</a></strong>, pe WooCommerce sau pe platformă proprie, cu plată online, curier și facturare.</li>
<li><strong>Platforme pe cod propriu</strong>: programări, abonamente, configuratoare, portaluri pentru clienți, CRM legat de site.</li>
<li><strong>Pagini de destinație</strong> pentru campanii Google Ads și Meta Ads.</li>
<li><strong>Refacerea unui site existent</strong>, cu păstrarea adreselor și a pozițiilor câștigate.</li>
</ul>

<h2>WordPress sau cod propriu: cum alegem</h2>
<table>
<thead><tr><th></th><th>WordPress</th><th>Cod propriu</th></tr></thead>
<tbody>
<tr><td><strong>Se potrivește pentru</strong></td><td>Site de prezentare, blog, magazin obișnuit</td><td>Site sau platformă cu reguli proprii firmei</td></tr>
<tr><td><strong>Editare de către tine</strong></td><td>Da, din panoul WordPress</td><td>Da, dintr-un panou făcut pe fluxul tău</td></tr>
<tr><td><strong>Funcții speciale</strong></td><td>Prin module, cât timp există unul potrivit</td><td>Construite exact cum lucrează firma</td></tr>
<tr><td><strong>Întreținere</strong></td><td>Actualizări dese de module și temă</td><td>Actualizări ale platformei, livrate de noi</td></tr>
<tr><td><strong>Durată</strong></td><td>Mai scurtă</td><td>Mai lungă, pe etape</td></tr>
</tbody>
</table>
<p>Regula noastră: dacă un site WordPress curat rezolvă problema, îl recomandăm pe acela. Trecem pe cod propriu când modulele încep să se bată cap în cap sau când firma are un mod de lucru pe care niciun modul nu îl acoperă.</p>

<h2>Standardul VITIM pentru fiecare site</h2>
<ul>
<li>Design făcut întâi pentru telefon.</li>
<li>Viteză: imagini optimizate, cod curat, fără module inutile.</li>
<li>SEO tehnic: titluri și descrieri, date structurate, sitemap, adrese curate, redirecționări.</li>
<li>Pregătit pentru asistenții AI: pagini de întrebări frecvente, date structurate complete și rezumatul firmei (llms.txt).</li>
<li>Formulare legate de CRM, cu notificare imediată.</li>
<li>Banner de cookie-uri cu acord înregistrat, pagini legale, HTTPS și backup.</li>
<li>Măsurarea cererilor, ca să știi de unde vin clienții.</li>
</ul>

<h2>Site-uri construite de VITIM</h2>
<p>Câteva exemple, fiecare cu studiul lui de caz:</p>
<ul>
<li><a href="/proiecte/hikevet-platforma-abonamente-clinica-veterinara">HiKeVet</a>: platformă proprie pentru o clinică veterinară, cu abonamente, contracte semnate digital și cont de client.</li>
<li><a href="/proiecte/dental-arena-site-si-crm">Dental Arena</a>: site nou și CRM pentru două clinici stomatologice, cu programare online.</li>
<li><a href="/proiecte/optoplus-magazin-cu-configurator-de-ochelari">Optoplus</a>: magazin online pe platformă proprie, cu configurator de ochelari.</li>
<li><a href="/proiecte/pet-market-magazin-online-pe-platforma-proprie">Pet Market</a>: magazin mutat de pe WooCommerce pe platformă proprie, cu aceleași adrese de pagini.</li>
<li><a href="/proiecte/sc-profil-woocommerce-harta-distribuitori">SCProfil.ro</a>: magazin WooCommerce cu hartă de distribuitori.</li>
</ul>
<p><a href="/proiecte">Vezi toate proiectele</a>.</p>

<h2>Creare site web în Târgu Mureș</h2>
<p>Sediul VITIM este în Târgu Mureș. Pentru firmele din oraș și din județul Mureș ne putem întâlni la sediul tău, vedem cum lucrați și construim site-ul pe fluxul real al firmei. Pe lângă site, aceeași echipă se poate ocupa de <a href="/servicii/seo">SEO</a>, de <a href="/servicii/google-ads">reclame</a> și de <a href="/servicii/mentenanta-it">mentenanța IT</a>, deci nu coordonezi mai mulți furnizori.</p>

<h2>Creare site web pe orașe</h2>
<p><a href="/creare-site-web/targu-mures">Târgu Mureș</a> · <a href="/creare-site-web/reghin">Reghin</a> · <a href="/creare-site-web/sighisoara">Sighișoara</a> · <a href="/creare-site-web/bistrita">Bistrița</a> · <a href="/creare-site-web/alba-iulia">Alba Iulia</a> · <a href="/creare-site-web/cluj-napoca">Cluj-Napoca</a> · <a href="/creare-site-web/brasov">Brașov</a> · <a href="/creare-site-web/sibiu">Sibiu</a> · <a href="/creare-site-web/bucuresti">București</a> · <a href="/creare-site-web/timisoara">Timișoara</a></p>
HTML,
    ],

    [
        'slug' => 'creare-site-wordpress',
        'category' => 'marketing',
        'title' => 'Creare site WordPress',
        'h1' => 'Creare site WordPress, construit curat și ușor de administrat',
        'tagline' => 'Temă proprie, puține module, viteză bună',
        'icon' => 'pen',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Site-uri de prezentare și magazine în WordPress și WooCommerce, cu temă construită pentru firma ta, puține module, viteză bună și SEO tehnic din start. Le poți edita singur, iar noi le ținem actualizate.',
        'meta_title' => 'Creare site WordPress și WooCommerce | Târgu Mureș și toată țara',
        'meta_description' => 'Creare site WordPress: temă proprie, puține module, viteză, SEO tehnic, WooCommerce, mentenanță și actualizări. Firmă din Târgu Mureș, pentru clienți din toată țara.',
        'keywords' => 'creare site wordpress, site wordpress, firma wordpress, woocommerce, mentenanta wordpress, creare site wordpress targu mures',
        'features' => [
            ['icon' => 'pen', 'title' => 'Temă făcută pentru tine', 'text' => 'Nu o temă cumpărată, încărcată cu funcții pe care nu le folosești. Doar ce are nevoie site-ul tău.'],
            ['icon' => 'plug', 'title' => 'Puține module', 'text' => 'Fiecare modul în plus încetinește site-ul și trebuie actualizat. Folosim strictul necesar.'],
            ['icon' => 'edit', 'title' => 'Editezi singur', 'text' => 'Texte, fotografii, pagini și articole, din panoul WordPress, după o instruire scurtă.'],
            ['icon' => 'shopping', 'title' => 'WooCommerce', 'text' => 'Magazin cu plată online, curier, facturare și module scrise de noi unde cele existente nu ajung.'],
            ['icon' => 'search', 'title' => 'SEO tehnic', 'text' => 'Titluri, descrieri, date structurate, sitemap și redirecționări, verificate la lansare și după.'],
            ['icon' => 'refresh', 'title' => 'Actualizări și backup', 'text' => 'Module, temă și WordPress ținute la zi, cu backup înainte și verificare după fiecare actualizare.'],
        ],
        'process' => [],
        'faq' => [
            ['q' => 'De ce WordPress?', 'a' => 'Pentru că este cunoscut, îl poți edita singur și are soluții gata făcute pentru aproape orice nevoie obișnuită. Pentru un site de prezentare sau un magazin fără reguli speciale este, de cele mai multe ori, alegerea rezonabilă.'],
            ['q' => 'Site-urile WordPress sunt lente și nesigure?', 'a' => 'Devin lente și vulnerabile când sunt făcute cu o temă grea și zeci de module neactualizate. Un WordPress cu temă curată, puține module, actualizări la zi și backup este rapid și se poate ține în siguranță.'],
            ['q' => 'Faceți și module WordPress la comandă?', 'a' => 'Da. Când niciun modul existent nu face ce trebuie, îl scriem noi: formulare de ofertă, hărți de distribuitori, legături cu programe de facturare sau cu CRM-ul.'],
            ['q' => 'Am deja un site WordPress. Îl puteți prelua?', 'a' => 'Da. Începem cu o verificare: viteză, securitate, module, SEO. Îți spunem ce merită păstrat, ce trebuie reparat și dacă e cazul să fie refăcut.'],
            ['q' => 'Când nu recomandați WordPress?', 'a' => 'Când site-ul trebuie să facă lucruri specifice firmei, pentru care ar fi nevoie de multe module legate între ele: programări cu reguli, abonamente, configuratoare, portal pentru clienți. Acolo un site pe cod propriu este mai sigur și mai ușor de întreținut.'],
        ],
        'body' => <<<'HTML'
<h2>WordPress făcut cum trebuie</h2>
<p>WordPress este o alegere bună pentru multe firme, cu o condiție: să fie construit curat. Cele mai multe probleme pe care le vedem la site-urile preluate vin din același loc: o temă cumpărată, grea, peste care s-au adăugat în timp zeci de module. Site-ul merge încet, se strică la actualizări și nimeni nu mai știe ce face fiecare modul.</p>
<p>Noi pornim invers: o temă construită pentru site-ul tău și doar modulele de care chiar este nevoie.</p>

<h2>Ce primești</h2>
<ul>
<li>Design făcut pentru firma ta și pentru telefon.</li>
<li>Pagini pe care le editezi singur, fără să strici aspectul.</li>
<li>Formulare care trimit cererile în CRM și pe email.</li>
<li>SEO tehnic complet și măsurarea cererilor.</li>
<li>Banner de cookie-uri cu acord înregistrat și pagini legale.</li>
<li>Instruire pentru echipa ta și documentație scurtă.</li>
</ul>

<h2>Magazine WooCommerce</h2>
<p>Pentru magazine construim pe WooCommerce: catalog, variante, plată online, curier, facturare și feed-uri de produse. Unde modulele existente nu ajung, scriem funcțiile lipsă, cum am făcut pentru <a href="/proiecte/sc-profil-woocommerce-harta-distribuitori">SCProfil.ro</a>, cu harta de distribuitori. Detalii pe pagina <a href="/servicii/creare-magazin-online">Creare magazin online</a>.</p>

<h2>Mentenanță WordPress</h2>
<p>Un site WordPress trebuie îngrijit: module, temă și nucleu actualizate, backup verificat, monitorizare. Pentru site-urile pe care le administrăm, actualizările se fac noaptea, cu backup înainte și verificare după, iar problemele obișnuite de SEO se repară automat, săptămânal. Vezi <a href="/vitim-ai">VITIM AI</a>.</p>

<h2>Când trecem de la WordPress la cod propriu</h2>
<p>Unele firme cresc peste ce poate duce WordPress fără probleme. Semnele: multe module care trebuie să lucreze împreună, reguli de preț sau de vânzare aplicate diferit în locuri diferite, un panou în care echipa se pierde. În aceste cazuri mutăm site-ul pe o <a href="/servicii/site-uri-custom-cod-propriu">platformă proprie</a>, cu adresele păstrate, cum am făcut pentru <a href="/proiecte/pet-market-magazin-online-pe-platforma-proprie">Pet Market</a>.</p>
HTML,
    ],

    [
        'slug' => 'site-uri-custom-cod-propriu',
        'category' => 'marketing',
        'title' => 'Site-uri și platforme pe cod propriu',
        'h1' => 'Site-uri și platforme web pe cod propriu, făcute pe fluxul firmei tale',
        'tagline' => 'Fără module, fără limite de șablon',
        'icon' => 'code',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Când un șablon nu mai ajunge: site-uri și platforme programate de la zero, cu programări, abonamente, configuratoare, portaluri pentru clienți și CRM legat de site. Platforma este a ta, cu actualizări livrate de noi.',
        'meta_title' => 'Site custom pe cod propriu – platforme web la comandă | VITIM',
        'meta_description' => 'Site-uri și platforme web pe cod propriu: programări, abonamente, configurator, portal B2B, CRM legat de site. Programate de la zero, cu actualizări și mentenanță.',
        'keywords' => 'site custom, site custom code, site cod propriu, platforma web la comanda, dezvoltare web, aplicatie web, laravel, crm personalizat',
        'features' => [
            ['icon' => 'workflow', 'title' => 'Făcut pe fluxul tău', 'text' => 'Site-ul urmează felul în care lucrează firma, nu invers. Fără compromisuri impuse de un modul.'],
            ['icon' => 'kanban', 'title' => 'Site și CRM împreună', 'text' => 'Cererile, programările și comenzile ajung într-un panou făcut pentru echipa ta.'],
            ['icon' => 'zap', 'title' => 'Rapid', 'text' => 'Fără cod de care nu ai nevoie. Paginile se încarcă repede, inclusiv pe telefon.'],
            ['icon' => 'lock', 'title' => 'Control al accesului', 'text' => 'Roluri, autentificare în doi pași și jurnal de acțiuni: cine, ce, când.'],
            ['icon' => 'globe', 'title' => 'Mai multe limbi', 'text' => 'Site în două, trei sau mai multe limbi, cu traducerile administrate din panou.'],
            ['icon' => 'refresh', 'title' => 'Actualizări livrate', 'text' => 'Versiuni noi instalate din panou, cu backup înainte. Platforma crește odată cu firma.'],
        ],
        'process' => [],
        'faq' => [
            ['q' => 'Ce înseamnă „pe cod propriu”?', 'a' => 'Site-ul este programat de la zero pentru firma ta, nu asamblat dintr-o temă și module. Folosim tehnologii consacrate (PHP cu Laravel, sau Next.js), deci codul poate fi preluat și de alt programator.'],
            ['q' => 'Când merită un site pe cod propriu?', 'a' => 'Când site-ul trebuie să facă ceva specific firmei: programări cu reguli, abonamente, configurator de produs, portal pentru clienți sau distribuitori, prețuri diferite pe client, legătură cu programul de contabilitate. Pentru un site simplu de prezentare, WordPress este de obicei suficient.'],
            ['q' => 'Este mai scump decât WordPress?', 'a' => 'La început, de obicei da, pentru că se programează mai mult. Pe termen lung se scutesc licențele de module, conflictele dintre ele și munca făcută de mână de echipă. Îți arătăm ambele variante, ca să alegi în cunoștință de cauză.'],
            ['q' => 'Rămân dependent de voi?', 'a' => 'Nu. Codul și datele sunt ale tale, platforma rulează pe găzduirea ta și este scrisă în tehnologii pe care le cunosc mulți programatori.'],
            ['q' => 'Puteți muta un site existent pe platformă proprie?', 'a' => 'Da. Preluăm conținutul, produsele și conturile clienților, păstrăm adresele paginilor sau le redirecționăm, apoi comutăm când noul site a fost verificat.'],
        ],
        'body' => <<<'HTML'
<h2>Când un șablon nu mai ajunge</h2>
<p>Multe firme pornesc cu un site făcut dintr-o temă și câteva module. Merge o vreme. Apoi apar lucrurile pe care niciun modul nu le face cum trebuie: programări care țin cont de medici și de cabinete, abonamente cu contract, un produs care trebuie configurat pas cu pas, prețuri diferite pentru fiecare firmă client. De aici încolo, fiecare modul adăugat aduce o problemă nouă.</p>
<p>Un site pe cod propriu se programează pornind de la felul în care lucrează firma.</p>

<h2>Ce am construit așa</h2>
<ul>
<li><a href="/proiecte/hikevet-platforma-abonamente-clinica-veterinara">HiKeVet</a>: abonamente pentru animale, contracte semnate digital, cont de client și panou pentru clinică, în trei limbi.</li>
<li><a href="/proiecte/dental-arena-site-si-crm">Dental Arena</a>: site cu programare online și CRM pentru două clinici, cu planuri de tratament, laborator și rapoarte.</li>
<li><a href="/proiecte/optoplus-magazin-cu-configurator-de-ochelari">Optoplus</a>: magazin cu configurator de ochelari, în care clientul vede prețul la fiecare pas.</li>
<li><a href="/proiecte/sevalia-site-clinica-recuperare">Sevalia</a>: platformă pentru o clinică medicală, cu ghid după zona durerii și programare online.</li>
<li><a href="/proiecte/fumuri-platforma-de-comenzi-si-rezervari">FUMURI</a>: comenzi, precomenzi pe intervale orare și rezervări pentru un restaurant.</li>
<li><a href="/proiecte/benuti-company-site-si-crm-transport">Benuti Company</a>: site în trei limbi și CRM pentru cererile de transport, folosit de pe telefon.</li>
</ul>

<h2>Ce poate avea o platformă proprie</h2>
<ul>
<li>Programări online, cu orele libere afișate.</li>
<li>Cereri de ofertă cu număr, etape și responsabil.</li>
<li>Cont de client, abonamente, contracte și documente semnate digital.</li>
<li>Configurator de produs, cu prețul calculat pe loc.</li>
<li>Portal pentru firme: prețuri și condiții pe client, comenzi cu aprobare.</li>
<li>Plată online, curier și facturare.</li>
<li>Panou de administrare cu roluri, autentificare în doi pași și jurnal de acțiuni.</li>
<li>Backup și actualizări instalate din panou.</li>
</ul>

<h2>Cum lucrăm la o platformă</h2>
<p>Împărțim proiectul pe etape, fiecare cu ceva care se poate folosi. Vezi platforma pe o adresă de test, o încerci cu echipa și abia apoi o lansăm. După lansare primești versiuni noi, pe măsură ce apar nevoi noi.</p>
<p>Dacă nu ești sigur că ai nevoie de cod propriu, citește și pagina despre <a href="/servicii/creare-site-wordpress">site-urile WordPress</a> sau întreabă-ne direct. Îți spunem sincer care variantă ți se potrivește.</p>
HTML,
    ],

    [
        'slug' => 'creare-magazin-online',
        'category' => 'marketing',
        'title' => 'Creare magazin online',
        'h1' => 'Creare magazin online, pe WooCommerce sau pe platformă proprie',
        'tagline' => 'Plată online, curier, facturare, reguli de preț',
        'icon' => 'shopping',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Magazine online construite pe WooCommerce sau pe platformă proprie: catalog, plată cu cardul, curier, facturare, reduceri afișate corect și un panou din care echipa ta administrează comenzile.',
        'meta_title' => 'Creare magazin online – WooCommerce sau platformă proprie | VITIM',
        'meta_description' => 'Creare magazin online: WooCommerce sau platformă proprie, plată cu cardul, curier, facturare, reduceri afișate corect, SEO și migrare fără pierderea adreselor.',
        'keywords' => 'creare magazin online, magazin online, woocommerce, magazin online custom, migrare magazin online, creare magazin online targu mures',
        'features' => [
            ['icon' => 'shopping', 'title' => 'Catalog și variante', 'text' => 'Produse, variante, stocuri, filtre și căutare care găsește ce caută clientul.'],
            ['icon' => 'check-circle', 'title' => 'Plată și livrare', 'text' => 'Plată cu cardul, ramburs, curier cu număr de expediție și starea livrării în comandă.'],
            ['icon' => 'tag', 'title' => 'Prețuri și reduceri', 'text' => 'Promoții cu dată de sfârșit, cupoane și prețul anterior afișat după regula celor 30 de zile.'],
            ['icon' => 'search', 'title' => 'SEO pentru magazine', 'text' => 'Date structurate de produs, sitemap, adrese curate și feed pentru Google Merchant.'],
            ['icon' => 'kanban', 'title' => 'Panou pentru comenzi', 'text' => 'Comenzi, clienți, stocuri și rapoarte, într-un panou pe care echipa îl învață repede.'],
            ['icon' => 'refresh', 'title' => 'Migrare fără pierderi', 'text' => 'Produsele, clienții și adresele paginilor se păstrează la mutarea de pe magazinul vechi.'],
        ],
        'process' => [],
        'faq' => [
            ['q' => 'WooCommerce sau magazin pe platformă proprie?', 'a' => 'WooCommerce este potrivit pentru un magazin cu produse și reguli obișnuite. Platforma proprie se potrivește când vânzarea are reguli pe care modulele nu le acoperă: produse configurabile, produse cu rețetă, prețuri pe client, comenzi cu aprobare, legătură cu programul de contabilitate.'],
            ['q' => 'Puteți muta magazinul meu fără să pierd pozițiile din Google?', 'a' => 'Păstrăm adresele paginilor sau le redirecționăm una câte una și urmărim indexarea după lansare. Pozițiile nu pot fi garantate, dar așa se evită pierderile care apar de obicei la schimbarea platformei.'],
            ['q' => 'Cu ce curieri și procesatori de plăți lucrați?', 'a' => 'Cu cei pe care îi folosește deja firma ta sau pe care îi alegi. Legătura se face prin serviciile lor oficiale și se testează înainte de lansare.'],
            ['q' => 'Magazinul respectă regulile de afișare a prețurilor și a cookie-urilor?', 'a' => 'Construim mecanismele: prețul cel mai mic din ultimele 30 de zile afișat la reduceri, banner de cookie-uri cu acord înregistrat, pagini legale și linkurile cerute pentru magazinele online. Textele juridice le validezi cu un avocat sau cu consultantul tău.'],
            ['q' => 'Cine administrează magazinul după lansare?', 'a' => 'Echipa ta, din panou, pentru produse și comenzi. De partea tehnică (actualizări, backup, monitorizare) ne putem ocupa noi.'],
        ],
        'body' => <<<'HTML'
<h2>Un magazin online care se administrează ușor</h2>
<p>Un magazin online nu înseamnă doar o vitrină. În spatele lui sunt stocuri, prețuri, comenzi, curieri, facturi și retururi. Dacă acestea se fac de mână, în mai multe locuri, magazinul consumă mai mult timp decât aduce. Construim magazine în care comanda ajunge de la client la curier cu cât mai puține clicuri.</p>

<h2>Două variante</h2>
<h3>WooCommerce</h3>
<p>Potrivit pentru magazinele cu produse și reguli obișnuite. Îl construim cu temă proprie și puține module și scriem noi funcțiile care lipsesc. Exemplu: <a href="/proiecte/sc-profil-woocommerce-harta-distribuitori">SCProfil.ro</a>, cu harta de distribuitori. Vezi și <a href="/servicii/creare-site-wordpress">Creare site WordPress</a>.</p>
<h3>Platformă proprie</h3>
<p>Potrivită când vânzarea are reguli speciale. Exemple:</p>
<ul>
<li><a href="/proiecte/optoplus-magazin-cu-configurator-de-ochelari">Optoplus</a>: clientul își configurează ochelarii pas cu pas, cu prețul la vedere, iar rețeta este verificată de un specialist.</li>
<li><a href="/proiecte/pet-market-magazin-online-pe-platforma-proprie">Pet Market</a>: produsele cu rețetă se văd, dar nu se pot comanda online; comenzile pleacă spre curier din panou.</li>
<li><a href="/proiecte/fumuri-platforma-de-comenzi-si-rezervari">FUMURI</a>: precomenzi pe zi și interval orar, cu capacitate și stocuri.</li>
</ul>
<p>Detalii pe pagina <a href="/servicii/site-uri-custom-cod-propriu">Site-uri și platforme pe cod propriu</a>.</p>

<h2>Ce include un magazin făcut de VITIM</h2>
<ul>
<li>Catalog cu variante, filtre și căutare cu sugestii.</li>
<li>Coș, cupoane și finalizarea comenzii pentru persoane fizice și firme.</li>
<li>Plată cu cardul și plată la livrare.</li>
<li>Trimiterea comenzilor către curier și urmărirea livrării.</li>
<li>Cont de client: comenzi, adrese, „comandă din nou”.</li>
<li>Reduceri afișate corect și istoric de prețuri.</li>
<li>Emailuri automate pentru comandă și coș abandonat.</li>
<li>Date structurate de produs, sitemap și feed pentru Google Merchant.</li>
</ul>

<h2>După lansare</h2>
<p>Un magazin are nevoie de trafic și de clienți care revin. Aceeași echipă se poate ocupa de <a href="/servicii/seo">SEO</a>, <a href="/servicii/google-ads">Google Ads</a>, <a href="/servicii/meta-ads">Meta Ads</a> și de campaniile pe email prin <a href="/vitim-ai">VITIM AI</a>.</p>
HTML,
    ],

    // =====================================================================
    // AI & AUTOMATIZĂRI
    // =====================================================================
    [
        'slug' => 'agenti-ai-software-personalizat',
        'category' => 'ai',
        'title' => 'Agenți AI & software personalizat',
        'h1' => 'Agenți AI și software personalizat pentru afacerea ta',
        'tagline' => 'Asistenți AI construiți pe procesele tale',
        'icon' => 'bot',
        'onsite' => 0,
        'featured' => 1,
        'excerpt' => 'Construim agenți AI și aplicații personalizate care lucrează cu datele firmei tale: asistenți pentru clienți, generatoare de oferte, analiză de documente, rapoarte automate și instrumente interne.',
        'meta_title' => 'Agenți AI și software personalizat pentru firme | VITIM',
        'meta_description' => 'Dezvoltare agenți AI și software personalizat: asistenți care răspund clienților, generează oferte, procesează documente și facturi, lucrează în CRM și ERP. Date sigure, sub controlul tău.',
        'keywords' => 'agenti ai, agent ai firma, software personalizat, dezvoltare ai, chatbot ai, asistent ai, inteligenta artificiala firme',
        'features' => [
            ['icon' => 'message', 'title' => 'Asistent pentru clienți', 'text' => 'Răspunde 24/7 pe site, WhatsApp sau email, din documentele și ofertele tale – și predă conversația unui om când e cazul.'],
            ['icon' => 'file', 'title' => 'Documente & facturi', 'text' => 'Extrage automat date din facturi, contracte, comenzi și le introduce în sistemele tale.'],
            ['icon' => 'pen', 'title' => 'Oferte & rapoarte', 'text' => 'Generează oferte, rapoarte și emailuri în stilul firmei, gata de aprobat.'],
            ['icon' => 'brain', 'title' => 'Cunoașterea firmei', 'text' => 'Un „ChatGPT intern” care știe procedurile, produsele și istoricul firmei tale.'],
            ['icon' => 'code', 'title' => 'Aplicații la comandă', 'text' => 'Instrumente web interne, portaluri pentru clienți, integrări între sisteme.'],
            ['icon' => 'lock', 'title' => 'Securitate & control', 'text' => 'Acces pe roluri, jurnal al acțiunilor, date găzduite în UE, fără antrenarea modelelor pe datele tale.'],
        ],
        'faq' => [
            ['q' => 'Care e diferența dintre un chatbot și un agent AI?', 'a' => 'Un chatbot doar răspunde la întrebări. Un agent AI poate și acționa: caută în sistemele tale, completează formulare, creează înregistrări în CRM, trimite emailuri, generează documente – în limitele și cu aprobările stabilite de tine.'],
            ['q' => 'Sunt datele firmei în siguranță?', 'a' => 'Da. Folosim variante de business ale modelelor AI, unde datele nu sunt folosite pentru antrenare, găzduire în UE unde e posibil, criptare și acces pe roluri. Pentru date foarte sensibile putem folosi și modele rulate local.'],
            ['q' => 'Cât costă un agent AI?', 'a' => 'Începem de obicei cu un proiect pilot limitat, cu cost fix, pe un singur proces cu impact mare. Dacă rezultatele sunt bune, extindem. Costurile de utilizare a modelelor AI sunt transparente și de regulă mici comparativ cu timpul economisit.'],
            ['q' => 'Ce modele AI folosiți?', 'a' => 'Alegem modelul potrivit pentru fiecare sarcină: modele de ultimă generație de la Anthropic (Claude), OpenAI sau Google (Gemini), ori modele open-source rulate local. Nu suntem legați de un singur furnizor.'],
        ],
        'body' => <<<'HTML'
<h2>AI care face muncă reală în firma ta</h2>
<p>Instrumentele AI generale sunt utile, dar cea mai mare valoare apare atunci când AI-ul <strong>cunoaște firma ta și are acces controlat la sistemele tale</strong>. Asta face un agent AI: un asistent software construit pe procesele, documentele și aplicațiile tale, care preia sarcinile repetitive.</p>

<h2>Exemple concrete de agenți AI</h2>
<ul>
<li><strong>Asistent de vânzări</strong>: răspunde la întrebări pe site și WhatsApp, califică lead-ul, programează o discuție și completează CRM-ul.</li>
<li><strong>Generator de oferte</strong>: primește o cerere pe email, verifică prețurile și stocul, pregătește oferta PDF pentru aprobare.</li>
<li><strong>Procesare documente</strong>: citește facturi, avize și contracte, extrage datele și le introduce în contabilitate sau ERP.</li>
<li><strong>Asistent intern</strong>: răspunde angajaților din proceduri, manuale și politici interne.</li>
<li><strong>Analist de rapoarte</strong>: sintetizează săptămânal vânzările, campaniile sau tichetele de suport.</li>
</ul>

<h2>Software personalizat, cu AI integrat</h2>
<p>Uneori soluția potrivită nu e un program cumpărat, ci o aplicație simplă construită exact pentru fluxul tău: un portal pentru clienți, un sistem de programări, un instrument de gestiune internă. Le dezvoltăm modern, rapid și cu AI integrat acolo unde aduce valoare.</p>

<h2>Cum lucrăm</h2>
<ol>
<li><strong>Atelier de descoperire</strong>: identificăm 2–3 procese unde AI-ul economisește cel mai mult timp.</li>
<li><strong>Pilot</strong>: construim un prim agent pe un singur proces, cu cost și termen fix.</li>
<li><strong>Testare cu echipa</strong>: ajustăm pe baza feedback-ului real, cu aprobare umană unde contează.</li>
<li><strong>Lansare și îmbunătățire</strong>: monitorizăm calitatea răspunsurilor și costurile, extindem pas cu pas.</li>
</ol>

<div class="callout"><strong>Principiul nostru:</strong> AI-ul propune, omul decide acolo unde miza e mare. Construim agenți utili, previzibili și ușor de controlat.</div>
HTML,
    ],
    [
        'slug' => 'integrare-agenti-ai',
        'category' => 'ai',
        'title' => 'Integrare agenți AI',
        'h1' => 'Integrare agenți AI în sistemele pe care le folosești deja',
        'tagline' => 'AI conectat la CRM, ERP, email, WhatsApp',
        'icon' => 'plug',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Conectăm agenți AI la emailul, CRM-ul, ERP-ul, magazinul online, WhatsApp și documentele firmei, prin API-uri și MCP, cu permisiuni clare și jurnal complet al acțiunilor.',
        'meta_title' => 'Integrare AI în CRM, ERP, email și WhatsApp | Agenți AI',
        'meta_description' => 'Integrăm agenți AI (Claude, ChatGPT, Gemini) cu CRM, ERP, Microsoft 365, Google Workspace, WhatsApp, magazine online și baze de date, prin API și MCP, în siguranță.',
        'keywords' => 'integrare ai, integrare chatgpt, integrare claude, ai crm, ai erp, mcp, api ai, automatizare ai whatsapp',
        'features' => [
            ['icon' => 'mail', 'title' => 'Email & calendar', 'text' => 'Microsoft 365 și Google Workspace: triere, răspunsuri propuse, programări.'],
            ['icon' => 'kanban', 'title' => 'CRM & vânzări', 'text' => 'Lead-uri îmbogățite, rezumate de conversații, follow-up-uri automate.'],
            ['icon' => 'database', 'title' => 'ERP & baze de date', 'text' => 'Interogări în limbaj natural pe stocuri, comenzi și facturi.'],
            ['icon' => 'whatsapp', 'title' => 'WhatsApp & chat', 'text' => 'Asistent pe WhatsApp Business și chat pe site, cu predare către un om.'],
            ['icon' => 'plug', 'title' => 'API & MCP', 'text' => 'Conectori standard Model Context Protocol pentru acces controlat la instrumente.'],
            ['icon' => 'eye', 'title' => 'Control și audit', 'text' => 'Permisiuni minime, aprobări pentru acțiuni sensibile, jurnal complet.'],
        ],
        'faq' => [
            ['q' => 'Ce este MCP (Model Context Protocol)?', 'a' => 'Este un standard deschis prin care asistenții AI se conectează la aplicații și date (CRM, fișiere, baze de date) într-un mod controlat. Îl folosim pentru integrări curate și ușor de întreținut.'],
            ['q' => 'Trebuie să schimbăm programele pe care le folosim?', 'a' => 'Nu. Integrarea se face peste sistemele existente, prin API-uri, conectori sau, la nevoie, prin automatizări. Scopul e ca echipa să lucreze la fel, doar mai repede.'],
            ['q' => 'Ce se întâmplă dacă AI-ul greșește?', 'a' => 'Pentru acțiunile cu impact (plăți, emailuri către clienți, modificări de date importante) setăm aprobare umană obligatorie. Toate acțiunile sunt înregistrate și pot fi verificate.'],
        ],
        'body' => <<<'HTML'
<h2>AI-ul e util doar dacă e conectat</h2>
<p>Un asistent AI care nu are acces la informațiile firmei va da răspunsuri generale. Unul <strong>integrat cu emailul, CRM-ul, ERP-ul și documentele tale</strong> poate lucra efectiv: poate găsi o comandă, verifica un stoc, pregăti o ofertă sau actualiza un client.</p>

<h2>Ce integrăm</h2>
<ul>
<li><strong>Microsoft 365 și Google Workspace</strong>: emailuri, calendar, OneDrive/Drive, Teams/Meet.</li>
<li><strong>CRM-uri</strong>: HubSpot, Pipedrive, Zoho, Salesforce sau CRM-uri personalizate.</li>
<li><strong>ERP și contabilitate</strong>: prin API sau export/import automatizat.</li>
<li><strong>Magazine online</strong>: WooCommerce, Shopify – comenzi, stocuri, clienți.</li>
<li><strong>Canale de comunicare</strong>: WhatsApp Business, chat pe site, Messenger.</li>
<li><strong>Baze de documente</strong>: proceduri, contracte, cataloage, manuale – cu căutare semantică.</li>
</ul>

<h2>Cum ne asigurăm că integrarea e sigură</h2>
<ul>
<li><strong>Principiul privilegiului minim</strong>: agentul are acces doar la ce are nevoie.</li>
<li><strong>Aprobări</strong> pentru acțiuni sensibile și limite clare de acțiune.</li>
<li><strong>Jurnal complet</strong> al fiecărei acțiuni făcute de AI.</li>
<li><strong>Protecție la „prompt injection”</strong>: datele venite din exterior sunt tratate ca date, nu ca instrucțiuni.</li>
<li><strong>Conformitate GDPR</strong>: date minimizate, furnizori cu acorduri de prelucrare, găzduire în UE unde e posibil.</li>
</ul>
HTML,
    ],
    [
        'slug' => 'automatizari',
        'category' => 'ai',
        'title' => 'Automatizări de procese',
        'h1' => 'Automatizări de procese: mai puțină muncă manuală, zero copy-paste',
        'tagline' => 'n8n, Make, Zapier, Power Automate',
        'icon' => 'workflow',
        'onsite' => 0,
        'featured' => 0,
        'excerpt' => 'Automatizăm fluxurile repetitive dintre aplicații: lead-uri, facturi, rapoarte, notificări, aprobări și sincronizări de date, cu n8n, Make, Zapier sau Power Automate – și AI acolo unde are sens.',
        'meta_title' => 'Automatizări procese business – n8n, Make, Zapier, Power Automate',
        'meta_description' => 'Automatizăm procesele repetitive din firmă: lead-uri, facturare, rapoarte, notificări, sincronizare CRM și e-Factura, cu n8n, Make, Zapier, Power Automate și AI.',
        'keywords' => 'automatizari, automatizare procese, n8n, make, zapier, power automate, automatizare facturi, automatizare crm',
        'features' => [
            ['icon' => 'inbox', 'title' => 'Lead-uri automate', 'text' => 'Din formulare, Facebook, email sau telefon direct în CRM, cu notificare și sarcină de follow-up.'],
            ['icon' => 'file', 'title' => 'Facturare & documente', 'text' => 'Generare facturi, trimitere automată, arhivare și urmărirea încasărilor.'],
            ['icon' => 'chart', 'title' => 'Rapoarte automate', 'text' => 'Rapoarte zilnice sau săptămânale trimise pe email ori în Teams/Slack.'],
            ['icon' => 'refresh', 'title' => 'Sincronizare între aplicații', 'text' => 'Clienți, produse, comenzi și stocuri sincronizate fără copy-paste.'],
            ['icon' => 'check-circle', 'title' => 'Aprobări', 'text' => 'Fluxuri de aprobare pentru achiziții, concedii, oferte și cheltuieli.'],
            ['icon' => 'sparkles', 'title' => 'Pași cu AI', 'text' => 'Clasificare emailuri, extragere de date, rezumate și răspunsuri propuse.'],
        ],
        'faq' => [
            ['q' => 'Ce procese merită automatizate?', 'a' => 'Cele repetitive, bazate pe reguli și care se fac des: introducere de date, copiere între aplicații, trimiterea de documente, notificări, rapoarte. Dacă cineva face același lucru de 20 de ori pe săptămână, probabil merită automatizat.'],
            ['q' => 'n8n, Make sau Zapier?', 'a' => 'Zapier e cel mai simplu, Make e flexibil și accesibil, iar n8n poate fi găzduit la tine, fără costuri per operație, ideal pentru volume mari și date sensibile. Recomandăm în funcție de caz.'],
            ['q' => 'Ce se întâmplă când o automatizare se strică?', 'a' => 'Configurăm alerte pentru erori și monitorizăm fluxurile. În abonamentul de mentenanță, intervenim rapid și ajustăm automatizările când se schimbă aplicațiile conectate.'],
        ],
        'body' => <<<'HTML'
<h2>Câte ore pe săptămână pierde echipa ta cu copy-paste?</h2>
<p>Date copiate dintr-un email în CRM, facturi trimise manual, rapoarte făcute în Excel în fiecare vineri, notificări uitate. Fiecare sarcină pare mică, dar împreună înseamnă <strong>zeci de ore pe lună</strong> și greșeli costisitoare.</p>

<h2>Exemple de automatizări pe care le implementăm des</h2>
<ul>
<li>Formular de pe site → contact în CRM → email de confirmare → sarcină de follow-up pentru vânzări.</li>
<li>Comandă nouă în magazinul online → factură → email către client → actualizare stoc.</li>
<li>Email cu factură de la furnizor → extragere date cu AI → înregistrare în contabilitate → arhivare.</li>
<li>Raport automat de vânzări și campanii, în fiecare luni dimineață, pe email.</li>
<li>Angajat nou → conturi create, licențe alocate, acces la foldere, checklist de onboarding.</li>
<li>Recenzie nouă pe Google → notificare + propunere de răspuns generată de AI.</li>
</ul>

<h2>Instrumente</h2>
<p>Lucrăm cu <strong>n8n</strong> (inclusiv găzduit pe serverul tău, pentru control total), <strong>Make</strong>, <strong>Zapier</strong> și <strong>Microsoft Power Automate</strong>, plus scripturi și integrări API personalizate unde e nevoie.</p>

<h2>Rezultatul</h2>
<p>Mai puțină muncă manuală, mai puține greșeli, răspuns mai rapid către clienți și o echipă care se poate concentra pe ce contează. Măsurăm împreună timpul economisit, ca să vezi clar valoarea.</p>
HTML,
    ],
    [
        'slug' => 'ai-pentru-firme',
        'category' => 'ai',
        'title' => 'AI pentru firme: implementare & instruire',
        'h1' => 'AI pentru firme: implementare, instruire și reguli clare',
        'tagline' => 'ChatGPT, Gemini, Copilot – folosite corect',
        'icon' => 'sparkles',
        'onsite' => 1,
        'featured' => 0,
        'excerpt' => 'Te ajutăm să folosești sistemele AI (ChatGPT, Gemini, Microsoft Copilot și altele) în mod productiv și sigur: alegerea instrumentelor, configurare pentru firmă, politici de utilizare și instruirea echipei.',
        'meta_title' => 'Implementare AI în firmă – ChatGPT, Claude, Gemini, Copilot | Instruire',
        'meta_description' => 'Implementare AI în firmă: alegerea și configurarea ChatGPT, Claude, Gemini sau Microsoft Copilot, politici de utilizare AI, protecția datelor, conformare AI Act și instruiri practice pentru echipă.',
        'keywords' => 'ai pentru firme, implementare ai, instruire ai, curs chatgpt firme, microsoft copilot, claude, gemini, ai act, politica ai',
        'features' => [
            ['icon' => 'search', 'title' => 'Evaluare & strategie', 'text' => 'Unde aduce AI-ul valoare reală în firma ta și cu ce instrumente.'],
            ['icon' => 'settings', 'title' => 'Configurare pentru firmă', 'text' => 'Conturi de business, spații de lucru, proiecte și asistenți personalizați pe departamente.'],
            ['icon' => 'lock', 'title' => 'Protecția datelor', 'text' => 'Ce date pot fi folosite cu AI și cum, fără riscuri pentru clienți și secrete comerciale.'],
            ['icon' => 'file', 'title' => 'Politică de utilizare AI', 'text' => 'Reguli clare pentru angajați, aliniate cu GDPR și Regulamentul european privind AI (AI Act).'],
            ['icon' => 'users', 'title' => 'Instruire practică', 'text' => 'Workshop-uri pe exemple reale din activitatea echipei – la sediu sau online.'],
            ['icon' => 'trending', 'title' => 'Măsurare', 'text' => 'Urmărim timpul economisit și adopția, ca investiția să fie justificată.'],
        ],
        'faq' => [
            ['q' => 'Angajații folosesc deja ChatGPT pe cont personal. E o problemă?', 'a' => 'Poate fi. Pe conturile gratuite sau personale, datele introduse pot ajunge să fie folosite de furnizor și ies de sub controlul firmei. Recomandăm conturi de business și o politică clară despre ce date se pot folosi.'],
            ['q' => 'Ce este AI Act și ne afectează?', 'a' => 'Regulamentul european privind inteligența artificială introduce obligații în funcție de risc, inclusiv obligația ca personalul care folosește AI să aibă cunoștințe adecvate (AI literacy). Instruirile noastre acoperă și această cerință practică.'],
            ['q' => 'Faceți instruiri la sediul firmei?', 'a' => 'Da, în Mureș, Bistrița-Năsăud și Alba facem workshop-uri la sediu; oriunde altundeva, online. Adaptăm conținutul pe departamente: vânzări, marketing, contabilitate, administrativ.'],
        ],
        'body' => <<<'HTML'
<h2>AI-ul e deja în firma ta. Întrebarea e dacă e folosit bine.</h2>
<p>Mulți angajați folosesc deja instrumente AI – de multe ori pe conturi personale, fără reguli și fără să știe ce date au voie să introducă. Asta înseamnă atât <strong>productivitate pierdută</strong> (instrumente folosite superficial), cât și <strong>riscuri</strong> (date de clienți ieșite din firmă).</p>

<h2>Ce facem</h2>
<h3>1. Alegem instrumentele potrivite</h3>
<p>ChatGPT, Claude, Gemini, Microsoft Copilot – fiecare are puncte forte. Recomandăm varianta potrivită pentru ecosistemul tău (Microsoft 365 sau Google Workspace), bugetul și tipul de muncă.</p>
<h3>2. Le configurăm pentru firmă</h3>
<ul>
<li>Conturi de business, administrate central, unde datele nu sunt folosite pentru antrenare.</li>
<li>Asistenți și proiecte personalizate: tonul firmei, șabloane, documente de referință.</li>
<li>Integrare cu emailul, documentele și aplicațiile folosite zilnic.</li>
</ul>
<h3>3. Stabilim reguli clare</h3>
<p>O <strong>politică de utilizare AI</strong> scurtă și aplicabilă: ce date se pot folosi, cum se verifică rezultatele, cine răspunde. Aliniată cu GDPR și cu cerințele <strong>AI Act</strong>.</p>
<h3>4. Instruim echipa</h3>
<p>Workshop-uri practice, pe sarcinile reale ale fiecărui departament: emailuri și oferte, analiză de documente, rapoarte, marketing, suport clienți. Oamenii pleacă cu șabloane și obiceiuri noi, nu doar cu teorie.</p>

<h2>Următorul nivel: agenți AI</h2>
<p>După ce echipa folosește AI-ul cu încredere, pasul natural este automatizarea proceselor întregi cu <a href="/servicii/agenti-ai-software-personalizat">agenți AI personalizați</a> și <a href="/servicii/integrare-agenti-ai">integrarea lor în sistemele firmei</a>.</p>
HTML,
    ],
];
