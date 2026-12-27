# VITIM AI Cloud — versiuni

## 0.40.0 — întărire de securitate

- **Autentificare:** după mai multe parole greșite pe același cont, contul se blochează temporar, indiferent de pe ce dispozitiv vin încercările.
- **Parolă resetată:** sesiunile deschise cu parola veche, pe orice dispozitiv, se închid automat.
- Paginile cu datele firmei nu mai rămân în memoria browserului după ce ieși din cont.

**Actualizare:**
- **Sistem (Admin):** casetă nouă „Securitate”, cu verificările instalării: mesaje de eroare detaliate oprite, HTTPS, cookie de sesiune sigur, sesiuni criptate, token de instalare scos, autentificare în doi pași la toată echipa, fișierul de verificare șters. La fiecare rând nerezolvat scrie ce e de făcut.
- Antete de securitate pe toate răspunsurile platformei (fără încadrare pe alte site-uri, HTTPS obligatoriu la vizitele următoare).
- Resetarea parolei se înregistrează în jurnalul de audit.
- Comenzile către site-uri nu mai urmează redirecturi.
- Framework-ul și bibliotecile sunt actualizate la versiunile cu reparațiile de securitate publicate.

## 0.39.0 — legătura cu fiecare site, la vedere

- Fără schimbări vizibile pentru clienți în această versiune.

**Actualizare:**
- **Site-uri (Admin):** casetă nouă „Legătura cu site-urile”, cu numărul de site-uri în fiecare stare: primește remedieri, conector vechi, remedieri oprite pe site, doar semnal, neconectat, altă adresă, fără semnal. În listă, fiecare site are starea și versiunea conectorului lui. Este lista de urmărit cât se instalează conectorul pe site-urile construite pe cod propriu.
- **Fișa site-ului:** caseta „Legătura cu site-ul” spune într-un rând ce lipsește. Pe site-urile pe cod propriu apare doar „Verifică legătura cu site-ul”; butoanele de backup și de actualizare a pluginurilor rămân doar pe WordPress, unde au sens.
- **Conectorul Laravel se descarcă din panou**, împreună cu pașii de instalare: din lista de site-uri, din fișa site-ului și de lângă codul de conectare.
- **Monitorizare:** alertă nouă „conector vechi” pentru site-urile pe cod propriu, ca la pluginul WordPress.
- Semnalul orar aliniază platforma site-ului din panou cu cea raportată de site (un site WordPress refăcut pe cod propriu trece singur pe „cod propriu” la primul semnal al conectorului).
- În Lucrări VITIM, remedierea titlurilor se numește „Completează titlurile paginilor” (se potrivește și site-urilor pe cod propriu).

## 0.38.0 — specialistul SEO lucrează și pe site-urile construite pe cod propriu

- Până acum, reparațiile automate de SEO mergeau doar pe WordPress. De acum merg și pe site-urile construite de VITIM pe cod propriu: titluri și descrieri lipsă, adresa canonică, etichetele pentru distribuire, limba paginii, afișarea pe telefon, textul alternativ al imaginilor, datele structurate ale firmei și rezumatul pentru asistenții AI.
- Se completează doar ce lipsește: ce a fost scris deja pe site nu se înlocuiește. Fiecare reparație apare în **Lucrări VITIM**.
- Pilotul automat SEO, o dată pe săptămână, funcționează la fel și pe aceste site-uri.

**Actualizare:**
- **Conectorul Laravel 2.0.0** (`connectors/laravel/Vitim.php`, tot un singur fișier) este acum în două sensuri: site-ul primește comenzi semnate de panou la `/vitim/command`. Față de 1.0.0 se adaugă două rânduri la instalare (`Vitim::routes()` în `routes/web.php` și middleware-ul în `bootstrap/app.php`); pașii sunt în README.
- Panoul poate porni pe aceste site-uri doar șapte remedieri (`title`, `meta`, `lang`, `viewport`, `alt`, `schema`, `llms`). Ce ține de server (robots.txt, sitemap, HTTPS, antete, compresie) rămâne cu pașii din ghid. Actualizările automate de pluginuri rămân doar pe WordPress.
- Comenzile folosesc aceeași semnătură ca pluginul WordPress, sunt valabile 5 minute și se acceptă o singură dată. Site-ul poate opri remedierile de la distanță din configurarea lui.
- Niciun site nu are încă conectorul instalat: trebuie pus pe fiecare, prin actualizarea lui.

## 0.37.0 — agentul de clasament în Google și consilierul legal

- **Clasament Google** (pagină nouă, din raportul fiecărui site): căutările pe care apare site-ul în Google, poziția medie, clicurile și afișările din ultimele 7 zile, cu schimbarea față de săptămâna dinainte. Vezi separat ce a urcat, ce a coborât și căutările noi, plus evoluția clicurilor în timp.
- Cifrele vin din Google Search Console și sunt cele raportate de Google, cu o întârziere de aproximativ 3 zile. Agentul le citește zilnic, singur.
- În **Birou** apar două birouri noi: **Analistul de clasament** și **Consilierul legal**. Consilierul legal arată câte puncte legale are site-ul de rezolvat (politici, cookie-uri, ANPC și SOL, datele firmei, acordul din formulare), din auditul zilnic.

**Actualizare:**
- Clasamentul folosește contul de serviciu Google deja încărcat pentru Drive (Admin → Agent AI). În proiectul Google trebuie pornit „Google Search Console API”, iar adresa contului se adaugă ca utilizator „Restricționat” la proprietatea fiecărui site, în Search Console → Setări → Utilizatori și permisiuni. Pașii apar și în pagina de clasament a site-ului, doar pentru echipa VITIM.
- Agentul potrivește singur domeniul cu proprietatea (de domeniu sau cu prefix https/http, cu sau fără www). Dacă proprietatea are altă adresă, se scrie de mână în aceeași pagină. Butonul **Verifică acum** citește pe loc.
- Comanda `php artisan vitim:rankings` rulează din cronul existent, câteva site-uri la 10 minute, fiecare o dată pe zi. Se păstrează primele 100 de căutări pe fereastră, 120 de zile; totalurile, 400 de zile.
- Consilierul legal doar raportează deocamdată; nu modifică site-ul.

## 0.36.2 — butoanele de pe site nu mai acoperă meniul

- **Asistentul și iconița de cookie-uri își aleg singure locul.** Dacă site-ul are o bară fixă jos (meniu pe telefon, „Sună”, coș) sau alt buton plutitor, butoanele urcă deasupra lor, în loc să le acopere. Dacă ajung pe aceeași parte, se așază unul peste altul, nu suprapuse.
- **Când vizitatorul deschide meniul site-ului** sau o fereastră pe tot ecranul, butoanele se retrag și revin la închidere.
- Pe telefon, cu chatul deschis, iconița de cookie-uri nu mai stă peste conversație.

**Actualizare:**
- Nu trebuie schimbat nimic în site-uri: codul de instalare rămâne același, iar noua așezare se aplică după actualizarea panoului (browserele pot păstra varianta veche a scriptului câteva ore).

## 0.36.1 — biroul și raportul site-ului, pe înțelesul clientului

- În **Birou**, ce ține de echipa VITIM (site, SEO, securitate, actualizări, backup) apare ca „în grija echipei VITIM”, cu mesajul că nu ai nimic de făcut. Rămâne „te așteaptă” doar ce poți rezolva chiar tu: un vizitator care vrea un om, postări de aprobat, o voce de generat.
- În **raportul site-ului**, lista „De îmbunătățit” se numește acum „În lucru la echipa VITIM”, fără etichete de alarmă. Punctele rămân vizibile și trec la „Rezolvate” când sunt reparate.

