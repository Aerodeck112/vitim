# Istoric versiuni

## 1.15.0 — întărire de securitate

- **Autentificare în panou:** limita de încercări se aplică acum și pe cont, nu doar pe adresa de internet, iar adresa vizitatorului nu mai poate fi falsificată printr-un antet.
- **Parolă schimbată sau resetată:** sesiunile deschise cu parola veche, pe orice dispozitiv, se închid automat.
- **Linkurile de resetare a parolei** au limită de încercări.
- **Antete de securitate noi** pe toate paginile: site-ul nu poate fi încadrat pe alte site-uri și nu acceptă `<base>` sau pluginuri injectate.
- **Fișiere interne:** mai multe directoare și tipuri de fișiere sunt blocate la acces direct din `.htaccess`.
- **Pagina de instalare:** crearea unui administrator pe un site deja instalat cere mereu o dovadă de acces la server și are limită de încercări.
- **Biblioteci actualizate** la versiunile cu reparațiile de securitate publicate (trimiterea de emailuri și cererile către alte servicii).

## 1.14.2 — tema de iarnă

- Site-ul primește o **temă de iarnă**, automat între 1 decembrie și 15 ianuarie:
  - ninsoare discretă peste pagini, care se ferește de cursor;
  - o ghirlandă de luminițe colorate sub meniu;
  - o panglică sus cu urarea Echipei VITIM și linkul spre felicitarea interactivă; din 1 ianuarie devine „La mulți ani!”;
  - o lumină rece în partea de sus a paginilor.
- Vizitatorul poate opri ninsoarea din butonul cu fulg din stânga jos și poate închide panglica; alegerea lui se păstrează.
- Din panou, **Setări → Tema de iarnă**: Automat, Pornită sau Oprită.
- În afara perioadei nu se încarcă nimic în plus. Tema merge pe ambele teme ale site-ului (întunecată și luminoasă) și ține cont de setarea „mișcare redusă” a dispozitivului.

## 1.14.1 — felicitarea interactivă de sărbători

- Pagină nouă, **/craciun**: o felicitare pe care clientul o pornește singur. Un terminal „pornește Crăciunul”, apare un brad desenat ca o rețea, cu opt luminițe de aprins; fiecare arată o urare scurtă, pe tema IT. Când sunt toate aprinse, se aprinde steaua, pornesc artificiile și un colind, iar la final apare mulțumirea semnată de Echipa VITIM.
- **Cu numele clientului**: adaugă `?pentru=Numele firmei` la link (de exemplu `/craciun?pentru=Dental Arena`) și numele apare în terminal și în urare.
- Zăpada se ferește de deget sau de cursor; sunetul se poate opri; luminițele se pot aprinde și de la tastatură.
- Linkul are imagine proprie când e trimis pe WhatsApp sau Facebook. Pagina nu apare în Google și nu este în sitemap.
- Reparat: pe găzduirile lente, instalarea și actualizările care procesează capturile proiectelor se puteau opri la limita de 30 de secunde.

## 1.14.0 — creare site-uri web: WordPress și cod propriu, pagini pe orașe, GEO

- **Creare site-uri web**, serviciul rescris ca pagină principală pentru căutările de creare site: WordPress și cod propriu, tabel de comparație, cum lucrăm în cinci pași, proiecte realizate cu link spre studiile de caz, secțiune pentru Târgu Mureș și nouă întrebări frecvente. Titlul paginii: „Creare site web Târgu Mureș | WordPress și cod propriu | VITIM”.
- **Trei servicii noi**, fiecare cu pagina lui: **Creare site WordPress**, **Site-uri și platforme pe cod propriu**, **Creare magazin online**.
- **Pagini pe orașe**, „Creare site web în …”: Târgu Mureș, Reghin, Sighișoara, Bistrița, Alba Iulia, Cluj-Napoca, Brașov, Sibiu, București, Timișoara. Fiecare spune cinstit cum lucrăm acolo (față în față în județele unde venim la sediu, online în rest) și arată proiecte din zonă doar unde există. Sediul apare doar la Târgu Mureș.
- **Trei articole noi**: „WordPress sau site pe cod propriu”, „Cum alegi firma care îți face site-ul: 9 întrebări” și „GEO: cum ajunge firma ta în răspunsurile asistenților AI”.
- **Pentru asistenții AI**: rezumatul site-ului (llms.txt) include acum și proiectele realizate; paginile noi au date structurate de serviciu și de întrebări frecvente și intră în sitemap.
- Textul vechi al serviciului „Site-uri web & magazine online” se păstrează în baza de date (setarea `backup_site_uri_web_v113`).
- Fără prețuri, cifre sau promisiuni de poziție în Google.

