<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel penjaga anti akun bodong: catatan batas laju pendaftaran dan
 * kirim ulang email verifikasi. Di produksi Vercel tabel yang sama juga
 * dibuat idempoten oleh App\Support\DatabaseSetup.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('auth_attempts')) {
            Schema::create('auth_attempts', function (Blueprint $table) {
                $table->id();
                $table->string('key_hash', 64)->index();
                $table->timestamp('created_at')->index();
            });
        }

        if (!Schema::hasTable('email_verification_sends')) {
            Schema::create('email_verification_sends', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamp('created_at')->index();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verification_sends');
        Schema::dropIfExists('auth_attempts');
    }
};