**Actualizare:**
- Echipa VITIM vede în continuare starea brută (probleme, critic, actualizări disponibile) când deschide biroul sau raportul unui client, și în Admin → Birou și Monitorizare. Doar prezentarea pentru client s-a schimbat; nimic nu este ascuns.

## 0.36.0 — cererile din formularele site-urilor ajung în panou

- Site-urile făcute de VITIM (nu doar cele WordPress) pot trimite în panou cererile din formularele lor de contact, ofertă sau programare. Fiecare cerere apare la **Lead-uri**, cu omul adăugat la **Contacte**; acordul pentru noutăți se înregistrează doar dacă a fost bifat în formular.

**Actualizare:**
- Punct nou pentru conectori: `POST /connector/v1/lead` (semnat ca restul), cu protecție la retrimitere.
- **Conector pentru site-uri Laravel** (`connectors/laravel/Vitim.php`, un singur fișier): asistentul de chat și vizitatorii „acum pe site”, semnalul orar pentru monitorizare, cererile din formulare și lucrările în jurnal. Pașii de instalare sunt în README-ul de lângă el.

## 0.35.1 — mai multe materiale în editorul video

- În editorul video poți alege pentru fiecare scenă dintre ultimele 24 de materiale ale firmei (înainte erau 8).

## 0.35.0 — materiale din Google Drive, cu clipuri video

- În **Social media → Materiale** poți lega **folderul de Google Drive al firmei**. Pui acolo fotografiile și clipurile video, partajezi folderul cu adresa afișată în pagină și lipești linkul. Folderul rămâne privat.
- Agentul aduce fotografiile și clipurile din folder și din subfolderele lui (de exemplu câte unul pe lucrare). Numele subfolderului și al fișierului îl ajută să aleagă materialul potrivit fiecărei postări.
- **Clipurile video** se pot folosi în editorul video: fiecare scenă poate avea o fotografie sau un clip, cu textul peste el. Sunetul clipului nu se folosește; vocea și muzica vin din panoul de sunet.
- Agentul recitește folderul singur înainte de planul săptămânii.

**Actualizare:**
- **Agent AI (Admin) → Google Drive:** cheia contului de serviciu Google (fișier JSON), doar super admin, cu parola contului. Se salvează criptat; accesul este doar de citire. Firmele își partajează folderul cu adresa acelui cont.
- Limite: fotografii până la 8 MB, clipuri MP4 / MOV / WebM până la 80 MB, cel mult 20 de clipuri și 150 de materiale pe firmă.

## 0.34.0 — agentul audio: voce în română, muzică și efecte

- Fiecare postare are acum **textul vocii**: ce se aude în video. Agentul de social media îl scrie odată cu planul, cu numerele în litere, ca să fie citite corect.
- **Seniorul audio** citește textul cu o voce în limba română și pune înregistrarea peste video. O asculți înainte, o poți genera din nou după ce corectezi textul și îți alegi vocea din setări.
- **Muzică de fundal:** trei variante compuse pe loc de editor (calmă, luminoasă, ritmată), fără drepturi de autor ale altcuiva, sau un fișier al tău. Muzica stă mai încet cât vorbește vocea și se stinge la final.
- **Efect sonor** la schimbarea scenei, volume separate pentru voce și muzică și opțiunea ca video-ul să dureze exact cât vocea.
- Seniorul audio are biroul lui în pagina **Birou**.

**Actualizare:**
- **Agent AI (Admin) → Vocea:** cheia serviciului de voce (ElevenLabs) și ID-ul vocii implicite, doar super admin, cu parola contului. Cheia se salvează criptat. Fără cheie, muzica și efectele merg, vocea nu.
- Plafon de 40.000 de caractere de voce pe lună pentru fiecare firmă (se poate schimba pe abonament, la `voice_chars_per_month`). Un text de voce are cel mult 1.200 de caractere.

## 0.33.0 — plan de birou, editor foto și editor video

- **Birou:** deasupra listei apare planul biroului, văzut de sus: câte o cameră pe zonă și câte o masă pe agent. Culoarea agentului arată starea (lucrează, te așteaptă, are o problemă, în așteptare, oprit), iar un click pe masă te duce unde rezolvi.
- **Editor foto** (în pagina fiecărei postări): tragi de fotografie ca să o încadrezi, alegi formatul (portret, pătrat, vertical, orizontal), mărirea, poziția și mărimea textului, umbra de sub text, luminozitatea, contrastul, saturația și culoarea. Opțiunea „Întreagă, pe fundal” păstrează toată fotografia, potrivită pentru capturi de site.
- **Editor video:** fiecare scenă are textul, fotografia și durata ei. Alegi formatul (9:16, 1:1, 4:5, 16:9), tranziția între scene (topire, glisare, apropiere, tăietură), mișcarea fotografiei și poți adăuga muzică dintr-un fișier al tău. Video-ul se descarcă gata de urcat.
- Aranjamentul fiecărei postări se păstrează la salvare.

**Actualizare:**
- Editoarele lucrează în browser; pe server nu se procesează imagini sau video. Formatul video (MP4 sau WebM) depinde de browserul folosit.

## 0.32.1 — fotografii mai potrivite din site

- Agentul de social media ia din site doar fotografiile din conținut și le reține descrierea, ca să aleagă mai bine fotografia fiecărei postări. Cartonașele de text generate pentru distribuire nu mai sunt luate drept fotografii.

## 0.32.0 — biroul cu agenți

- Pagină nouă: **Birou**. Fiecare agent al platformei are biroul lui și răspunde de un singur lucru: asistentul de pe site, documentaristul (citește site-ul), specialistul SEO, paznicul (securitate și actualizări), arhivarul (backup), agentul de social media și curierul (campanii și mesaje automate).
- La fiecare vezi pe loc starea: lucrează, te așteaptă pe tine, are o problemă, e în așteptare sau e oprit, cu un rând despre ce face acum și un buton spre locul unde rezolvi.

**Actualizare:**
- **Birou (Admin):** aceiași agenți, văzuți peste toți clienții, cu firmele la care fiecare are o problemă sau așteaptă un om, plus biroul agentului de monitorizare. Din fiecare firmă ajungi direct în biroul ei.
- Stările se calculează din datele existente ale panoului; pagina nu pornește și nu oprește nimic.

## 0.31.0 — agentul de social media cercetează firma

- **Materiale și cercetare** (în Social media): agentul strânge singur fotografiile firmei din site și din pagina ei de Facebook / Instagram; poți încărca și fotografii de pe dispozitiv.
- **Pagina de Facebook și contul de Instagram** se conectează cu un cod de acces al paginii, prin interfața oficială Meta. Agentul citește postările deja publicate, pozele lor și numărul de reacții, ca să învețe stilul firmei și temele care au mers. Nu publică și nu trimite mesaje. Codul se păstrează criptat.
- La scrierea planului, agentul ține cont de postările vechi și **alege pentru fiecare postare o fotografie potrivită** din materialele firmei. O poți schimba din pagina postării.
- Atelierul de imagine și video pornește direct de la fotografia aleasă și de la celelalte materiale ale firmei.
- Înainte de planul automat de duminică, agentul recitește pagina de Meta și fotografiile din site.

