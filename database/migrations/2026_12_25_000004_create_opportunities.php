<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('opportunities', function (Blueprint $t) {
 $t->id(); $t->foreignId('company_id')->constrained()->cascadeOnDelete(); $t->string('title'); $t->text('description');
 $t->string('type', 20); $t->string('city')->nullable(); $t->string('status', 20)->default('draft'); $t->date('deadline')->nullable();
 $t->timestamps(); $t->softDeletes();
 $t->index(['status', 'type', 'city']); $t->index(['company_id', 'status']); });
 if (DB::getDriverName() === 'mysql') { Schema::table('opportunities', fn (Blueprint $t) => $t->fullText(['title', 'description'])); }
    }

    public function down(): void
    {
Schema::dropIfExists('opportunities');
    }
};
