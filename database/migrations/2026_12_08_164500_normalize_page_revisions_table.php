<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('pagerevisions') && ! Schema::hasTable('page_revisions')) {
            Schema::rename('pagerevisions', 'page_revisions');
        }

        if (
            Schema::hasTable('page_revisions')
            && Schema::hasColumn('page_revisions', 'body ')
            && ! Schema::hasColumn('page_revisions', 'body')
        ) {
            Schema::table('page_revisions', function (Blueprint $table): void {
                $table->renameColumn('body ', 'body');
            });
        }
    }

    public function down(): void
    {
        if (
            Schema::hasTable('page_revisions')
            && Schema::hasColumn('page_revisions', 'body')
            && ! Schema::hasColumn('page_revisions', 'body ')
        ) {
            Schema::table('page_revisions', function (Blueprint $table): void {
                $table->renameColumn('body', 'body ');
            });
        }

        if (Schema::hasTable('page_revisions') && ! Schema::hasTable('pagerevisions')) {
            Schema::rename('page_revisions', 'pagerevisions');
        }
    }
};