**Actualizare:**
- Fotografiile se descarcă o singură dată și se țin în platformă (cel mult 150 pe firmă, minimum 500 px, JPG / PNG / WebP). Din site se iau doar de pe domeniul site-ului; din Meta doar de pe gazdele Meta.
- Codul de acces al paginii îl creează un administrator al paginii, dintr-o aplicație Meta. Fără el, cercetarea se face doar din site și din încărcări. Clipurile video de pe Meta nu se descarcă (doar imaginea lor de copertă).

## 0.30.0 — agent de social media

- Secțiune nouă: **Social media**. Agentul scrie planul săptămânii, câte o postare pe zi: textul pentru Facebook și Instagram, hashtagurile, ideea de fotografie și scenariul unui video scurt pentru TikTok sau Reels.
- Scrie doar din datele firmei: profilul public, informațiile date asistentului de pe site și paginile citite din site. Nu inventează prețuri, reduceri sau rezultate.
- Fiecare postare este o ciornă: o citești, o corectezi, îi ceri agentului altă variantă („mai scurt”, „despre livrare”) și o aprobi. Publicarea o faci din contul firmei; butonul **Copiază textul** îți dă textul gata de lipit.
- **Atelier de imagine și video:** alegi fotografii reale ale firmei, iar atelierul pune titlul peste fotografie, în culoarea firmei, și montează un video vertical din scenele postării. Descarci imaginea (portret, pătrat sau story) și video-ul. Fotografiile rămân pe dispozitivul tău.
- Opțional, agentul scrie singur planul săptămânii următoare în fiecare duminică și îți trimite dimineața, pe email, postarea zilei.
- Alegi rețelele, zilele cu postare, tonul, temele dorite și ce trebuie evitat.

**Actualizare:**
- Scrierea planului folosește modelul AI al platformei și intră în plafonul lunar de cost al firmei (un apel pe săptămână, plus rescrierile cerute). Fără cheie AI, secțiunea rămâne pentru postări scrise de om.
- Publicarea automată pe Facebook, Instagram și TikTok nu este inclusă: are nevoie de aplicații aprobate de Meta și TikTok.
- Comanda `php artisan vitim:social` rulează la oră din cronul existent.

## 0.29.0 — actualizări automate ale pluginurilor

- Pentru site-urile WordPress administrate de VITIM, pluginurile se pot actualiza automat o dată pe săptămână, noaptea. Înainte se face backup, iar după actualizare verificăm că site-ul se deschide. Fără un backup reușit nu se actualizează nimic.

**Actualizare:**
- **Fișa site-ului (Admin):** caseta nouă **Actualizări automate**, cu comutator, rezultatul ultimei rulări și butonul **Actualizează acum**. Implicit oprite: le pornești pe fiecare site sau pe toate, din **Monitorizare → Pornește la toate** (doar super admin).
- Rulează între 1 și 5 noaptea (ora României), un site la 10 minute, fiecare o dată pe săptămână. Pașii: verificare că site-ul se deschide, backup, actualizarea pluginurilor, verificare din nou, scanare.
- Dacă site-ul nu se mai deschide după actualizare, apare ca problemă critică în Monitorizare și pleacă alerta imediată. Restaurarea backup-ului nu este automată.
- Tema și nucleul WordPress rămân pe buton. Comanda: `php artisan vitim:maintain` (cronul rămâne același).

## 0.28.0 — agent de monitorizare

- Echipa VITIM este anunțată automat când un site nu mai raportează, un backup eșuează, HTTPS-ul nu mai funcționează sau un certificat este pe cale să expire, ca să intervenim înainte să observați problema.

**Actualizare:**
- **Monitorizare (Admin):** pagină nouă cu tot ce cere atenție la toți clienții, grupat pe client: site-uri al căror conector nu mai raportează, probleme critice din audit, backup-uri, certificate, abonamente de probă expirate sau pe terminate, site-uri pe care agentul nu le-a putut citi, remedieri eșuate, pluginuri vechi, conversații care așteaptă un om de peste 2 ore, conturi de trimitere cu erori.
- **Rezumat pe email în fiecare dimineață** (implicit la 7, ora României) către conturile echipei VITIM, plus adrese în plus din setări. Include scorurile care au scăzut cu cel puțin 10 puncte față de rezumatul anterior. În zilele fără probleme nu pleacă nimic (se poate schimba).
- **Alertă imediată** pentru problemele critice noi, verificate la 15 minute; fiecare problemă anunță o singură dată și din nou doar dacă reapare după ce a fost rezolvată.
- Butonul **Trimite rezumatul acum** și comanda `php artisan vitim:monitor --acum`. Cronul rămâne același.

## 0.27.1 — abonamente: proba expirată nu mai oprește chatul pe ascuns

- Pe pagina agentului apare clar când asistentul nu e afișat pe site pentru că abonamentul nu e activ.

**Actualizare:**
- **Fișa clientului:** caseta nouă **Abonament**, cu planul și starea (activ, probă, plată întârziată, suspendat, anulat).
- **Prezentare (Admin):** avertisment când firmele au perioada de probă expirată (agentul și chatul se opresc) sau pe cale să expire, cu butonul **Activează toate** (doar super admin).
- **Agent AI (Admin):** pe fiecare site apare „abonament inactiv: chat oprit” când e cazul.

## 0.27.0 — vizibilitate în asistenții AI

- Scor nou în raportul site-ului: **Vizibilitate AI**. Verificăm ce ajută ca firma să fie găsită și recomandată de asistenți precum ChatGPT, Perplexity, Gemini sau Copilot:
  - dacă robots.txt îi blochează;
  - dacă există un rezumat al firmei pentru ei (llms.txt);
  - dacă datele structurate sunt complete (telefon, adresă, zonă deservită, descriere, profiluri oficiale);
  - dacă există paginile „Întrebări frecvente” și „Despre noi”.
- Fiecare problemă are pașii din „Cum rezolvi”.
- În **Setări** există secțiunea nouă **Profil public (Google și asistenții AI)**: ce face firma, zona deservită, programul, contactul public și profilurile oficiale (Facebook, Google Business Profile). Din aceste date se completează datele structurate ale site-ului și rezumatul pentru asistenții AI.
- Pe site-urile WordPress cu pluginul VITIM 1.7.0, rezumatul llms.txt și datele structurate complete se adaugă automat, prin pilotul SEO săptămânal sau la buton. Recomandarea de către asistenții AI nu se poate garanta; aceste date doar îi ajută să găsească informații clare și corecte despre firmă.

**Actualizare:**
- **Panou:** migrare nouă (`organizations.public_profile`) și categoria de audit `ai`, cu codurile `ai.bots_blocked`, `ai.llms_missing`, `ai.schema_incomplete`, `ai.faq_missing` și `ai.about_missing`.
- **Plugin 1.7.0:** remedierea `seo_fix:llms` (llms.txt generat din profilul public, din pagini și din produse; nu înlocuiește un llms.txt existent), plus datele structurate extinse (`description`, `areaServed`, `priceRange`, `sameAs`). Remedierea llms cere pluginul 1.7.0; pe pluginurile mai vechi rămâne doar ghidul.

## 0.26.1 — exemple potrivite fiecărei firme

- În pagina agentului, exemplul de la „Informații despre firmă” ține acum de domeniul agentului (service auto, clinică, magazin online sau general). Până acum, toți clienții vedeau același exemplu, cu prețuri de cabane.

