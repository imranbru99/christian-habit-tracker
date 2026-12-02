<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rule_checks', function (Blueprint $table) {
            $table->id();
            $table->string('rule_name');
            $table->date('checked_on')->nullable();
            $table->boolean('kept')->default(false);
            $table->string('slip');
            $table->unsignedInteger('streak')->default(0);
            $table->string('sphere');
            $table->text('examen')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rule_checks');
    }
};
