<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('visitor_charts')) {
            return;
        }

        Schema::create('visitor_charts', function (Blueprint $table) {
            $table->id();
            $table->date('visit_date')->index();
            $table->string('ip', 45);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitor_charts');
    }
};