## 0.26.0 — pilot automat SEO

- Pe site-urile WordPress cu pluginul VITIM, problemele SEO obișnuite se rezolvă singure, o dată pe săptămână. Pilotul automat reface:
  - descrierile paginilor, canonical și Open Graph;
  - titlurile;
  - sitemap-ul;
  - limba paginii și viewport-ul pentru telefon;
  - textul alternativ al imaginilor;
  - datele structurate ale firmei.
- După reparare, auditul se reface imediat. Fiecare remediere apare în **Lucrări VITIM**, la SEO.
- Raportul site-ului arată că pilotul automat e pornit și când a verificat ultima dată.
- Auditul SEO, de securitate și legal rulează în continuare zilnic, pe toate site-urile.

**Actualizare:** migrare nouă (`sites.seo_autopilot`, pornit implicit, și `sites.seo_autopilot_at`). Pilotul rulează din `vitim:audit`, cel mult o dată la 7 zile pe site, doar pe WordPress cu pluginul 1.4.0+, conectat și cu remedierile de la distanță permise. Remedierile care schimbă comportamentul întregului site (HTTPS, www, robots.txt, indexare, antete de securitate, compresie) rămân pe buton. În pagina site-ului din Admin există comutatorul pilotului și butonul „Rulează pilotul acum”.

## 0.25.1 — citirea site-urilor WooCommerce

- Agentul citește acum corect și site-urile de magazin (WooCommerce). Până acum, unele dintre ele apăreau greșit ca „nu s-a putut citi”.
- O citire eșuată se reîncearcă singură după câteva ore. O poți porni și imediat, cu „Citește site-ul acum”.

**Actualizare:** regulile din robots.txt cu `*` (de exemplu `Disallow: /*?add-to-cart=`, standard în WooCommerce) erau interpretate ca „interzis tot site-ul”. Acum se aplică după standard: `*`, `$`, `Allow`, regula cea mai lungă câștigă.

## 0.25.0 — cine e pe site acum și notificări la mesaje

- În meniul din stânga vezi permanent **câți vizitatori sunt acum pe site**. Pe pagina Prezentare, caseta **Acum pe site** arată și paginile pe care se află.
- Când un vizitator scrie în chat, panoul deschis **sună**, afișează mesajul în colțul ecranului și pune un număr lângă „Conversații”. Un click pe mesaj deschide conversația.
- Opțional, **notificări pe desktop**: apar și când panoul e într-o filă din spate. Le activezi din butonul din meniu.
- Sunetul se pornește și se oprește din butonul **Sunet la mesaje noi**. Browserul permite sunetul după primul click în panou.
- Vizitatorii sunt numărați anonim: fără cookie-uri, fără IP, doar adresa paginii, fără parametri.

**Actualizare:** migrare nouă (tabelul `site_visitors`), endpointul widgetului `POST /widget/v1/presence` și ruta din panou `/app/{firma}/acum`. Widgetul (`loader.js`) trimite un semn la 30 de secunde cât fila e vizibilă. Se dezactivează pe un site cu `data-presence="0"` pe scriptul widgetului.

## 0.24.0 — agentul învață din site

- Agentul citește singur paginile publice ale site-ului (servicii, produse, prețuri, condiții) și caută în ele când un client întreabă. Răspunde cu informația găsită și cu linkul paginii.
- Prima citire pornește automat, iar site-ul se recitește în fiecare săptămână. Poți porni o citire oricând, din pagina agentului.
- Pagina nouă **Ce știe din site** (din pagina agentului):
  - arată paginile citite și prețurile produselor;
  - are un test „Întreabă ca un client”, care arată ce găsește agentul pentru o întrebare;
  - îți permite să scoți paginile pe care nu vrei să le folosească.
- „Informații despre firmă” au în continuare prioritate față de site. Acolo completezi ce nu scrie pe site.
- Funcționează și fără AI: agentul gratuit caută și el pe site când nu găsește răspunsul în informațiile firmei.

**Actualizare:** migrare nouă (tabelul `site_pages` și coloanele `learn_*` pe `sites`) și comanda `vitim:learn`, pornită automat din cron la fiecare minut. Citirea respectă robots.txt, rămâne pe domeniul site-ului (doar adrese publice) și citește cel mult 300 de pagini, câte 25 pe minut.

## 0.23.0 — reluare campanie

- O campanie trimisă sau anulată se poate relua cu butonul **Reluare**. Alegi cui pleacă din nou:
  - toată audiența;
  - doar cei care nu au deschis emailul;
  - doar cei la care trimiterea a eșuat;
  - doar cei care nu au primit-o (contacte noi sau care nu aveau acord atunci).
- Reluarea se pregătește ca o campanie nouă, cu același mesaj și același public. Poți schimba subiectul sau textul, îți trimiți un test și o aprobi ca de obicei. Cine s-a dezabonat între timp nu o primește.

## 0.22.0 — contacte selectate deodată

- În **Contacte** poți bifa mai multe contacte sau pe toate (inclusiv toate rezultatele unei căutări) și le adaugi dintr-o dată într-o listă existentă sau într-o listă nouă.
- Tot de acolo poți înregistra acordul de marketing (email, SMS, WhatsApp) pentru toate contactele bifate, o singură dată, cu sursa acordului. Nu mai trebuie completat la fiecare contact. Cine a refuzat sau s-a dezabonat rămâne fără acord.
- Tabelul de contacte arată pe ce canale are fiecare contact acord de marketing, iar fișa contactului arată sursa acordului în istoric.

## 0.21.1 — emailul de test al campaniilor

- Emailul de test nu mai pune numele tău în salut. {{prenume}} se completează cu prenumele contactului care are adresa de test, dacă există în contacte, altfel cu exemplul „Maria”, ca în previzualizare. În campania reală, fiecare destinatar își vede propriul prenume.

## 0.21.0 — asistentul AI, mai clar în setări

- În setările agentului, modurile de răspuns se numesc acum simplu: „Automat”, „Doar din informațiile firmei” și „Doar AI”. Ecranul arată și când răspunsurile AI sunt oprite pe site-ul tău.

**Actualizare:** pagina nouă **Agent AI** (doar super admin):
- cheia AI se salvează din panou, criptat, cu parola reconfirmată, și nu se mai afișează niciodată întreagă;
- butonul „Testează cheia” explică ce nu merge: cheie greșită, fără credit, model indisponibil sau rețea;
- pe fiecare site există comutatoarele „Răspunsuri AI” și „Chat pe site”, plus pornire și oprire pe toate site-urile.

Cheia din panou are prioritate față de `ANTHROPIC_API_KEY` din `.env`. Migrare: coloana `sites.ai_enabled`, implicit pornit.

## 0.20.0 — panou mai clar și mai ușor de citit

- **Aspect nou al panoului**: litere mai clare, aceeași culoare a mărcii peste tot, cifre aliniate în tabele și în cifrele principale, rândurile tabelelor se evidențiază când treci cu mouse-ul.
- **Butoane și câmpuri mai prietenoase**: reacționează la apăsare, arată clar unde ești cu tastatura, iar meniul din stânga marchează pagina deschisă.

**Actualizare:** fonturile Geist sunt acum în `public/fonts` (până acum panoul folosea fontul sistemului).

## 0.19.0 — noutățile VITIM, direct în panoul tău