## 1.13.0 — VITIM AI la zi și proiecte noi

- **Pagina VITIM AI**, trei secțiuni noi despre ce face platforma acum:
  - **biroul cu agenți**: asistentul de pe site, documentaristul, specialistul SEO, paznicul, arhivarul, agentul de social media, seniorul audio, curierul și agentul de monitorizare, fiecare cu statusul lui;
  - **site-ul firmei, îngrijit automat**: audit zilnic (SEO, securitate, cerințe legale, vizibilitate în asistenții AI), pilot automat SEO și actualizări automate pe WordPress, monitorizare, cookie-uri și formulare, raportul site-ului;
  - **social media**: plan săptămânal, ciorne aprobate de client, editor foto și editor video. Vocea în limba română, cercetarea pe paginile firmei și materialele din Google Drive apar „La cerere”. Scrie clar că publicarea automată nu este inclusă.
- La integrări apare conectorul pentru site-uri Laravel și PHP; întrebările frecvente au fost aduse la zi.
- **Proiecte noi**, cu capturi: **FUMURI** (comenzi, precomenzi și rezervări pentru un restaurant), **Benuti Company** (site în trei limbi și CRM pentru cererile de transport), **ELGAROM** (site în patru limbi și cereri de ofertă), **ARGENTO GROUP** (platformă pentru un grup industrial, marcată „în dezvoltare”).
- **Studii de caz aduse la zi:**
  - **Optoplus**: magazin pe platformă proprie, cu configurator de ochelari (adresa veche a studiului redirecționează spre cea nouă);
  - **Sevalia**: platformă proprie, cu programare online și panoul clinicii;
  - **Dental Arena**: CRM-ul cu planuri de tratament, laborator, sterilizare și rapoarte;
  - **HiKeVet**: carduri cadou și de abonament, servicii noi;
  - **Pet Market**: gestiunea de prețuri;
  - **FerestrePartner.ro**: platforma nouă cu configurator și CRM, marcată „în dezvoltare”;
  - **Argento Metal**: magazinul argento.md și portalul B2B, marcate „în dezvoltare”.
- Reparat: o captură înlocuită la un proiect existent nu ajungea pe site-urile deja instalate (rămânea cea veche). Captura nouă HiKeVet din 1.12.0 apare acum.
- Fără cifre sau rezultate inventate. Ce nu este încă lansat scrie „în dezvoltare”.

## 1.12.0 — HiKeVet la zi și proiectul Pet Market

- **HiKeVet**, studiu de caz actualizat: site-ul public face acum parte din platforma clinicii (hikevet.ro), în română, engleză și maghiară. Lista de funcții include Wallet-ul, consimțămintele semnate digital și asistentul Hiko. Tableta de recepție apare marcată „în dezvoltare”. Capturi noi, pe calculator și pe telefon.
- **Pet Market**, studiu de caz nou: magazin online mutat de pe WooCommerce pe o platformă proprie, cu aceleași adrese de pagini, produse cu rețetă care nu se pot comanda online și comenzi trimise către curier din admin. Capturi de pe pet-market.ro.
- Pe pagina Proiecte, Pet Market apare imediat după HiKeVet. Prima pagină rămâne neschimbată.
- Fără cifre sau rezultate inventate.

## 1.11.0 — proiecte noi

- Trei studii de caz noi, cu capturi reale ale site-urilor, pe calculator și pe telefon:
  - **Another World Cluj:** site și rezervări online pentru o arenă de realitate virtuală;
  - **Sevalia:** site pentru o clinică de reumatologie și recuperare medicală, cu ghid „unde simțiți durere” și asistent virtual;
  - **Autentik Market:** platformă bilingvă, în română și maghiară, pentru un târg lunar de producători și artizani.
