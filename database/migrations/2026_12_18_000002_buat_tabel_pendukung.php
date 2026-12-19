<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Membuat 12 tabel yang dipakai aplikasi tetapi belum punya migrasi:
 * post_gallery, activity_log, menu, contact, divisi, anggota,
 * periode_pendaftaran, pendaftaran, jenis_berkas, berkas_pendaftaran,
 * form_fields, dan pendaftaran_config.
 */
return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('post_gallery')) {
            Schema::create('post_gallery', function (Blueprint $t) {
                $t->id('id_gallery');
                $t->unsignedBigInteger('id_post');
                $t->string('image_path', 255);
                $t->string('description', 255)->nullable();
                $t->foreign('id_post')->references('id_post')->on('posts')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('activity_log')) {
            Schema::create('activity_log', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('user_id')->nullable();
                $t->string('user_name', 100)->nullable();
                $t->string('action', 50);
                $t->text('description')->nullable();
                $t->string('model_type', 100)->nullable();
                $t->unsignedBigInteger('model_id')->nullable();
                $t->string('ip_address', 50)->nullable();
                $t->text('user_agent')->nullable();
                $t->dateTime('created_at')->nullable();
            });
        }

        if (!Schema::hasTable('menu')) {
            Schema::create('menu', function (Blueprint $t) {
                $t->id('id_menu');
                $t->string('menu_label', 255);
                $t->unsignedBigInteger('id_menu_parent')->default(0);
                $t->string('link', 255)->nullable();
            });
        }

        if (!Schema::hasTable('contact')) {
            Schema::create('contact', function (Blueprint $t) {
                $t->id('id_contact');
                $t->string('email', 100)->nullable();
                $t->string('no_hp', 20)->nullable();
                $t->text('alamat')->nullable();
                $t->string('instagram', 100)->nullable();
                $t->string('linkedin', 100)->nullable();
                $t->string('tiktok', 100)->nullable();
                $t->string('youtube', 100)->nullable();
                $t->string('x', 100)->nullable();
            });
        }

        if (!Schema::hasTable('divisi')) {
            Schema::create('divisi', function (Blueprint $t) {
                $t->id('id_divisi');
                $t->string('nama_divisi', 100);
            });
        }

        if (!Schema::hasTable('anggota')) {
            Schema::create('anggota', function (Blueprint $t) {
                $t->id('id_anggota');
                $t->unsignedBigInteger('id_user');
                $t->unsignedBigInteger('id_divisi');
                $t->string('jabatan', 100);
                $t->string('periode', 20);
                $t->string('foto', 255)->nullable();
                $t->integer('no_urut')->nullable();
                $t->string('link', 255)->nullable();
                $t->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
                $t->foreign('id_divisi')->references('id_divisi')->on('divisi');
            });
        }

        if (!Schema::hasTable('periode_pendaftaran')) {
            Schema::create('periode_pendaftaran', function (Blueprint $t) {
                $t->id('id_periode');
                $t->string('tahun_ajaran', 20);
                $t->string('nama_periode', 50);
                $t->date('tanggal_mulai');
                $t->date('tanggal_selesai');
                $t->boolean('is_active')->default(0);
                $t->integer('kuota')->default(0);
                $t->text('deskripsi')->nullable();
            });
        }

        if (!Schema::hasTable('pendaftaran')) {
            // Kolom isian lain ditambahkan otomatis oleh menu Form Fields di panel admin.
            Schema::create('pendaftaran', function (Blueprint $t) {
                $t->id('id_pendaftaran');
                $t->unsignedBigInteger('id_periode')->nullable();
                $t->string('status', 20)->default('menunggu');
                $t->dateTime('tanggal_daftar')->nullable();
                $t->string('nama', 100)->nullable();
                $t->string('email', 100)->nullable();
                $t->string('nim', 20)->nullable();
                $t->string('no_hp', 20)->nullable();
                $t->string('divisi', 100)->nullable();
                $t->foreign('id_periode')->references('id_periode')->on('periode_pendaftaran')->nullOnDelete();
            });
        }

        if (!Schema::hasTable('jenis_berkas')) {
            Schema::create('jenis_berkas', function (Blueprint $t) {
                $t->id('id_jenis');
                $t->string('nama_jenis', 100);
                $t->boolean('is_required')->default(0);
                $t->string('file_type', 20);
                $t->integer('max_size');
            });
        }

        if (!Schema::hasTable('berkas_pendaftaran')) {
            Schema::create('berkas_pendaftaran', function (Blueprint $t) {
                $t->id('id_berkas');
                $t->unsignedBigInteger('id_pendaftaran');
                $t->unsignedBigInteger('id_jenis');
                $t->string('file_path', 255);
                $t->foreign('id_pendaftaran')->references('id_pendaftaran')->on('pendaftaran')->onDelete('cascade');
                $t->foreign('id_jenis')->references('id_jenis')->on('jenis_berkas')->onDelete('cascade');
            });
        }

        if (!Schema::hasTable('form_fields')) {
            Schema::create('form_fields', function (Blueprint $t) {
                $t->id('id_field');
                $t->string('field_name', 50);
                $t->string('field_label', 100);
                $t->string('field_type', 20);
                $t->text('field_options')->nullable();
                $t->boolean('is_required')->default(0);
                $t->string('placeholder', 255)->nullable();
                $t->integer('sort_order')->default(0);
                $t->boolean('is_active')->default(1);
            });
        }

        if (!Schema::hasTable('pendaftaran_config')) {
            Schema::create('pendaftaran_config', function (Blueprint $t) {
                $t->integer('id_config')->primary();
                $t->boolean('is_open')->default(0);
                $t->text('welcome_text')->nullable();
                $t->text('closing_text')->nullable();
                $t->dateTime('updated_at')->nullable();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('pendaftaran_config');
        Schema::dropIfExists('form_fields');
        Schema::dropIfExists('berkas_pendaftaran');
        Schema::dropIfExists('jenis_berkas');
        Schema::dropIfExists('pendaftaran');
        Schema::dropIfExists('periode_pendaftaran');
        Schema::dropIfExists('anggota');
        Schema::dropIfExists('divisi');
        Schema::dropIfExists('contact');
        Schema::dropIfExists('menu');
        Schema::dropIfExists('activity_log');
        Schema::dropIfExists('post_gallery');
    }
};