- **„Noutăți VITIM”** în meniul panoului: toate anunțurile noastre despre platformă, într-un singur loc, ca să le găsești oricând.
- **Ce am făcut pentru firma ta**: emailurile noastre includ acum lucrările făcute pe site-urile tale de la ultimul mesaj (securitate, actualizări, SEO, backup).
- **Rezumatul lunar**: la începutul fiecărei luni primești pe scurt ce a făcut VITIM AI pentru firma ta (conversații pe site, cereri noi, abonați noi, mesaje trimise), lucrările noastre și linkul spre raportul lunar.
- Nu mai vrei aceste emailuri? Fiecare are un link de dezabonare; emailurile importante despre cont continuă.

**Actualizare:** în Admin → „Noutăți către clienți”: anunțuri cu previzualizare pe orice client, test, programare, public pe servicii și roluri, livrări și deschideri; bifele „Trimite automat noutățile fiecărei versiuni” (ciorna din CHANGELOG, trimisă a doua zi la 10:00) și „Rezumatul lunar automat”. Trimiterea folosește emailul platformei (MAIL_* din .env), câte 40 de emailuri la 5 minute. Rândurile „**Actualizare:**” din CHANGELOG nu ajung la clienți.

## 0.18.0 — cookie-uri pe site-urile clienților (plugin 1.6.0)

- **Meniu nou „Cookie-uri”** în panoul firmei: bannerul de consimțământ pentru fiecare site, conform Legii 506/2004 și GDPR. Se activează dintr-o bifă.
- **Bannerul**: bandă jos sau casetă în colț, în culorile firmei, cu „Accept toate”, „Refuz toate” și „Setări” la fel de vizibile. În setări, vizitatorul alege pe categorii (strict necesare, preferințe, statistici, marketing) și vede fiecare cookie: serviciu, furnizor, durată, scop. Un buton mic 🍪 și orice link `#vitim-cookies` redeschid setările.
- **Lista cookie-urilor se face singură**: cookie-urile VITIM (chat, formulare, recunoașterea abonaților), WordPress și WooCommerce, plus serviciile bifate de firmă (Google Analytics, Google Ads, Meta Pixel, TikTok, LinkedIn, Hotjar, Clarity, YouTube, Google Maps, reCAPTCHA) sau adăugate de mână.
- **Nimic nu pornește fără acord**: Google Consent Mode v2 (pluginul îl pune singur în `<head>`), scripturile și iframe-urile marcate `data-vitim-consent` așteaptă alegerea, iar la retragerea acordului cookie-urile categoriei se șterg.
- **Registrul consimțămintelor**: fiecare alegere se păstrează ca dovadă (când, ce, pe ce pagină, pentru ce versiune a politicii; IP-ul doar criptografic), cu statistici și export CSV pentru un control. „Întreabă din nou toți vizitatorii” după ce adaugi un serviciu nou.
- **Politica de cookie-uri** completată automat: `[vitim_cookies]` în WordPress sau `<div data-vitim-cookie-policy></div>` pe orice site.
- Marketingul VITIM respectă alegerea: recunoașterea abonaților (cookie-ul `vitim_ct`) și urmărirea produselor văzute / coșului în magazin doar cu acord de marketing; formularele de abonare apar după ce vizitatorul a ales.

**Actualizare:** pluginul VITIM Connector 1.6.0 pe site-urile WordPress (se oferă automat în Module).

## 0.17.0 — marketing complet: automatizări, editor vizual, formulare, magazin, analiză (plugin 1.5.0)

Tot ce trebuie ca o firmă să-și facă singură marketingul, ca în Klaviyo, din panoul VITIM. Meniu nou: **Automatizări**, **Audiență**, **Analiză**; în Campanii, filele Formulare, Brand și Canale.

**Audiență și urmărire**
- **Activitatea fiecărui contact** pe fișa lui: emailuri primite / deschise / click-uri, SMS, abonări, formulare, cereri, produse văzute, coșuri, comenzi.
- **Deschideri și click-uri** în fiecare email (campanii și automatizări), pe destinatar.
- **Liste** (statice) și **segmente** (dinamice, se actualizează singure): „a deschis în ultimele 30 de zile”, „are acord SMS”, „a cheltuit peste 500 lei”, „nu e în lista X”, „risc de pierdere mare” etc. Campaniile se trimit către liste / segmente, cu excluderi.

**Automatizări (fluxuri)**
- Pornesc la un eveniment (abonare, cerere, comandă începută, comandă, produs văzut), la intrarea într-o listă sau într-un segment ori la ziua de naștere.
- Pași: așteptare, email, SMS, WhatsApp, condiție da / nu, adăugare în listă. Ies singure la comandă; „smart sending” (nu trimite dacă a primit alt mesaj în ultimele 16 ore); SMS / WhatsApp doar între 9 și 20.
- 7 șabloane gata făcute: Bun venit, Follow-up după cerere, Coș abandonat, Produs văzut, După comandă, Recâștigare clienți inactivi, La mulți ani.

**Editor vizual de email**
- Trage blocurile în email: logo, titlu, text, imagine, buton, două coloane, produs (din catalog), linie, spațiu, rețele sociale, **produsele din coș** (automat). Previzualizare live pe calculator și telefon, încărcare imagini, 5 designuri gata făcute și designuri salvate de firmă. Merge și pentru emailurile din automatizări.
- **Brand**: logo, culoare, font și linkuri, aplicate automat în toate emailurile.

**Formulare de abonare pe site**
- Popup, casetă în colț (flyout), bară sus / jos, formular în pagină. Apar după câteva secunde, la derulare sau când vizitatorul vrea să plece; pe ce pagini și dispozitive vrei; nu mai apar celor abonați.
- **Dublă confirmare** prin emailul firmei (recomandat), cod de reducere după abonare, bifă separată pentru SMS, dovada acordului păstrată. Abonații intră în listă și pornesc fluxul „Bun venit”. Afișări, înscrieri și rata de conversie pe fiecare formular.

**Magazin WooCommerce (pluginul VITIM Connector 1.5.0)**
- Produse văzute, adăugări în coș, comenzi începute și comenzi plasate ajung în profilul clientului; catalogul de produse se sincronizează; istoricul comenzilor din ultimele 12 luni se importă o dată.
- **Coș abandonat** cu produsele, prețurile și un link care **reface coșul** dintr-un click; bifă „Vreau oferte pe email” la finalizarea comenzii (checkout clasic și pe blocuri).
- Clienții veniți din emailuri sunt recunoscuți pe site. **Veniturile se atribuie** emailului cu click (sau deschis) în ultimele 5 zile și apar la campanii, automatizări și în Analiză.

**Analiză și optimizare**
- Pagina **Analiză**: venitul adus de marketing față de total, pe zile; emailuri trimise, deschideri, click-uri; abonați noi; campaniile și automatizările cu venitul lor.
- **Test A/B** pe subiect: o parte primește A, o parte B, iar câștigătoarea pleacă automat la restul.
- **Ora recomandată** de trimitere, din orele la care abonații deschid emailurile, cu programare dintr-un click.
- **Predicții** pe fiecare client (recalculate noaptea): valoare estimată, data probabilă a următoarei comenzi, risc de pierdere; se pot folosi în segmente.

**Actualizare:** după instalarea zip-ului, actualizează pluginul pe site-urile WordPress la 1.5.0 (se oferă automat în Module).

## 0.16.0 — campanii pe email, SMS și WhatsApp

