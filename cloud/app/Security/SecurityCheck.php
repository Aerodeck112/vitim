<?php

declare(strict_types=1);

namespace App\Security;

use App\Models\User;

/**
 * Verificările de securitate ale instalării, afișate echipei în pagina Sistem.
 * Fiecare rând spune ce s-a verificat, dacă e în regulă și ce e de făcut când nu este.
 */
final class SecurityCheck
{
    /** @return list<array{label: string, ok: bool, fix: string}> */
    public static function run(bool $secureRequest): array
    {
        // platformă: conturile echipei sunt aceleași pentru toate firmele
        $staff = User::query()->whereNotNull('platform_role')->get();
        $staffWithout = $staff->reject(fn (User $u) => $u->hasTwoFactor())->count();
        $clients = User::query()->whereNull('platform_role')->count();
        $clientsWith = User::query()->whereNull('platform_role')->whereNotNull('totp_confirmed_at')->count();
        $key = (string) config('app.key');

        return [
            ['label' => 'Mesajele de eroare detaliate sunt oprite', 'ok' => ! config('app.debug'),
                'fix' => 'În .env pune APP_DEBUG=false. Cu el pornit, o eroare poate afișa parole și chei oricărui vizitator.'],
            ['label' => 'Mediul este cel de producție', 'ok' => app()->isProduction(),
                'fix' => 'În .env pune APP_ENV=production.'],
            ['label' => 'Platforma se deschide prin HTTPS', 'ok' => $secureRequest && str_starts_with((string) config('app.url'), 'https://'),
                'fix' => 'Activează certificatul SSL și pune APP_URL cu https:// în .env.'],
            ['label' => 'Cookie-ul de sesiune se trimite doar prin HTTPS', 'ok' => config('session.secure') === true,
                'fix' => 'În .env pune SESSION_SECURE_COOKIE=true.'],
            ['label' => 'Sesiunile sunt criptate în baza de date', 'ok' => (bool) config('session.encrypt'),
                'fix' => 'În .env pune SESSION_ENCRYPT=true.'],
            ['label' => 'Cheia aplicației este setată', 'ok' => strlen($key) >= 40,
                'fix' => 'APP_KEY lipsește din .env. Generează una cu „php artisan key:generate” (o singură dată, la instalare).'],
            ['label' => 'Tokenul de instalare a fost scos', 'ok' => (string) config('vitim.setup_token') === '',
                'fix' => 'După crearea primului administrator, șterge linia SETUP_TOKEN din .env.'],
            ['label' => 'Toată echipa VITIM are autentificare în doi pași', 'ok' => $staffWithout === 0,
                'fix' => $staffWithout.' cont(uri) din echipă nu au încă autentificarea în doi pași activă. Ea li se cere la următoarea intrare.'],
            ['label' => 'Fișierul de verificare a fost șters din public/', 'ok' => ! is_file(public_path('verificare.php')),
                'fix' => 'Șterge public/verificare.php din File Manager. Este folosit doar la instalare.'],
            ['label' => 'Conturile clienților cu autentificare în doi pași: '.$clientsWith.' din '.$clients, 'ok' => $clients === 0 || $clientsWith === $clients,
                'fix' => 'Recomandă clienților să o activeze din „Contul meu”. Nu este obligatorie pentru ei.'],
        ];
    }
}
