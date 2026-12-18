<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giangvien', function (Blueprint $table) {
            $table->id();
            $table->string('ma_gv', 10)->unique();
            $table->string('ho_ten', 100);
            $table->string('email')->unique();
            $table->string('so_dien_thoai', 15);
            $table->foreignId('donvi_id')->constrained('donvi');
            $table->foreignId('bangcap_id')->nullable()->constrained('bangcap')->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('giangvien');
    }
};