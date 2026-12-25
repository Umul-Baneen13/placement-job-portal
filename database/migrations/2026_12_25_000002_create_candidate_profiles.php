<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('candidate_profiles', function (Blueprint $t) {
 $t->id(); $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
 $t->string('headline')->nullable(); $t->string('city')->nullable(); $t->unsignedTinyInteger('experience_years')->default(0);
 $t->json('education')->nullable(); $t->json('experience')->nullable(); $t->timestamps();
 $t->index(['city', 'experience_years']); });
    }

    public function down(): void
    {
Schema::dropIfExists('candidate_profiles');
    }
};
