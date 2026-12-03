<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0723_diary', function (Blueprint $table) {
            $table->id();
            $table->string('witness_name');
            $table->string('attachment_ref');
            $table->boolean('public_flag')->default(false);
            $table->string('next_step');
            $table->date('happened_on')->nullable();
            $table->text('entry_body')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0723_diary');
    }
};
