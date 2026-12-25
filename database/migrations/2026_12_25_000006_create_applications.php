<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
Schema::create('applications', function (Blueprint $t) {
 $t->id(); $t->foreignId('opportunity_id')->constrained()->cascadeOnDelete();
 $t->foreignId('candidate_id')->constrained('candidate_profiles')->cascadeOnDelete();
 $t->string('status', 20)->default('submitted'); $t->text('cover_letter')->nullable(); $t->timestamps();
 $t->unique(['opportunity_id', 'candidate_id']); $t->index(['candidate_id', 'status']); });
 Schema::create('application_status_histories', function (Blueprint $t) {
 $t->id(); $t->foreignId('application_id')->constrained()->cascadeOnDelete(); $t->string('from_status', 20)->nullable();
 $t->string('to_status', 20); $t->foreignId('changed_by')->constrained('users'); $t->string('note')->nullable();
 $t->timestamp('created_at')->useCurrent(); $t->index(['application_id', 'created_at']); });
    }

    public function down(): void
    {
Schema::dropIfExists('application_status_histories'); Schema::dropIfExists('applications');
    }
};
