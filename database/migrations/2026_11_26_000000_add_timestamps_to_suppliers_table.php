<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add created_at / updated_at if the old suppliers table does not have them.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('suppliers', 'created_at')) {
            Schema::table('suppliers', function (Blueprint $table) {
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        //
    }
};
