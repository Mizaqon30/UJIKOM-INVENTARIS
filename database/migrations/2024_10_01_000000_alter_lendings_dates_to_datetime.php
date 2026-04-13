<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lendings', function (Blueprint $table) {
            $table->datetime('date')->change();
            $table->datetime('return_date')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('lendings', function (Blueprint $table) {
            $table->date('date')->change();
            $table->date('return_date')->nullable()->change();
        });
    }
};

