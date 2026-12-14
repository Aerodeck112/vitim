<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            // legătura cu Google Search Console: proprietatea găsită, starea accesului și ultima citire
            $table->json('search_console')->nullable()->after('update_autopilot_result');
            $table->timestamp('rankings_at')->nullable()->after('search_console');
        });
        Schema::create('search_rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organization_id')->constrained()->cascadeOnDelete();
            $table->foreignId('site_id')->constrained()->cascadeOnDelete();
            $table->date('day'); // ultima zi a ferestrei de 7 zile
            $table->string('query', 190)->default(''); // '' = totalul site-ului pe fereastră
            $table->unsignedInteger('clicks')->default(0);
            $table->unsignedInteger('impressions')->default(0);
            $table->decimal('position', 6, 2)->default(0);
            $table->timestamps();
            $table->index(['site_id', 'day']);
            $table->index(['organization_id', 'site_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('search_rankings');
        Schema::table('sites', function (Blueprint $table) {
            $table->dropColumn(['search_console', 'rankings_at']);
        });
    }
};