- Pe pagina Proiecte apar imediat după Dental Arena. Prima pagină rămâne neschimbată, cu Dental Arena primul.
- Conținut doar din ce e vizibil pe site-uri, fără cifre sau rezultate inventate.

## 1.10.0 — studiu de caz Dental Arena

- Studiu de caz nou: **Dental Arena: site nou și CRM pentru programările a două clinici stomatologice**, cu capturi noi de pe dentalarena.ro (calculator și telefon). Apare primul pe prima pagină și în colajul de proiecte.
- Înlocuiește vechiul proiect „Dental Arena: marketing digital…”: marketingul rămâne menționat în noul studiu de caz, iar adresa veche redirecționează (301) spre cea nouă.
- Fără cifre sau rezultate inventate; „Rezultatul” descrie ce s-a schimbat în modul de lucru al clinicii.

## 1.9.0 — VITIM ca companie, VITIM AI ca produs

- **Despre noi**, refăcută la nivel de companie, fără echipă prezentată individual:
  - titlul „Tehnologia companiei tale, administrată ca un singur sistem”;
  - de ce o companie nu ar trebui să coordoneze singură mai mulți furnizori (schemă înainte și după);
  - „Cum lucrăm” în cinci pași: Analizăm, Construim, Integrăm, Administrăm, Optimizăm;
  - principiile de lucru și proiectele reale.
- **VITIM AI**, prezentat ca produs software. Pagina are machete de interfață:
  - tablou de bord „Bună dimineața” cu „Ce necesită atenția ta?”;
  - inbox central (site, WhatsApp, email, SMS) cu profilul clientului;
  - CRM vizual pe etape;
  - fluxul „Nu doar răspunde. Execută.”;
  - roluri AI și surse de informații;
  - niveluri de control și constructor de automatizări;
  - raport zilnic, recomandări și recuperarea oportunităților;
  - VITIM AI pe industrii, integrări, jurnal de activitate, roluri de acces și „Întreabă VITIM AI”.
  Cifrele din machete sunt marcate „Date demonstrative”. Fiecare funcție are statusul ei: Disponibil, La cerere sau În dezvoltare.
- **Prima pagină:** secțiunea VITIM AI arată o previzualizare a tabloului de bord, cu butoanele „Vezi VITIM AI în acțiune” și „Solicită demo”. Proiectele de pe prima pagină sunt HiKeVet, Local Mureș, Podreg și Autohaus Westcar.
- **Proiecte:**
  - lista completă, cu denumirile exacte: HiKeVet, Local Mureș, Podreg, Autohaus Westcar, Optica Optofarm, Optoplus, Dental Arena, FerestrePartner.ro, SCProfil.ro, Argento Metal, Gelateria Da Michele;
  - fiecare proiect are acum și secțiunea „Rezultatul”, fără cifre neconfirmate;
  - capturi noi pentru Optoplus și Dental Arena.
- **Service & intervenții:** reparațiile de calculatoare, plăci de bază, telefoane și tablete au trecut într-o categorie secundară, afișată separat în meniu, pe pagina Servicii și în subsol. Adresele paginilor nu s-au schimbat.
- **Formular:** alegi întâi tipul colaborării, abonament lunar sau proiect, și apoi bugetul potrivit. Nu mai există varianta „Sub 1.000”.
- **Butoane:** peste tot apar „Solicită o evaluare” (VITIM) și „Solicită demo” / „Vezi VITIM AI în acțiune” (VITIM AI).
- **Corecturi:**
  - meniul „Servicii” nu se mai închide la click imediat după ce s-a deschis la trecerea mouse-ului și nu mai iese din ecran în stânga;
  - textele „conform GDPR” descriu acum mecanismele de consimțământ, nu promit conformitate;
  - denumirea „Local Mureș” este corectată peste tot.
- **Actualizare:**
  - textul vechi al paginii „Despre noi” se păstrează în setarea `backup_texte_v18`;
  - în Setări → Formulare găsești variantele de buget lunar și pe proiect;
  - în panou, la proiecte, există câmpul „Rezultatul”.

