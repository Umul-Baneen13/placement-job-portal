<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('companies', function (Blueprint $t) {
 $t->id(); $t->foreignId('user_id')->constrained()->cascadeOnDelete(); $t->string('name'); $t->string('slug')->unique();
 $t->string('city')->nullable(); $t->string('website')->nullable(); $t->timestamp('verified_at')->nullable();
 $t->timestamps(); $t->softDeletes(); });
    }

    public function down(): void
    {
Schema::dropIfExists('companies');
    }
};
