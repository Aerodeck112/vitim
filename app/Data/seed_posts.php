<?php
declare(strict_types=1);

/**
 * Articole de pornire pentru blog (inclusiv articolul existent de pe vechiul site, păstrat la același URL).
 */
return [
    [
        'slug' => 'ce-faci-cand-hard-diskul-a-cedat',
        'title' => 'Hard diskul a cedat? 7 pași ca să nu pierzi definitiv datele',
        'category' => 'Recuperare date',
        'tags' => 'recuperare date, hard disk, ssd, backup',
        'published_at' => '2026-09-22 07:00:00',
        'excerpt' => 'Primele minute după ce un hard disk sau SSD cedează decid dacă datele mai pot fi salvate. Ce să faci – și mai ales ce să nu faci.',
        'faq' => [
            ['q' => 'Pot folosi un program gratuit de recuperare?', 'a' => 'Doar pentru ștergeri simple, pe un disc sănătos, și niciodată instalând programul pe discul afectat. Dacă discul face zgomote, e lent sau nu e recunoscut, orice program poate agrava situația.'],
            ['q' => 'Congelatorul ajută la un hard disk defect?', 'a' => 'Nu. Este un mit periculos: condensul poate distruge definitiv suprafața discului.'],
        ],
        'body' => <<<'HTML'
<p>Calculatorul nu mai pornește, hard diskul extern țăcăne, stick-ul cere să fie formatat. Pentru multe firme, asta înseamnă facturi, contracte, baze de date sau ani întregi de poze și documente. Vestea bună: <strong>în multe cazuri datele se pot recupera</strong>. Vestea mai puțin bună: primele minute contează enorm.</p>
<h2>1. Oprește imediat dispozitivul</h2>
<p>Dacă discul face zgomote (țăcănit, bâzâit, clicuri repetate), oprește-l. Fiecare pornire poate deteriora suplimentar suprafața magnetică. La SSD-uri, oprirea previne ștergerea automată a blocurilor eliberate (funcția TRIM).</p>
<h2>2. Nu mai scrie nimic pe el</h2>
<p>Fișierele șterse nu dispar imediat – spațiul lor e doar marcat ca liber. Orice fișier nou copiat, orice program instalat, chiar și navigarea pe internet pot suprascrie exact datele pe care vrei să le salvezi.</p>
<h2>3. Nu rula „reparări” automate</h2>
<p>CHKDSK, „Scanează și repară” sau formatarea sugerată de Windows pot modifica structura sistemului de fișiere și reduc șansele de recuperare. Apasă <strong>Anulează</strong>.</p>
<h2>4. Notează ce s-a întâmplat</h2>
<p>A căzut? A fost o pană de curent? S-a vărsat ceva? Ce fișiere sunt cele mai importante? Informațiile acestea ne ajută să alegem metoda corectă și să prioritizăm.</p>
<h2>5. Verifică dacă ai copii în altă parte</h2>
<p>OneDrive, Google Drive, Dropbox, emailuri trimise, un NAS, calculatorul unui coleg – uneori o parte importantă din date există deja în altă parte.</p>
<h2>6. Cere o evaluare profesională</h2>
<p>Un specialist face mai întâi o <strong>clonă</strong> a discului și lucrează pe copie, nu pe original. Așa, chiar dacă discul cedează complet în timpul procesului, datele extrase până atunci sunt în siguranță. La VITIM, <a href="/servicii/recuperare-date">evaluarea este gratuită</a>.</p>
<h2>7. După recuperare: backup care chiar funcționează</h2>
<p>Regula 3-2-1: <strong>trei copii</strong> ale datelor, pe <strong>două tipuri</strong> de medii, <strong>una în afara sediului</strong>. Și, cel mai important, testarea periodică a restaurării. Un backup netestat nu este un backup.</p>
<div class="callout">Ai o situație acum? Sună-ne și îți spunem, gratuit, ce șanse de recuperare ai și cum să procedezi.</div>
HTML,
    ],
    [
        'slug' => 'agenti-ai-pentru-imm-uri',
        'title' => 'Agenți AI pentru IMM-uri: ce pot face concret în 2026',
        'category' => 'AI',
        'tags' => 'agenti ai, automatizari, inteligenta artificiala, imm',
        'published_at' => '2026-09-15 07:00:00',
        'excerpt' => 'Dincolo de chatboți: cum preiau agenții AI sarcini reale într-o firmă mică sau mijlocie, cu exemple, costuri și riscurile de care trebuie să ții cont.',
        'faq' => [
            ['q' => 'Am nevoie de date multe ca să folosesc un agent AI?', 'a' => 'Nu. Modelele AI moderne sunt deja antrenate; agentul are nevoie doar de acces controlat la documentele și aplicațiile relevante pentru sarcina lui.'],
            ['q' => 'Un agent AI înlocuiește angajați?', 'a' => 'În practică, preia sarcinile repetitive și le lasă oamenilor partea care cere judecată, relație cu clientul și decizie. Cele mai bune rezultate apar când echipa lucrează împreună cu agentul.'],
        ],
        'body' => <<<'HTML'
<p>„Folosim și noi ChatGPT” e un început bun. Dar diferența reală de productivitate apare atunci când AI-ul nu doar răspunde la întrebări, ci <strong>face treabă</strong>: citește un email, caută în sistemele firmei, pregătește o ofertă și o pune în CRM. Asta este un <strong>agent AI</strong>.</p>
<h2>Chatbot vs. agent AI</h2>
<ul>
<li><strong>Chatbotul</strong> răspunde la întrebări, de obicei din informații generale.</li>
<li><strong>Agentul AI</strong> are acces controlat la instrumente – email, CRM, fișiere, baze de date – și poate executa pași, cu aprobare umană acolo unde contează.</li>
</ul>
<h2>5 exemple concrete pentru IMM-uri</h2>
<h3>1. Calificarea cererilor de ofertă</h3>
<p>Agentul citește cererile venite pe email sau din formular, extrage datele importante, pune întrebările lipsă și creează oportunitatea în CRM cu un rezumat clar.</p>
<h3>2. Oferte generate în câteva minute</h3>
<p>Pe baza listei de prețuri și a șabloanelor firmei, agentul pregătește oferta. Omul verifică, ajustează și trimite.</p>
<h3>3. Procesarea facturilor de la furnizori</h3>
<p>Datele din PDF-uri sunt extrase automat și pregătite pentru contabilitate, cu semnalarea diferențelor față de comandă.</p>
<h3>4. Asistent intern pentru proceduri</h3>
<p>Angajații noi întreabă agentul „cum se face X la noi?” și primesc răspunsul din procedurile interne, cu link către documentul sursă.</p>
<h3>5. Rapoarte automate</h3>
<p>În fiecare luni, un rezumat cu vânzările, lead-urile pe surse și campaniile – scris în limbaj natural, nu doar tabele.</p>
<h2>Ce trebuie să ai în vedere</h2>
<ul>
<li><strong>Datele:</strong> folosește variante de business ale modelelor AI, unde datele nu sunt folosite pentru antrenare.</li>
<li><strong>Controlul:</strong> acces minim necesar, aprobări pentru acțiunile sensibile, jurnal al acțiunilor.</li>
<li><strong>Calitatea:</strong> începe cu un proces limitat și măsoară rezultatele înainte de a extinde.</li>
<li><strong>Reglementări:</strong> GDPR și Regulamentul european privind AI (AI Act) cer transparență și instruirea oamenilor care folosesc AI.</li>
</ul>
<h2>Cum începi</h2>
<p>Alege un singur proces repetitiv, cu volum mare și reguli clare. Construiește un pilot în câteva săptămâni, măsoară timpul economisit, apoi extinde. Dacă vrei să vezi ce s-ar putea automatiza la tine, <a href="/servicii/agenti-ai-software-personalizat">hai să discutăm</a>.</p>
HTML,
    ],
    [
        'slug' => 'checklist-securitate-cibernetica-firme-mici',
        'title' => 'Checklist de securitate cibernetică pentru firme mici (10 pași)',
        'category' => 'Securitate',
        'tags' => 'securitate cibernetica, ransomware, phishing, backup, nis2',
        'published_at' => '2026-09-08 07:00:00',
        'excerpt' => 'Zece măsuri practice, cu cost mic sau zero, care reduc dramatic riscul de ransomware, phishing și furt de date într-o firmă mică.',
        'faq' => [
            ['q' => 'Antivirusul gratuit din Windows este suficient?', 'a' => 'Pentru o firmă, Microsoft Defender configurat corect este o bază bună, dar recomandăm o soluție administrată central (EDR), plus celelalte măsuri din listă. Antivirusul singur nu oprește phishingul sau parolele furate.'],
        ],
        'body' => <<<'HTML'
<p>Securitatea cibernetică nu înseamnă neapărat bugete mari. Majoritatea incidentelor din firmele mici au cauze simple: parole reutilizate, echipamente neactualizate, un atașament deschis din greșeală, un backup care nu funcționa. Iată <strong>10 pași</strong> pe care îi poți verifica chiar azi.</p>
<h2>Identități și acces</h2>
<ol>
<li><strong>Autentificare în doi pași (2FA)</strong> pe email, conturile bancare, contabilitate și orice acces de la distanță. E cea mai eficientă măsură, la cost zero.</li>
<li><strong>Manager de parole</strong> pentru echipă – fără parole în Excel sau pe post-it.</li>
<li><strong>Conturi separate</strong> pentru fiecare angajat și drepturi de administrator doar pentru cine are nevoie.</li>
</ol>
<h2>Echipamente</h2>
<ol start="4">
<li><strong>Actualizări automate</strong> pentru Windows, macOS, browsere și aplicații. Routerul și imprimantele au și ele firmware care trebuie actualizat.</li>
<li><strong>Protecție endpoint</strong> administrată central pe toate calculatoarele și serverele.</li>
<li><strong>Criptarea laptopurilor</strong> (BitLocker / FileVault) – un laptop pierdut nu mai înseamnă date pierdute.</li>
</ol>
<h2>Date</h2>
<ol start="7">
<li><strong>Backup 3-2-1</strong>, cu o copie imutabilă sau offline, și test de restaurare cel puțin trimestrial.</li>
<li><strong>Fișierele firmei într-un singur loc</strong> (server, OneDrive/SharePoint, Google Drive partajat), nu răspândite pe laptopuri.</li>
</ol>
<h2>Email și oameni</h2>
<ol start="9">
<li><strong>SPF, DKIM și DMARC</strong> configurate pe domeniu – îngreunează falsificarea emailurilor în numele tău.</li>
<li><strong>Instruire scurtă anti-phishing</strong> și o regulă simplă: orice cerere de plată sau schimbare de cont bancar se confirmă telefonic.</li>
</ol>
<h2>Și NIS2?</h2>
<p>Directiva NIS2 impune obligații suplimentare pentru entitățile din sectoarele esențiale și importante, iar clienții mari cer tot mai des aceleași standarde și de la furnizorii lor. Lista de mai sus este un punct de plecare bun în orice caz.</p>
<div class="callout">Vrei să afli unde stai? Facem un <a href="/servicii/securitate-cibernetica">audit de securitate</a> cu preț fix și îți dăm un plan clar, ordonat după impact.</div>
HTML,
    ],
    [
        'slug' => 'seo-mures-agentie-marketing-promovare',
        'title' => 'SEO și mintea umană: de ce ne bazăm pe Google?',
        'category' => 'SEO',
        'tags' => 'seo, psihologie, google, vizibilitate',
        'published_at' => '2022-08-09 10:00:00',
        'excerpt' => 'De ce aproape nimeni nu trece de prima pagină Google și ce înseamnă asta pentru afacerea ta.',
        'faq' => [],
        'body' => <<<'HTML'
<h2>Prima pagină Google este, practic, singura pagină</h2>
<p>Majoritatea oamenilor nu trec niciodată de prima pagină a rezultatelor Google. Nu e întâmplător: creierul nostru tinde să perceapă primele rezultate ca fiind cele mai de încredere și mai relevante. Dacă afacerea ta nu este acolo, riști să rămâi invizibil pentru clienți.</p>
<h2>SEO influențează comportamentul, nu doar algoritmul</h2>
<p><strong>SEO nu este doar o strategie digitală, ci o modalitate de a te afla exact acolo unde oamenii caută soluțiile pe care le oferi</strong>, în momentul în care au nevoie de ele.</p>
<p>Întrebare pentru tine: când ai căutat ultima oară ceva pe Google, ai trecut de prima pagină? Dacă nu, imaginează-ți că nici potențialii tăi clienți nu o fac.</p>
<h2>În 2026: și în răspunsurile AI</h2>
<p>Astăzi, pe lângă rezultatele clasice, Google afișează răspunsuri generate de AI, iar tot mai mulți oameni cer recomandări direct de la ChatGPT, Gemini sau Perplexity. Principiul rămâne același: <strong>cine e văzut primul, e ales primul</strong>. Doar că acum trebuie să fii și sursa pe care AI-ul o citează.</p>
<p>Hai să discutăm cum te putem ajuta să fii primul în mintea și în căutările clienților tăi – vezi <a href="/servicii/seo">serviciile noastre de SEO avansat</a>.</p>
HTML,
    ],
    [
        'slug' => 'wordpress-sau-site-pe-cod-propriu',
        'title' => 'WordPress sau site pe cod propriu: cum alegi pentru firma ta',
        'category' => 'Site-uri web',
        'tags' => 'creare site, wordpress, site custom, cod propriu, magazin online',
        'published_at' => '2026-12-15 07:00:00',
        'excerpt' => 'WordPress nu este „pentru începători”, iar codul propriu nu este „pentru firme mari”. Alegerea ține de ce trebuie să facă site-ul. Un ghid scurt, cu întrebările care contează.',
        'faq' => [
            ['q' => 'Este WordPress mai slab decât un site pe cod propriu?', 'a' => 'Nu. Pentru un site de prezentare sau un magazin obișnuit, un WordPress construit curat este o alegere bună. Devine o problemă când trebuie să facă lucruri pentru care nu a fost gândit, prin multe module legate între ele.'],
            ['q' => 'Pot începe cu WordPress și să trec mai târziu pe cod propriu?', 'a' => 'Da. Conținutul, produsele și conturile clienților se pot prelua, iar adresele paginilor se păstrează sau se redirecționează, ca să nu pierzi ce ai câștigat în Google.'],
            ['q' => 'Care este mai bun pentru SEO?', 'a' => 'Niciunul prin el însuși. Contează viteza, structura, conținutul și datele structurate, iar acestea se pot face bine sau prost în ambele variante.'],
        ],
        'body' => <<<'HTML'
<p>Când o firmă vrea un site, prima întrebare tehnică este aproape mereu aceeași: <strong>WordPress sau ceva făcut la comandă?</strong> Răspunsul nu ține de mărimea firmei și nici de buget în primul rând. Ține de ce trebuie să facă site-ul.</p>
<h2>Ce este fiecare</h2>
<p><strong>WordPress</strong> este un sistem gata făcut, la care adaugi o temă (aspectul) și module (funcțiile). <strong>Un site pe cod propriu</strong> este programat de la zero pentru firma ta: are exact paginile, regulile și panoul de care ai nevoie.</p>
<h2>Când alegi WordPress</h2>
<ul>
<li>Ai nevoie de un site de prezentare, un blog sau un magazin cu produse obișnuite.</li>
<li>Vrei să editezi singur texte, fotografii și pagini.</li>
<li>Funcțiile de care ai nevoie există deja, făcute bine, ca module.</li>
<li>Vrei să lansezi repede.</li>
</ul>
<h2>Când alegi cod propriu</h2>
<ul>
<li>Site-ul trebuie să urmeze un mod de lucru specific: programări cu reguli, abonamente, contracte, configurator de produs.</li>
<li>Ai prețuri sau condiții diferite pe client, comenzi cu aprobare, portal pentru distribuitori.</li>
<li>Site-ul trebuie legat strâns de CRM, de contabilitate sau de alt program al firmei.</li>
<li>Ai deja un WordPress cu multe module și fiecare actualizare strică ceva.</li>
</ul>
<h2>Patru întrebări care decid</h2>
<ol>
<li><strong>Ce face vizitatorul pe site?</strong> Citește și sună, sau configurează, se programează, semnează, plătește?</li>
<li><strong>Ce face echipa ta după aceea?</strong> Dacă cineva copiază de mână datele dintr-un loc în altul, acolo e locul în care un site făcut la comandă își scoate banii.</li>
<li><strong>Câte module ar fi nevoie?</strong> Două, trei module bune sunt în regulă. Cincisprezece, legate între ele, sunt un risc la fiecare actualizare.</li>
<li><strong>Cine îl întreține?</strong> Orice site trebuie actualizat și păzit. WordPress cere actualizări dese; o platformă proprie primește versiuni noi de la cine a construit-o.</li>
</ol>
<h2>Ce spune experiența noastră</h2>
<p>Am construit în ambele feluri. <a href="/proiecte/sc-profil-woocommerce-harta-distribuitori">SCProfil.ro</a> este un magazin WooCommerce, completat cu funcții scrise de noi. <a href="/proiecte/pet-market-magazin-online-pe-platforma-proprie">Pet Market</a> a pornit pe WooCommerce și a fost mutat pe platformă proprie când regulile de vânzare (produse cu rețetă, prețuri, livrare) au devenit greu de ținut în module. <a href="/proiecte/hikevet-platforma-abonamente-clinica-veterinara">HiKeVet</a> a fost gândit de la început pe cod propriu, pentru că abonamentele și contractele semnate digital nu se potriveau în niciun modul.</p>
<div class="callout">Nu ești sigur ce ți se potrivește? Spune-ne ce trebuie să facă site-ul și îți recomandăm o variantă, cu motivele. Vezi <a href="/servicii/site-uri-web">Creare site-uri web</a>.</div>
HTML,
    ],
    [
        'slug' => 'cum-alegi-firma-care-iti-face-site-ul',
        'title' => 'Cum alegi firma care îți face site-ul: 9 întrebări de pus înainte să semnezi',
        'category' => 'Site-uri web',
        'tags' => 'creare site, firma creare site, oferta site, web design',
        'published_at' => '2026-12-12 07:00:00',
        'excerpt' => 'Ofertele pentru un site arată asemănător pe hârtie și foarte diferit după lansare. Nouă întrebări care îți arată din timp cu cine lucrezi.',
        'faq' => [
            ['q' => 'Ce trebuie să primesc la finalul proiectului?', 'a' => 'Toate accesele: domeniu, găzduire, panoul de administrare, conturile de măsurare. Plus o instruire scurtă și, ideal, o documentație de câteva pagini.'],
            ['q' => 'Este normal ca oferta să fie un preț fix?', 'a' => 'Pentru un site cu cerințe clare, da. Pentru o platformă mai mare, este normal ca proiectul să fie împărțit pe etape, fiecare cu preț și livrabile clare.'],
        ],
        'body' => <<<'HTML'
<p>Un site prost ales costă de două ori: o dată când îl plătești și a doua oară când îl refaci. Înainte să semnezi, pune aceste întrebări. Răspunsurile îți spun mai mult decât portofoliul.</p>
<h2>1. Al cui este site-ul la final?</h2>
<p>Domeniul și găzduirea trebuie să fie pe numele firmei tale, iar tu să ai toate accesele. Dacă site-ul rămâne „la agenție”, nu este al tău.</p>
<h2>2. Ce este inclus și ce nu?</h2>
<p>Cere lista în scris: câte pagini, cine scrie textele, cine face fotografiile, câte runde de modificări, ce se întâmplă cu site-ul vechi.</p>
<h2>3. Pe ce este construit și de ce?</h2>
<p>O firmă serioasă îți explică de ce a ales WordPress sau cod propriu pentru cazul tău. „Așa lucrăm noi” nu este un motiv. Am scris separat despre <a href="/blog/wordpress-sau-site-pe-cod-propriu">cum se face alegerea</a>.</p>
<h2>4. Ce se întâmplă cu adresele vechi?</h2>
<p>Dacă ai deja un site, fiecare adresă veche trebuie redirecționată spre cea nouă. Altfel pierzi pozițiile din Google câștigate în ani.</p>
<h2>5. Cum arată pe telefon?</h2>
<p>Cere să vezi site-urile din portofoliu pe telefon, nu în prezentare. Cei mai mulți vizitatori vin de acolo.</p>
<h2>6. Ce face site-ul cu o cerere primită?</h2>
<p>Un email care se pierde printre altele nu este suficient. Cererea ar trebui să ajungă într-un loc în care cineva o urmărește până la răspuns.</p>
<h2>7. Cine îl actualizează după lansare?</h2>
<p>Un site neactualizat devine lent și vulnerabil. Întreabă cine face actualizările și backup-ul, cât de des și ce se întâmplă dacă ceva se strică.</p>
<h2>8. Cum știu dacă site-ul aduce clienți?</h2>
<p>Măsurarea cererilor și a apelurilor trebuie pusă de la început, cu acordul vizitatorului pentru cookie-uri.</p>
<h2>9. Pot vorbi cu un client al vostru?</h2>
<p>Studiile de caz arată ce s-a construit. O discuție cu un client arată cum a fost colaborarea.</p>
<div class="callout">La VITIM răspundem în scris la toate cele nouă, înainte de ofertă. Vezi <a href="/proiecte">proiectele</a> și pagina <a href="/servicii/site-uri-web">Creare site-uri web</a>.</div>
HTML,
    ],
    [
        'slug' => 'geo-cum-ajunge-firma-ta-in-raspunsurile-asistentilor-ai',
        'title' => 'GEO: cum ajunge firma ta în răspunsurile asistenților AI',
        'category' => 'SEO',
        'tags' => 'geo, seo, asistenti ai, llms.txt, date structurate',
        'published_at' => '2026-12-09 07:00:00',
        'excerpt' => 'Tot mai mulți oameni întreabă un asistent AI „ce firmă îmi recomanzi pentru…”. Ce poți face ca răspunsul să găsească informații corecte despre firma ta, fără promisiuni imposibile.',
        'faq' => [
            ['q' => 'Ce înseamnă GEO?', 'a' => 'Optimizarea pentru motoarele generative: pregătirea site-ului astfel încât asistenții AI să găsească și să înțeleagă corect informațiile despre firmă atunci când răspund la o întrebare.'],
            ['q' => 'Poate cineva garanta că un asistent AI îmi recomandă firma?', 'a' => 'Nu. Nimeni nu controlează răspunsurile asistenților. Se poate însă avea grijă ca informațiile despre firmă să fie clare, complete și ușor de citit de ei.'],
            ['q' => 'GEO înlocuiește SEO?', 'a' => 'Nu. Se sprijină pe același fundament: un site rapid, bine structurat, cu conținut util. GEO adaugă câteva lucruri în plus, cum ar fi rezumatul firmei și datele structurate complete.'],
        ],
        'body' => <<<'HTML'
<p>O parte din căutări nu mai trec prin lista clasică de rezultate. Omul întreabă direct un asistent AI și primește un răspuns, uneori cu două, trei firme numite. Pregătirea site-ului pentru aceste răspunsuri se numește <strong>GEO</strong> (optimizare pentru motoarele generative).</p>
<p>Un lucru de spus de la început: <strong>nimeni nu poate garanta că un asistent AI îți va recomanda firma</strong>. Ce se poate face este ca, atunci când asistentul caută, să găsească informații clare și corecte despre tine.</p>
<h2>1. Nu le bloca accesul</h2>
<p>Fișierul robots.txt al site-ului poate bloca, uneori din greșeală, roboții asistenților AI. Dacă nu pot citi site-ul, nu au de unde să te cunoască.</p>
<h2>2. Spune clar cine ești și ce faci</h2>
<p>Pe prima pagină și pe pagina „Despre noi”, în text simplu: ce face firma, pentru cine, unde și cum poate fi contactată. Fără sloganuri în loc de informații.</p>
<h2>3. Completează datele structurate</h2>
<p>Datele structurate sunt informații scrise în pagină într-un format pe care roboții îl citesc fără să ghicească: numele firmei, adresa, telefonul, programul, zona deservită, serviciile și profilurile oficiale.</p>
<h2>4. Răspunde la întrebări reale</h2>
<p>Asistenții răspund la întrebări. Paginile care conțin întrebările clienților și răspunsuri scurte, corecte, sunt cele mai ușor de folosit de ei. O secțiune de întrebări frecvente pe fiecare pagină de serviciu ajută.</p>
<h2>5. Adaugă un rezumat pentru asistenți (llms.txt)</h2>
<p>Este un fișier text simplu, la rădăcina site-ului, care rezumă firma, serviciile și paginile importante. Nu este un standard oficial, dar este ușor de citit de asistenți.</p>
<h2>6. Fii același peste tot</h2>
<p>Numele, adresa și telefonul firmei ar trebui să fie identice pe site, în profilul Google al firmei și în directoarele în care apari. Informațiile care se contrazic scad încrederea.</p>
<h2>7. Arată dovezi</h2>
<p>Studii de caz cu nume reale, proiecte care pot fi verificate, recenzii adevărate. Fără cifre inventate: se verifică ușor și strică mai mult decât ajută.</p>
<h2>Cum verifici unde ești</h2>
<p>În raportul fiecărui site administrat de noi există un scor de vizibilitate în asistenții AI, care verifică punctele de mai sus și arată ce lipsește. Vezi <a href="/vitim-ai">VITIM AI</a> și serviciul de <a href="/servicii/seo">SEO</a>.</p>
<div class="callout">Vrei să știi cum arată site-ul tău pentru un asistent AI? Scrie-ne și îți trimitem verificarea.</div>
HTML,
    ],
];
