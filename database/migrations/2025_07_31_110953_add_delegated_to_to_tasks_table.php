<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan kolom delegated_to ke tabel tasks.
     */
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedBigInteger('delegated_to')->nullable()->after('is_completed');
            $table->foreign('delegated_to')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Hapus kolom delegated_to jika rollback.
     */
    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['delegated_to']);
            $table->dropColumn('delegated_to');
        });
    }
};
