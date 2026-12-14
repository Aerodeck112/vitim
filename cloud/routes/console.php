<?php

use Illuminate\Support\Facades\Schedule;

/*
| Pe cPanel există un singur cron, la fiecare minut:
|   cd ~/vitim-ai && php artisan vitim:deploy && php artisan schedule:run
| vitim:deploy rulează separat, înainte: la o instalare nouă creează tabelele (inclusiv cache-ul
| de care depinde scheduler-ul). Tot restul pornește de aici (fără procese permanente).
*/

// coada rulează în bucăți sub un minut, ca să nu depășească limitele hostingului
Schedule::command('queue:work --stop-when-empty --max-time=50 --tries=3')->everyMinute()->withoutOverlapping(2);

Schedule::command('vitim:events')->everyMinute()->withoutOverlapping(5);
Schedule::command('vitim:campaigns')->everyMinute()->withoutOverlapping(10);
Schedule::command('vitim:flows')->everyMinute()->withoutOverlapping(10);
Schedule::command('vitim:announcements')->everyFiveMinutes()->withoutOverlapping(30);
Schedule::command('vitim:predictions')->dailyAt('04:41')->withoutOverlapping(60);

Schedule::command('vitim:backup')->dailyAt('03:17')->withoutOverlapping(60);
Schedule::command('auth:clear-resets')->daily();

// auditul SEO / securitate / legal: câteva site-uri la 5 minute, fiecare o dată pe zi
Schedule::command('vitim:audit')->everyFiveMinutes()->withoutOverlapping(30);

// agenții învață din site-uri: câteva zeci de pagini pe minut, la prima instalare și apoi săptămânal
Schedule::command('vitim:learn')->everyMinute()->withoutOverlapping(10);
Schedule::command('vitim:backups-check')->hourly()->withoutOverlapping(30);

// agentul de monitorizare al echipei VITIM: rezumatul de dimineață și alertele critice noi
Schedule::command('vitim:monitor')->everyFifteenMinutes()->withoutOverlapping(30);

// actualizările automate ale pluginurilor: noaptea, un site la 10 minute, fiecare o dată pe săptămână
Schedule::command('vitim:maintain')->everyTenMinutes()->withoutOverlapping(20);

// agentul de social media: planul săptămânii (duminica) și postarea zilei (dimineața)
Schedule::command('vitim:social')->hourlyAt(7)->withoutOverlapping(30);

// agentul de clasament: pozițiile din Google (Search Console), câteva site-uri la 10 minute, fiecare o dată pe zi
Schedule::command('vitim:rankings')->everyTenMinutes()->withoutOverlapping(20);
