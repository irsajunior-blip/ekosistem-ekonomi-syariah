<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('readiness_scores')) {
            Schema::create('readiness_scores', function (Blueprint $table) {
                $table->id(); $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedSmallInteger('skor'); $table->string('kategori');
                $table->json('jawaban')->nullable(); $table->timestamps();
            });
        }
        if (!Schema::hasTable('haul_reminders')) {
            Schema::create('haul_reminders', function (Blueprint $table) {
                $table->id(); $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
                $table->date('tanggal_mulai'); $table->date('jatuh_tempo');
                $table->string('mulai_hijriah')->nullable(); $table->string('jatuh_tempo_hijriah')->nullable();
                $table->decimal('harta', 20, 2)->default(0); $table->decimal('nisab', 20, 2)->nullable();
                $table->decimal('zakat', 20, 2)->default(0); $table->boolean('wajib')->default(false);
                $table->timestamps();
            });
        }
    }
    public function down(): void { Schema::dropIfExists('haul_reminders'); Schema::dropIfExists('readiness_scores'); }
};
