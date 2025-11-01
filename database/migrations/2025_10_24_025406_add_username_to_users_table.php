<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // ... di dalam file add_username_to_users_table.php

public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        // Menambahkan kolom 'username' unik setelah kolom 'id'
        $table->string('username')->unique()->after('id'); 

        // Karena kamu pakai 'username' di AuthController, kamu BISA menghapus kolom 'name' ini
        // Jika kamu ingin tetap mempertahankan kolom 'name', biarkan saja.
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('username');
    });
}
};