- **Campanii** (meniu nou în panoul clientului): email, SMS și WhatsApp, trimise **din conturile firmei**: emailul ei (SMTP, de exemplu din cPanel), contul ei SMSLink.ro și numărul ei de WhatsApp Business (API-ul oficial Meta). Costurile le plătește direct firma.
- **Canale de trimitere** (Campanii → Canale): conectarea conturilor, cu buton de test. Parolele și tokenurile sunt criptate și nu se mai afișează după salvare.
- Fluxul unei campanii: ciornă → **previzualizare** (exact cum arată, cu numele unui contact) → **test către tine** → **aprobare** (acum sau la o oră aleasă) → trimitere în tranșe → **statistici** pe destinatar (trimis, eșuat, exclus și de ce, dezabonat; pe WhatsApp și livrat / citit).
- **Doar contactele cu acord de marketing** pe acel canal primesc campania (GDPR, Legea 506/2004); acordul se verifică și la aprobare, și la trimiterea fiecărui mesaj. Publicul se poate restrânge după sursa contactului, cererile trimise și data adăugării.
- **Personalizare** cu {{prenume}}, {{nume}}, {{firma}}. În email: **îngroșat**, linkuri, datele firmei (denumire, CUI) și linkul de dezabonare adăugate automat, plus dezabonarea dintr-un click din Gmail / Outlook.
- **SMS**: numărul de caractere și de SMS-uri pe destinatar, opțiune fără diacritice (160 de caractere în loc de 70), link scurt de dezabonare.
- **WhatsApp**: șabloane aprobate de Meta, cu variabile; webhook pentru statusurile de livrare și pentru răspunsurile „STOP”, care dezabonează automat.
- **Dezabonare**: pagina de dezabonare retrage acordul (rămâne în istoricul contactului) și pune adresa pe lista de suprimare. Un import ulterior nu o mai readuce.
- **Limita pe oră a emailului** (hostingul limitează trimiterile): campaniile mari se împart automat pe ore.
- **Oprire automată** după 3 erori la rând (parolă schimbată, credit SMS epuizat), cu motivul afișat. Campania se poate opri, continua sau anula oricând.
- **Import de contacte din Excel / CSV** (Contacte → Import): completează contactele existente fără dubluri și înregistrează acordul de marketing doar dacă declari sursa lui.
- Permisiune nouă: „campanii”, pentru proprietar și administratori.

## 0.15.0 — invitații retrimise și clienții pe servicii

- **Invitațiile sunt valabile 7 zile** (înainte: 60 de minute, ca linkul de „Am uitat parola”). Emailul nou spune la ce firmă primește acces și până când e valabil linkul. Linkul de „Am uitat parola” rămâne la 60 de minute.
- **„Retrimite invitația”**: în fișa clientului (Admin), lângă fiecare utilizator care nu și-a setat parola, cu starea invitației („trimisă, valabilă până la…” / „expirată”). Același buton îl are și proprietarul firmei în Setări → Utilizatori, pentru colegii lui.
- Dacă invitația a expirat, mesajul de pe pagina de setare a parolei spune ce e de făcut.
- **Clienții se filtrează după servicii** în lista din Admin: Mentenanță, SEO, Google Ads, Google Business Profile, Fără servicii (cu numărul de clienți la fiecare), iar tabelul are coloana „Servicii”.

## 0.14.0 — SEO reparat la buton (plugin 1.4.0)

- **„Repară” pe fiecare problemă SEO** din audit, pe site-urile WordPress cu pluginul 1.4.0, plus un buton **„Repară tot automat”** care le rezolvă pe toate deodată. După reparare, auditul se reface imediat și problemele trec la „Rezolvate recent”.
- Ce se repară automat: descrierea paginilor, canonical și Open Graph (titlu + imagine la distribuire pe Facebook / WhatsApp), titlul paginilor, robots.txt, sitemap, redirecționarea spre HTTPS (doar dacă certificatul merge), www / fără www, limba paginii, viewport pentru telefon, textul alternativ al imaginilor (completat și în biblioteca media), date structurate cu numele firmei, „Permite indexarea”, plus antetele de securitate și compresia gzip.
- Dacă site-ul are deja Yoast / Rank Math / All in One SEO, pluginul nu dublează descrierile și spune unde se completează.
- **Fiecare reparare apare în „Lucrări VITIM” la categoria SEO**, deci clientul o vede în raportul lunar. Se trece doar ce s-a aplicat efectiv (de exemplu, HTTPS fără certificat nu).
- Totul e reversibil: în WordPress → Setări → VITIM se vede lista reparărilor active și butonul „Oprește remedierile SEO”. Fișierele modificate (robots.txt, .htaccess) au copii de siguranță.
- Rămân manuale (cu „Cum rezolvi”): H1 lipsă sau dublu, titluri duplicate, pagini cu eroare, problemele legale și cele de pe site-urile care nu sunt WordPress.

## 0.13.0 — agentul funcționează și fără Claude; pagina agentului se salvează corect

- **Agent fără AI extern (gratuit)**: dacă pe server nu e pusă cheia Claude, agentul răspunde din **„Informații despre firmă”**: istoria firmei, servicii, prețuri, program, adresă, întrebări frecvente. Caută propoziția sau secțiunea potrivită (fără diacritice, cu forme ca preț / prețul / prețurile și sinonime ca „cât costă” → prețuri, „unde sunteți” → adresă, „de când existați” → istoria firmei).
- Tot fără AI: **salvează lead-uri** (ia numele, telefonul sau emailul din mesaj, cere acordul explicit cu „Da”, apoi trimite emailul către echipă), **anunță un om** când vizitatorul cere sau are o reclamație, răspunde la salut / mulțumesc, iar când nu știe cere datele de contact și spune la ce poate ajuta. Respectă tonul (formal = „dumneavoastră”), datele cerute pentru lead și regulile din pagina agentului.
- Setare nouă **„Cum răspunde agentul”**: Automat (Claude dacă e cheia, altfel din informațiile firmei; și dacă Claude nu răspunde la un moment dat), Doar din informațiile firmei, Doar Claude. Răspunsurile fără AI nu consumă din plafonul de cost.
- Câmpul „Informații despre firmă” acceptă acum până la 60.000 de caractere, cu numărător.
- **Reparat: pagina agentului nu salva.** Avea două formulare cu două butoane (modificările dintr-o parte se pierdeau la apăsarea celuilalt buton), iar câmpurile „Limbă implicită” sau „Limbi” lăsate goale blocau salvarea. Acum e **un singur buton „Salvează”** (fix jos, cu avertisment „Ai modificări nesalvate”), câmpurile goale primesc valori implicite, erorile apar în română lângă câmpul greșit și ce ai scris rămâne în pagină.
- Pagina „Testează agentul” spune clar cum răspunde agentul (din informațiile firmei sau cu Claude).
- În chat, caseta „lasă-ne emailul” dispare după ce vizitatorul și-a lăsat datele.

## 0.12.0 — chat ca Tidio, în română, cu echipa live

