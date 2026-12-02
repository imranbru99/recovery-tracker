<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recovery_days', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->string('soreness');
            $table->boolean('slept')->default(false);
            $table->boolean('train')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recovery_days');
    }
};
