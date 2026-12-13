<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('sia_app_storage')) {
            return;
        }

        Schema::create('sia_app_storage', function (Blueprint $table) {
            $table->string('storage_key', 160)->primary();
            $table->jsonb('payload');
            $table->timestampTz('updated_at')->useCurrent();
        });
    }

    public function down(): void
    {
        // This table may predate Laravel and contain application data.
    }
};