## 1.8.0 — logo nou, proiecte reale cu imagini

- **Logo nou VITIM:** „vitim” desenat din linii, cu punctele lui „i” ca două noduri albastre (VITIM leagă tehnologia firmei într-un singur sistem). Simbolul separat (favicon, iconița de pe telefon, chat, panou, emailuri) este un „V” ale cărui brațe converg într-un singur nod. Pătratul cu gradient albastru-violet a fost scos.
- **Proiecte refăcute:**
  - Clinica Veterinară HikeVet, Local Mureș (proiectul nostru), Podreg, Autohaus Westcar (mentenanță IT la două sedii și afișaj digital), FerestrePartner.ro (site și formulare), SC Profil, Optica Optofarm (partener tehnic: site-uri, securitate cibernetică, email marketing, paginile de social media) și Gelateria Da Michele (marketing local și mentenanță IT);
  - fiecare proiect are capturi reale ale site-ului, pe calculator și pe telefon;
  - pagina `/proiecte` are rânduri alternante imagine–text.
- **Prima pagină:** în dreapta titlului apar capturi ale proiectelor reale, nu o animație. Am scos textul în gradient și luminile difuze mari.
- **Actualizare:**
  - proiectele scoase (Optoplus, Argento Metal, Dental Arena) nu mai apar pe site, iar adresele lor trimit spre `/proiecte`;
  - adresele vechi Autohaus și Optofarm trimit spre cele noi;
  - în panou, la proiecte, se pot încărca noi capturi (calculator și telefon), adresa site-ului și opțiunea „proiect propriu”.

## 1.7.1

- Pagina „Despre noi” nu mai are secțiune de echipă și site-ul nu mai folosește nume de persoane. Prezentarea rămâne la nivel de firmă: cine este VITIM, cum lucrăm, „Om, nu robot”.
- Emailurile automate și asistentul de pe site semnează „VITIM”, fără „Echipa VITIM”.
- **Actualizare:** setările echipei (nume, roluri, fotografii) se șterg automat din baza de date. Dacă ai personalizat răspunsul automat din Setări → Email și semnează „Echipa VITIM”, schimbă textul de acolo.

## 1.7.0 — repoziționare: departamentul extern de IT & AI

- **Prima pagină, refăcută ca ofertă comercială clară:** „Departamentul extern de IT & AI al firmei tale”, abonamente pentru companii de la 1.000 RON/lună, butoanele „Solicită o evaluare” și „Vezi cum lucrăm”.
- Secțiuni noi pe prima pagină:
  - „Un singur partener pentru tehnologia firmei tale” (problemele tipice și schema care le leagă);
  - cele trei direcții (IT & securitate, VITIM AI & automatizări, Web & creștere digitală), cu legături spre toate paginile de servicii;
  - „Un singur număr pentru tehnologia firmei tale”;
  - abonamente cu mini configurator (calculatoare, locații, servicii), care completează singur cererea de evaluare;
  - „Om, nu robot”;
  - îndemnul final.
- **Proiecte reale** în formatul problemă → soluția VITIM → ce am implementat: HIKeVET, LocalMureș, Podreg, Autohouse Westcar, Optoplus, Argento Metal, FerestrePartner.ro, SC Profil, Optofarm, Dental Arena. Primele patru apar pe prima pagină, toate sunt pe `/proiecte`, iar numele clienților apar în „Companii care au lucrat cu VITIM”. Fără cifre inventate; rezultatele se adaugă din panou doar când sunt confirmate de client.
- **Despre noi:** mesajul „Înainte să ne dai acces la infrastructura și datele companiei tale, vrem să știi cine suntem” și filosofia „Om, nu robot”.
- **Formular de contact mai scurt:** nume, telefon sau email, „Cu ce te putem ajuta?” și butonul „Vreau să discutăm”. Detaliile despre firmă (angajați, calculatoare, servicii, buget, județ) sunt opționale.
- **Pagina VITIM AI** are schema „Ce poate face VITIM AI?” (client → canale → VITIM AI → CRM / ERP / WooCommerce / calendar / documente → acțiune) și patru fluxuri exemplu.
- Paginile de servicii și toate adresele rămân aceleași. Paginile de servicii trimit acum spre abonamente, iar meniul are „Abonamente” și butonul „Solicită o evaluare”.
- **Actualizare:** textele vechi ale primei pagini și ale paginii „Despre noi” se păstrează în setarea `backup_texte_v16`. În Panou → Setări → Prima pagină se pot edita prețul „de la” și nota de preț. La proiecte se pot edita problema, soluția, ce am implementat, eticheta, logo-ul și opțiunea „Pe prima pagină”.

