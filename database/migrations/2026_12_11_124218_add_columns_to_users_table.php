<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->unique()->after('id');
            $table->foreignId('vaitro_id')->after('password')->constrained('vaitro');
            $table->foreignId('giangvien_id')->nullable()->unique()->after('vaitro_id')
                ->constrained('giangvien')->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['vaitro_id']);
            $table->dropForeign(['giangvien_id']);
            $table->dropColumn(['username', 'vaitro_id', 'giangvien_id']);
        });
    }
};