- **Widget nou**: buton rotund cu iconiță și bulină de mesaje necitite, fereastră cu antet colorat („Salut 👋 / Cu ce te putem ajuta azi?”), poză sau inițială, starea echipei (online / revine la ora X), bule de mesaj cu avatar și oră, animația „scrie…” (trei puncte), emoji, sunet la mesaj nou, meniu (oprește sunetul, conversație nouă, confidențialitate), „Oferit de VITIM”. Pe telefon, ecran complet.
- **Butoane cu întrebări rapide** sub salut (până la 4, din setări).
- **Mesaj automat** lângă buton după N secunde (implicit 20; o dată pe vizită), cu bulină „1” și sunet.
- **Chat live cu echipa**: din Conversații, un coleg vede dacă vizitatorul e pe site acum, apasă „Preia conversația” (sau doar scrie) și răspunde; mesajul apare în câteva secunde în chatul de pe site, cu prenumele lui. Cât timp conversația e preluată, AI-ul nu mai răspunde. „Predă asistentului AI” și „Încheie conversația”.
- Vizitatorul vede când colegul scrie, primește bulină + previzualizare + sunet dacă a minimizat chatul, iar conversația continuă după reîncărcarea paginii.
- **În afara programului**: după al doilea mesaj, chatul cere numele și emailul (cu bifă de acord) → contact + lead + email către echipă.
- **Panou**: conversațiile necitite apar marcate, filtre noi „Live” și „Încheiate”, numărul de vizitatori aflați acum în chat, sunet și titlu de tab la mesaj nou.
- **Setări noi** (Agent AI → „Agentul pe site”): salut, text, întrebări rapide, mesaj automat și întârzierea lui, programul echipei (ore, weekend), poză, cerere email în afara programului, sunet.
- Pluginul WordPress nu trebuie actualizat (widgetul vine direct din platformă).

## 0.11.0 — agentul AI pe site (plugin 1.3.0)

- **Widgetul de chat** pe site-urile clienților: buton + fereastră de conversație, izolat de stilurile site-ului (Shadow DOM), ~3,5 KB comprimat, adaptat pentru telefon (ecran complet), accesibil din tastatură (Enter trimite, Esc închide). Conversația continuă după reîncărcarea paginii.
- **Notă AI și GDPR** la deschidere: vizitatorul află că vorbește cu un asistent virtual al firmei, cu link spre politica de confidențialitate a site-ului.
- **Setări** (Agent AI → „Agentul pe site”): pornit / oprit, titlu, textul butonului, culoare, poziție (dreapta / stânga), link de confidențialitate. Widgetul apare doar când agentul e Activ.
- **WordPress**: pluginul 1.3.0 adaugă singur widgetul (se poate opri din Setări → VITIM). **Alte site-uri**: un rând de cod, afișat în pagina agentului.
- **Conversații** (meniu nou în panoul clientului, în locul „Inbox – curând”): toate discuțiile vizitatorilor, cu filtrul „Cer un om”, transcriptul complet, cererile salvate și datele de contact.
- **Email către echipa firmei** (proprietar, administratori, operatori) când agentul salvează o cerere (nume, telefon, email, rezumat) sau când un vizitator cere un om.
- **Protecții**: widgetul funcționează doar pe domeniul site-ului (cheie publică + Origin verificat), token per conversație păstrat doar ca hash, limite pe IP (conversații noi, mesaje), maximum 40 de mesaje per conversație și 1.000 de caractere per mesaj, plus plafoanele de cost și de conversații din plan.

## 0.10.0 — servicii și raportul lunar

- **Servicii pe client** (Admin → client → „Servicii și rapoarte”): Mentenanță și securitate, SEO, Google Ads, Google Business Profile.
- **Raportul lunar**: pentru fiecare serviciu activ, cifrele lunii (SEO: click-uri, afișări, poziție medie, cuvinte în top 10, pagini optimizate; Ads: buget, afișări, click-uri, conversii, apeluri; GBP: vizualizări, apeluri, indicații, click-uri spre site, recenzii noi, nota, postări) **comparate automat cu luna anterioară** (verde = mai bine, roșu = mai rău), textul „ce am făcut și ce rezultate” și lucrările din jurnal pe serviciu.
- **Mentenanța se calculează singură**: actualizări aplicate, backup-uri verificate, probleme rezolvate, remedieri din panou, lucrări.
- Ciornă → previzualizare (exact ce vede clientul) → **„Publică și trimite clientului”**: raportul apare în meniul „Rapoarte lunare” al clientului și proprietarul / administratorii firmei primesc email cu linkul. Publicarea se poate retrage.
- Clientul poate descărca raportul ca PDF (tipărire din browser, fără meniuri).
- Tipuri noi în jurnalul de lucrări: Google Ads și Google Business Profile.
- Până la conectarea cu Google, cifrele SEO / Ads / GBP se copiază din Search Console, Google Ads și Business Profile.

## 0.9.0 — backup-urile site-urilor (plugin 1.2.0)

- **Backup automat** făcut de plugin pe hostingul clientului: baza de date (tabelele WordPress) + `wp-content`, `wp-config.php`, `.htaccess`. Zilnic noaptea (sau săptămânal / oprit), se păstrează ultimele N copii (implicit 7).
- Copiile stau **în afara public_html** (`/home/cont/vitim-backups/domeniu/`); dacă folderul principal nu permite scrierea, într-un folder protejat din `wp-content` (și panoul semnalează asta).
- **Fiecare backup e verificat**: arhiva bazei de date se citește până la marcajul de final, arhiva fișierelor se verifică integral.
- **Panou**: secțiunea Backup-uri pe pagina site-ului (dată, mărimi, număr de fișiere, unde e copia), butonul „Backup acum”, probleme automate în categoria nouă **Backup**: backup eșuat (critic), niciun backup reușit de 2 zile (8 la cel săptămânal), niciun backup încă. Verificare la oră și pentru site-urile care nu mai trimit nimic.
- **Clientul** vede ultimele backup-uri în raportul site-ului (fără căile de pe server) și, o dată pe săptămână, „Backup automat verificat” în Lucrări VITIM.
- Testat pe WordPress real, inclusiv restaurarea bazei de date dintr-un backup într-o bază nouă.

## 0.8.0 — auditul SEO, securitate și legal (România)

- **Audit extern al fiecărui site** (WordPress sau PHP, cu sau fără plugin), zilnic și la cerere: prima pagină, robots.txt, sitemap-ul și până la 12 pagini.
  - **SEO**: redirect http → https, www dublat, robots.txt care blochează tot, sitemap, noindex, meta viewport (mobil), titluri lipsă / prea lungi / duplicate, meta description, H1, canonical, imagini fără alt, limbă, Open Graph, date structurate pentru firmă, pagini din sitemap cu erori.
  - **Securitate**: HTTPS și certificatul (expiră în < 14 zile), antete de securitate, HSTS, versiunea PHP afișată, fișiere sensibile publice (.env, .git, backup wp-config, debug.log, phpinfo), listarea folderelor.
  - **Legal (România)**: politica de confidențialitate (GDPR), politica de cookie-uri, scripturi de urmărire fără banner de consimțământ (Legea 506/2004), termeni și condiții, linkurile ANPC – SAL și SOL (critice la magazine online), datele firmei: CUI și Nr. Reg. Com. (Legea 365/2002), contact, formulare fără informare GDPR.
  - **Viteză**: timp de răspuns, mărimea paginii, compresie.
- **„Cum rezolvi”** la fiecare problemă, cu pașii concreți (unde se setează în WordPress / cPanel / .htaccess), inclusiv pentru problemele găsite de plugin.
- **Scoruri 0–100** pe Securitate, SEO, Legal, Actualizări, Viteză; pagina site-ului e împărțită pe categorii.
- **Raportul clientului** (Panou → Site-urile tale → raport): scorurile, ce a rezolvat VITIM în ultimele 90 de zile, ce mai e de îmbunătățit și lucrările pe site.
- Auditul nu iese niciodată de pe domeniul site-ului (protecție SSRF: doar domeniul și www, IP-uri publice, redirecturi verificate).

