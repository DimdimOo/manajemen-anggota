<?php 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     * Menerapkan pemeriksaan kondisional untuk menghindari error 'Column already exists'.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Kolom NIM: Jika sudah ada di DB, akan dilewati.
            if (!Schema::hasColumn('users', 'nim')) {
                $table->string('nim')->nullable()->after('email');
            }
            
            // Kolom PHONE: Jika sudah ada di DB, akan dilewati.
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable()->after('nim');
            }

            // Kolom ALAMAT: Disamakan dengan nama kolom di DB Anda. Jika sudah ada, dilewati.
            if (!Schema::hasColumn('users', 'alamat')) {
                $table->string('alamat')->nullable()->after('phone');
            }

            // Kolom TANGGAL LAHIR: Jika belum ada, akan ditambahkan.
            if (!Schema::hasColumn('users', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('alamat');
            }
            
            // Kolom TANGGAL BERGABUNG: Jika belum ada, akan ditambahkan.
            if (!Schema::hasColumn('users', 'joined_at')) {
                $table->date('joined_at')->nullable()->after('birth_date');
            }

            // Kolom STATUS AKTIF: Jika sudah ada di DB (sebagai tinyint), akan dilewati.
            if (!Schema::hasColumn('users', 'status_aktif')) {
                // Perhatian: DB Anda sudah memiliki kolom ini. Jika ini dijalankan, ia akan dilewati.
                $table->enum('status_aktif', ['aktif', 'nonaktif', 'cuti'])->default('aktif')->after('joined_at');
            }
            
            // Kolom AVATAR/FOTO PROFIL: Jika belum ada, akan ditambahkan.
            if (!Schema::hasColumn('users', 'avatar')) {
                $table->string('avatar')->nullable()->after('status_aktif');
            }
        });
    }

    /**
     * Batalkan migrasi (Rollback).
     * Menerapkan pemeriksaan kondisional untuk menghindari error 'Column doesn\'t exist'.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop kolom baru yang ditambahkan di up()
            if (Schema::hasColumn('users', 'avatar')) {
                $table->dropColumn('avatar');
            }
            if (Schema::hasColumn('users', 'status_aktif')) {
                $table->dropColumn('status_aktif');
            }
            if (Schema::hasColumn('users', 'joined_at')) {
                $table->dropColumn('joined_at');
            }
            if (Schema::hasColumn('users', 'birth_date')) {
                $table->dropColumn('birth_date');
            }
            // Kolom-kolom yang sudah ada di DB (nim, phone, alamat) tetap aman, tetapi dihapus jika ada.
            if (Schema::hasColumn('users', 'alamat')) {
                $table->dropColumn('alamat');
            }
            if (Schema::hasColumn('users', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::hasColumn('users', 'nim')) {
                $table->dropColumn('nim');
            }
        });
    }
};
