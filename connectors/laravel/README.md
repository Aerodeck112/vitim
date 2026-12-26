# Conector VITIM pentru site-uri Laravel

Leagă în două sensuri un site făcut în Laravel de panoul VITIM AI. Un singur fișier, fără pachete în plus.

- **Site → panou:** asistentul de chat, vizitatorii „acum pe site”, semnalul orar (monitorizare), cererile din
  formulare (ajung în panou ca lead-uri) și lucrările.
- **Panou → site (din versiunea 2.0.0):** remedierile SEO pe care le pornește specialistul SEO din panou, la buton
  sau prin pilotul automat săptămânal.

## Instalare

1. În panoul VITIM: fișa clientului → adaugă site-ul → copiază **codul de conectare** (`VITIM1-…`).
2. Copiază `Vitim.php` în `app/Support/Vitim.php` din proiectul site-ului.
3. În `.env` de pe server (nu în repository):

   ```
   VITIM_CONNECTION_CODE=VITIM1-...
   ```

4. În `config/services.php`:

   ```php
   'vitim' => ['code' => env('VITIM_CONNECTION_CODE')],
   ```

5. În layoutul public, înainte de `</body>`:

   ```blade
   {{ \App\Support\Vitim::widget() }}
   ```

6. În `routes/console.php`:

   ```php
   Schedule::call(fn () => \App\Support\Vitim::heartbeat())->hourly();
   ```

7. În `routes/web.php` (adresa semnată la care site-ul primește remedieri și `llms.txt`):

   ```php
   \App\Support\Vitim::routes();
   ```

8. În `bootstrap/app.php`, la `withMiddleware` (aplică remedierile pornite pe paginile publice):

   ```php
   $middleware->web(append: [\App\Support\Vitim::class]);
   ```

9. În controllerul fiecărui formular (contact, ofertă, programare), după ce cererea a fost salvată:

   ```php
   \App\Support\Vitim::lead([
       'name' => $data['name'], 'email' => $data['email'] ?? null, 'phone' => $data['phone'] ?? null,
       'message' => $data['message'] ?? null, 'intent' => 'quote_request', // sau appointment, support, other…
       // doar dacă omul a bifat explicit acordul pentru noutăți:
       'marketing_consent' => (bool) ($data['newsletter'] ?? false), 'consent_text' => 'Sunt de acord să primesc noutăți',
   ]);
   ```

## Ce trebuie știut

- Fără `VITIM_CONNECTION_CODE`, toate metodele nu fac nimic: site-ul merge la fel (și în dezvoltare, și la teste).
- O eroare de rețea spre panou nu oprește niciodată formularul sau cronul site-ului; se scrie doar în log.
- Codul de conectare conține secretul site-ului: stă doar în `.env`, niciodată în repository.
- Datele formularului pleacă spre panoul VITIM: menționează asta în politica de confidențialitate a site-ului.
- Auditul zilnic (SEO, securitate, legal, vizibilitate AI) și citirea site-ului de către asistent se fac din panou,
  fără nimic instalat.

## Remedierile trimise de panou

După primul semnal orar, site-ul apare în panou ca „poate primi remedieri”. Panoul poate porni doar aceste șapte:

| Remediere | Ce face pe site |
|---|---|
| `title` | pune un titlu paginilor care nu au (din H1 și numele firmei) |
| `meta` | adaugă descrierea (din primul paragraf), adresa canonică și etichetele Open Graph, unde lipsesc |
| `lang` | adaugă limba paginii pe `<html>` |
| `viewport` | adaugă viewport-ul pentru telefon |
| `alt` | completează textul alternativ al imaginilor fără `alt`, din numele fișierului |
| `schema` | adaugă pe prima pagină datele structurate ale firmei, din profilul public din panou |
| `llms` | servește `/llms.txt`, rezumatul firmei pentru asistenții AI |

Reguli:

- **Se completează doar ce lipsește.** Un titlu, o descriere sau un canonical scris deja de site nu se înlocuiește.
- Remedierile se aplică la afișarea paginilor publice; în baza de date și în fișierele site-ului nu se schimbă nimic.
  Starea lor stă în `storage/app/vitim.json` (ștergerea fișierului le oprește pe toate).
- Paginile marcate „noindex” și cele afișate unui utilizator autentificat nu sunt atinse niciodată.
- Dacă site-ul are deja ruta lui pentru `/llms.txt`, cheamă `Vitim::routes(llms: false)`: conectorul nu o atinge.
- Paginile de administrare, API-ul și contul clientului nu sunt atinse (`admin/*`, `panou/*`, `control/*`,
  `dashboard/*`, `api/*`, `cont/*`, `livewire/*`, `filament/*`). Alte căi se adaugă în
  `config/services.php`: `'vitim' => ['code' => ..., 'except' => ['zona-mea/*']]`.
- Fiecare comandă este semnată cu secretul site-ului, valabilă 5 minute și acceptată o singură dată. Orice acțiune
  din afara listei este refuzată: conectorul nu poate rula cod, schimba parole sau atinge baza de date.
- Pentru a opri de tot remedierile de la distanță: `'vitim' => [..., 'remote_fixes' => false]`.
- Ce ține de server (robots.txt, sitemap, HTTPS, antete de securitate, compresie) nu se repară prin conector; în
  panou rămân cu pașii din „Cum rezolvi”. Actualizările la buton există doar pentru WordPress.
