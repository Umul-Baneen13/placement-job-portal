<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('skills', function (Blueprint $t) { $t->id(); $t->string('name')->unique(); $t->timestamps(); });
 foreach (['candidate_skill' => 'candidate_profile', 'opportunity_skill' => 'opportunity'] as $table => $owner) {
  Schema::create($table, function (Blueprint $t) use ($owner) {
   $t->foreignId($owner.'_id')->constrained()->cascadeOnDelete(); $t->foreignId('skill_id')->constrained()->cascadeOnDelete();
   $t->primary([$owner.'_id', 'skill_id']); }); }
    }

    public function down(): void
    {
Schema::dropIfExists('opportunity_skill'); Schema::dropIfExists('candidate_skill'); Schema::dropIfExists('skills');
    }
};
