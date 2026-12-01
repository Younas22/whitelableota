<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Roles for admin-panel users. A role is a list of sidebar modules (config/admin_modules.php)
 * the user may open. The "administrator" role is a system role with access to everything.
 * No foreign keys: several legacy tables are MyISAM.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('description', 255)->nullable();
            $table->text('permissions')->nullable();          // JSON array of module keys
            $table->boolean('is_system')->default(false);     // administrator: cannot be edited or deleted
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->nullable()->after('user_type')->index();
        });

        $now = now();
        $all = array_keys(config('admin_modules.modules', []));
        $roles = [
            ['administrator', 'Administrator', 'Full access to every section, including users and roles.', [], true],
            ['staff', 'Staff', 'Day-to-day work: leads, customers, sales and content. No settings, vault or users.',
                array_values(array_diff($all, ['credentials', 'users', 'settings_website', 'settings_email'])), false],
            ['blog-editor', 'Blog Editor', 'Writes and publishes blog posts.', ['blog'], false],
        ];
        foreach ($roles as [$slug, $name, $desc, $perms, $system]) {
            DB::table('roles')->insert([
                'name' => $name, 'slug' => $slug, 'description' => $desc,
                'permissions' => json_encode($perms), 'is_system' => $system,
                'created_at' => $now, 'updated_at' => $now,
            ]);
        }

        // Give existing panel users the role that matches what they could do before.
        $id = fn ($slug) => DB::table('roles')->where('slug', $slug)->value('id');
        DB::table('users')->where('user_type', 'admin')->update(['role_id' => $id('administrator')]);
        DB::table('users')->where('user_type', 'agent')->update(['role_id' => $id('staff')]);
        DB::table('users')->where('user_type', 'blog_editor')->update(['role_id' => $id('blog-editor')]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role_id']);
            $table->dropColumn('role_id');
        });
        Schema::dropIfExists('roles');
    }
};
