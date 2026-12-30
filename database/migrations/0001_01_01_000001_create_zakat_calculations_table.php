<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('zakat_calculations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('jenis');
            $table->decimal('harga_emas', 18, 2);
            $table->decimal('dasar', 20, 2);
            $table->decimal('nisab', 20, 2);
            $table->boolean('wajib')->default(false);
            $table->decimal('zakat', 20, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_calculations');
    }
};
