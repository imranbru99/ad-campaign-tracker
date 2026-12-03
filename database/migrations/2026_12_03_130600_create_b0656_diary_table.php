<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0656_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->string('location_name');
            $table->boolean('closed_flag')->default(false);
            $table->string('witness_name');
            $table->string('next_step');
            $table->date('happened_on')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0656_diary');
    }
};