## 1.6.0 — design reîmprospătat

- O singură culoare de accent (albastru, mai calm) în loc de gradientul albastru-violet; butoanele, chatul și iconițele o folosesc unitar.
- Etichete mai lizibile (fără majuscule mono), titluri echilibrate pe rânduri, paragrafe limitate la o lățime comodă de citit, cifre aliniate.
- Secțiunile cu beneficii („De ce VITIM”, „Despre noi”, „VITIM AI”) au o grilă variată, nu trei carduri identice pe rând.
- Butoanele reacționează la apăsare; animațiile se opresc pentru cine a cerut asta în sistem (reducerea mișcării); o textură fină pe fundal.

## 1.5.0

- **Pagină nouă: „VITIM AI”** (`/vitim-ai`, în meniul principal și pe mobil): ce este platforma, ce primește firma (asistent AI pe site 24/7, chat live, contacte și cereri, campanii email / SMS / WhatsApp, automatizări, editor de email, formulare, magazin online, analiză, site administrat, conformitate GDPR și cookie-uri, echipă cu roluri), cum o configurăm și o administrăm noi, de ce e unică, demo-ul pe site-ul clientului și întrebări frecvente.
- Date structurate pentru Google (produs software + întrebări frecvente), pagina e în sitemap și în `llms.txt`. Pe prima pagină, secțiunea despre agenți AI trimite la noua pagină.

## 1.4.0

- **„Testează un agent AI pentru firma ta”** pe prima pagină. Vizitatorul scrie adresa site-ului său și emailul, apoi apasă „Creează demo AI”. Cererea intră în CRM ca oportunitate „Demo agent AI” și primești notificare pe email, ca la formularul de contact. Butonul „Testează pe site-ul tău” din secțiunea despre agenți AI duce direct la formular.
- Adresa e verificată: se acceptă `firma.ro`, `www.firma.ro` sau un link complet, nu se acceptă IP-uri sau adrese locale. Limită: 4 cereri la 10 minute de pe același IP, plus aceleași protecții anti-spam ca la contact.
- Deocamdată demo-ul îl pregătește echipa VITIM; în VITIM AI, același formular va genera demo-ul automat.

## 1.3.0

- **Backup zilnic automat al bazei de date, trimis pe email.** O dată pe zi, arhiva bazei de date pleacă pe adresa din Setări → Avansat → „Email pentru backup” (implicit emailul pentru notificări). Așa există mereu o copie în afara serverului. Funcționează și fără cron: se declanșează după o vizită pe site, fără să încetinească pagina.
- Arhivele mai mari de 15 MB nu se atașează; emailul anunță că trebuie descărcate din Panou → Sistem.

## 1.2.1

- Recuperare acces: dacă baza de date nu are niciun administrator (de exemplu după ce a fost refăcută de la zero), pagina `/install/` permite crearea unui cont nou de administrator. Pentru siguranță, se cere parola bazei de date din `app/config.php`.

## 1.2.0 — telefoane, tablete, plăci de bază și site mai rezistent