## 0.7.0 — scanarea și remedierea site-urilor WordPress (plugin 1.1.0)

- **Scanare** (zilnic și la cerere, făcută de plugin, doar citire): actualizări WordPress / pluginuri / teme, PHP vechi, fără HTTPS, indexare blocată în Google, erori afișate vizitatorilor, debug.log public, readme.html, editorul de fișiere activ, XML-RPC, administrator „admin”, prea mulți administratori, pluginuri inactive, **fișiere WordPress modificate** (comparate cu cele oficiale de pe wordpress.org) și **fișiere PHP în uploads**.
- **Pagina site-ului** (Admin → client → click pe domeniu): problemele pe gravitate (critic / atenție / info), cu buton de remediere unde se poate; „Scanează acum”, „Actualizează toate pluginurile”; istoricul remedierilor. Problemele dispar singure când nu mai apar la scanare. Lista de site-uri arată numărul de probleme.
- **Remedieri din panou**: actualizare plugin / temă / toate pluginurile / WordPress, reinstalarea fișierelor WordPress (curăță fișierele modificate), ștergere debug.log / readme.html, dezactivare XML-RPC și editor de fișiere, blocarea PHP în uploads, permiterea indexării. Remedierile apar în jurnalul de lucrări al clientului.
- **Siguranță**: pluginul acceptă doar acțiunile din lista fixă, cereri semnate cu secretul site-ului (5 minute, fără retrimitere), adresa trebuie să fie pe domeniul site-ului; clientul poate opri remedierile din WordPress (Setări → VITIM); doar echipa VITIM le poate porni; fiecare remediere e în audit.
- **Pluginul se actualizează din WordPress**: versiunile noi publicate de platformă apar în Module → Actualizări (de la 1.1.0).

## 0.6.0 — conectarea site-urilor

- **Cod de conectare**: la adăugarea unui site (sau după „Schimbă cheile”) panoul afișează o singură dată un cod `VITIM1-…` care conține adresa platformei, cheia și secretul.
- **Plugin WordPress „VITIM Connector”** (descărcabil din fișa clientului): Setări → VITIM → lipești codul → Conectează. La fiecare oră trimite versiunea WordPress și PHP, tema, numărul de pluginuri și pluginurile / temele / WordPress cu actualizări în așteptare. Actualizările făcute în WordPress apar **automat** în jurnalul de lucrări (vizibil clientului), fără dubluri.
- **Conector pentru site-urile PHP** (`vitim-connector.php`): un fișier rulat din cron la oră; trimite PHP, versiunea aplicației și spațiul liber. Poate trimite și lucrări: `php vitim-connector.php lucrare backup "Backup verificat"`.
- **Starea site-urilor** (conectat / fără semnal, versiuni, actualizări în așteptare, adresă greșită) în fișa clientului, în lista de site-uri VITIM și în panoul clientului.
- Securitate: fiecare cerere e semnată HMAC-SHA256 cu secretul site-ului, cu fereastră de 5 minute și protecție la retrimitere; firma se deduce doar din cheie; cheile schimbate nu mai funcționează imediat.

## 0.5.0 — jurnalul de lucrări

- **Echipa VITIM** (Admin → client → „Adaugă lucrări”): înregistrează ce a făcut pentru client: data, tipul (actualizări, backup, securitate, reparație, conținut, SEO, dezvoltare, suport), site-ul, durata, detalii. Lucrările se pot marca „interne” (nu le vede clientul).
- **Clientul** (meniul „Lucrări VITIM”): vede lucrările vizibile, filtrate pe lună și pe site, cu totalul de lucrări și de timp. Ultimele lucrări apar și pe prima pagină a panoului lui.
- Adăugarea, modificarea și ștergerea apar în audit.

## 0.4.0 — actualizare din panou

- **Admin → Sistem** (doar super admin): urci arhiva `vitim-ai-x.y.z.zip`, confirmi parola și platforma se actualizează singură: backup la baza de date, fișiere noi, migrări. `.env` și `storage/` nu se ating.
- Dacă arhiva depășește limita de upload a hostingului: o urci cu File Manager în `vitim-ai/storage/app/updates/` și apeși „Aplică” în aceeași pagină.
- Se acceptă doar versiuni mai noi decât cea instalată; actualizările (reușite sau nu) apar în audit.

## 0.3.0 — Phase 2: agentul AI răspunde

- **Agentul răspunde**, din „Informații despre firmă” completate în panou (servicii, prețuri, program, politici). Nu inventează ce nu scrie acolo.
- **Salvează cereri** (`create_lead`): doar după acordul explicit al vizitatorului; contactul se deduplică după telefon / email, acordul intră în istoricul de consimțământ, lead-ul e legat de conversație.
- **Cere un om** (`request_human`): la cerere, reclamație sau întrebare fără răspuns; conversația devine „în așteptare”.
- **Testează agentul** din panou: conversații reale cu agentul, fără lead-uri sau notificări reale; se vede ce acțiuni ar fi făcut.
- **Template-uri**: general, service auto, clinică, magazin online. **Versiuni** de configurație cu istoric.
- **Cost și plafon**: costul fiecărui răspuns se calculează din tokeni; peste plafonul lunar al planului (cost sau conversații) agentul afișează datele de contact ale firmei, fără să apeleze AI-ul.
- **Set de evaluare**: 30 de întrebări (general + service auto), inclusiv tentative de manipulare: `php artisan vitim:eval <firma> [generic|auto|all]`, raport în `storage/app/private/evals/`.
- Configurare nouă în `.env`: `ANTHROPIC_API_KEY`.

## 0.2.0 — Phase 1: fundația VITIM AI Business Platform

- Roluri noi: `super_admin`, `vitim_admin` (platformă); `org_owner`, `org_admin`, `agent`, `viewer` (firmă). Conversie automată din 0.1.0.
- Organizații cu profil complet (țară, fus orar, limbă, date firmă); site-uri cu nume, platformă (WordPress/WooCommerce/custom/altele), stare de verificare.
- Agenți AI: creare și configurare validată (ton, limbi, program, reguli de transfer și de lead, acțiuni permise, fallback); fără secrete în configurație.
- Contacte cu identități (email, telefon E.164, WhatsApp, ID extern) și deduplicare; consimțământ ca istoric (cine, când, sursă, scop); liste de suprimare.
- Lead-uri cu status, intenție, scor, responsabil.
- Schema pentru conversații și mesaje (Inbox), strat de mesagerie cu interfețe de furnizor și regulă fail-safe pentru marketing.
- Evenimente de domeniu (outbox) procesate din cron; consum zilnic per firmă; audit extins.
- API intern `/api/v1` cu erori uniforme, paginare, permisiuni pe rută.
- Dashboard VITIM cu cifre reale și dashboardul firmei (prezentare, agent, contacte, lead-uri, setări); secțiunile viitoare marcate „în dezvoltare”.
- Date demo pentru dezvoltare (`php artisan db:seed`, refuză producția).

## 0.1.0

- Fundația multi-tenant, autentificare cu 2FA, dashboard VITIM minimal, chei de site, rulare pe cPanel (cron, backup pe email, arhivă zip).
