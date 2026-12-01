<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Contact Messages workflow: priority, archive, internal notes, and replies
 * sent from the admin panel (so "replied" and response time are real data).
 * The existing status enum (new/read/replied) is left unchanged.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contacts', function (Blueprint $table) {
            $table->enum('priority', ['normal', 'high', 'urgent'])->default('normal')->after('status');
            $table->timestamp('replied_at')->nullable()->after('priority');   // first reply sent from the panel
            $table->timestamp('archived_at')->nullable()->after('replied_at');
            $table->text('admin_notes')->nullable()->after('archived_at');   // internal only, never emailed
            $table->index(['archived_at', 'status']);
        });

        Schema::create('contact_replies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contact_id')->constrained('contacts')->cascadeOnDelete();
            $table->unsignedBigInteger('user_id')->nullable()->index();        // admin who sent it
            $table->string('to_email');
            $table->string('subject');
            $table->text('body');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_replies');
        Schema::table('contacts', function (Blueprint $table) {
            $table->dropIndex(['archived_at', 'status']);
            $table->dropColumn(['priority', 'replied_at', 'archived_at', 'admin_notes']);
        });
    }
};