- **Serviciu nou: Reparații plăci de bază (nivel componentă)**: microsoldering, scurtcircuite, lichid vărsat, cipuri/BGA, pentru laptopuri, PC-uri, telefoane, tablete și console. Apare pe prima pagină ca serviciu evidențiat.
- **Serviciu nou: Reparații telefoane și tablete**: ecran, baterie, încărcare, apă, placă de bază, software.
- Fotografii noi pentru cele două servicii; „Reparații IT” are legături către ele; descrierea SEO, llms.txt și întrebările sugerate de asistent includ noile servicii.
- **Dacă baza de date nu răspunde** (server MySQL oprit, parolă schimbată, limită de conexiuni la hosting), site-ul nu mai afișează o pagină de eroare generică: vizitatorii primesc ultima versiune salvată a paginii sau o pagină cu butoane Sună / WhatsApp / Email (cod 503, fără penalizare în Google).
- Paginile de eroare afișează un cod scurt, găsit și în `storage/logs/app.log`, ca problema să fie identificată rapid.

## 1.1.1

- Animația „agentului” (consola cu activitatea unei zile) revine pe prima pagină ca variantă implicită.
- Setări → Aspect → „Prima pagină: element din dreapta titlului”: alegi între animație și fotografie.
- Cardurile plutitoare din jurul animației nu mai acoperă textul.

## 1.1.0 — asistent AI și fotografii

- **Asistent virtual pe site**: răspunde vizitatorilor 24/7 din serviciile, zonele, întrebările frecvente și articolele site-ului. Când cineva vrea ofertă, cere acordul, salvează cererea în CRM (sursa „Asistent AI”) și trimite notificare pe email. Conversațiile se văd în Panou → Asistent AI.
- Setări noi în Setări → Asistent AI: cheie API (salvată criptat), model, nume, mesaj de întâmpinare, întrebări sugerate, instrucțiuni suplimentare, limite anti-abuz.
- 20 de fotografii profesionale (licență gratuită Unsplash/Pexels), optimizate WebP, pe prima pagină, pe servicii și pe articole. Se pot înlocui oricând din panou cu poze proprii.
- Prima pagină are o fotografie reală în loc de consola animată; titlurile nu mai folosesc gradient peste tot, ca să arate mai sobru.
- Setări → Aspect: fotografie pentru prima pagină și pentru pagina Despre noi.
- Politica de confidențialitate are o secțiune despre asistentul virtual; conversațiile mai vechi de 12 luni se șterg automat (cron).

## 1.0.0 — prima versiune

**Site public**
- Design nou 2026: temă întunecată/luminoasă, animații discrete, optimizat pentru mobil (bară de acțiuni rapide: Sună / WhatsApp / Ofertă).
- 15 pagini de servicii (IT, securitate, recuperări de date, SEO, marketing tehnic, Google Ads, Meta Ads, Google Workspace, site-uri, agenți AI, integrare AI, automatizări, AI pentru firme).
- Pagini locale pentru județele Mureș, Bistrița-Năsăud, Alba și 16 localități.
- Blog cu cuprins automat, articole programate, RSS.
- Formular de ofertă cu urmărirea sursei (Google Ads, Meta, organic, AI), anti-spam fără captcha, răspuns automat.
- Pagini legale: confidențialitate (GDPR), cookies, termeni; banner de cookies cu Google Consent Mode v2.

**SEO avansat**
- Date structurate schema.org (LocalBusiness, Service, FAQPage, BlogPosting, BreadcrumbList).
- Sitemap XML cu imagini, robots.txt, llms.txt pentru motoarele AI, IndexNow, imagini Open Graph generate automat.
- Cache de pagini (răspuns în câteva milisecunde), imagini WebP responsive.
- Redirecționări 301 pentru toate adresele vechi ale site-ului WordPress; 410 pentru conținutul demo.
- Audit SEO automat în panou, jurnal 404, redirecționări automate la schimbarea adresei unei pagini.

**Panou de control**
- Conținut: servicii, zone, blog, pagini, proiecte, testimoniale, media (conversie automată WebP).
- CRM: pipeline Kanban, contacte cu istoric, sarcini, email din fișa clientului, import/export CSV, ștergere GDPR.
- Email marketing: campanii cu segmentare (abonați, clienți, județ, etichete), trimitere în loturi, programare, rapoarte deschideri/click-uri, dezabonare cu un click, double opt-in.
- Securitate: autentificare în doi pași (TOTP), roluri, protecție CSRF, limitare încercări, parole SMTP criptate.
- Sistem: actualizare din arhivă .zip cu backup automat, backup-uri (bază de date, imagini, cod), cron.
