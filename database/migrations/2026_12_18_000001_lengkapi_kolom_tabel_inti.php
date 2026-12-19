<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Melengkapi kolom pada tabel inti yang dibuat oleh migrasi awal
 * (users, post_category, posts, comments, settings) supaya sesuai dengan
 * yang dipakai model dan controller.
 */
return new class extends Migration
{
    public function up()
    {
        $mysql = DB::getDriverName() === 'mysql';

        // users: kolom reset password dan remember token
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'reset_token')) {
                $table->string('reset_token', 255)->nullable();
            }
            if (!Schema::hasColumn('users', 'reset_token_expires')) {
                $table->dateTime('reset_token_expires')->nullable();
            }
            if (!Schema::hasColumn('users', 'remember_token')) {
                $table->string('remember_token', 100)->nullable();
            }
        });
        if ($mysql) {
            DB::statement('ALTER TABLE users MODIFY tanggal_daftar DATE NULL');
        }

        // post_category: kategori bertingkat
        if (!Schema::hasColumn('post_category', 'parent_id')) {
            Schema::table('post_category', function (Blueprint $table) {
                $table->unsignedBigInteger('parent_id')->nullable()->after('category_name');
                $table->index('parent_id');
            });
        }

        // posts: soft delete dan penyesuaian tipe kolom
        if (!Schema::hasColumn('posts', 'deleted_at')) {
            Schema::table('posts', function (Blueprint $table) {
                $table->softDeletes();
            });
        }
        if ($mysql) {
            DB::statement('ALTER TABLE posts MODIFY date_published DATETIME NULL');
            DB::statement('ALTER TABLE posts MODIFY featured_image_path VARCHAR(255) NULL');
            DB::statement("ALTER TABLE posts MODIFY post_type ENUM('post','page') NOT NULL DEFAULT 'post'");
            DB::statement("ALTER TABLE posts MODIFY status ENUM('draft','publish','pending') NOT NULL DEFAULT 'draft'");
        }

        // comments: moderasi dan balasan admin
        Schema::table('comments', function (Blueprint $table) {
            if (!Schema::hasColumn('comments', 'reply')) {
                $table->text('reply')->nullable();
            }
            if (!Schema::hasColumn('comments', 'reply_by')) {
                $table->string('reply_by', 100)->nullable();
            }
            if (!Schema::hasColumn('comments', 'reply_date')) {
                $table->dateTime('reply_date')->nullable();
            }
            if (!Schema::hasColumn('comments', 'is_replied')) {
                $table->boolean('is_replied')->default(0);
            }
            if (!Schema::hasColumn('comments', 'status')) {
                $table->string('status', 10)->default('pending');
            }
        });
        if ($mysql) {
            DB::statement('ALTER TABLE comments MODIFY tanggal DATETIME NULL');
        }

        // settings: primary key id_setting dan kolom pengaturan
        if (Schema::hasColumn('settings', 'id') && !Schema::hasColumn('settings', 'id_setting') && $mysql) {
            DB::statement('ALTER TABLE settings CHANGE id id_setting BIGINT UNSIGNED NOT NULL AUTO_INCREMENT');
        }
        Schema::table('settings', function (Blueprint $table) {
            if (!Schema::hasColumn('settings', 'setting_key')) {
                $table->string('setting_key', 100)->unique()->after('id_setting');
            }
            if (!Schema::hasColumn('settings', 'setting_value')) {
                $table->text('setting_value')->nullable();
            }
            if (!Schema::hasColumn('settings', 'setting_type')) {
                $table->string('setting_type', 20)->nullable();
            }
        });
    }

    public function down()
    {
        // Perubahan bersifat melengkapi skema; tidak dibatalkan satu per satu.
    }
};
