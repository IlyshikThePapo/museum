<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('veterans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('set null');
            $table->string('last_name');
            $table->string('first_name');
            $table->string('patronymic')->nullable();
            $table->date('birth_date')->nullable();
            $table->date('death_date')->nullable();
            $table->string('rank')->nullable();
            $table->string('military_branch')->nullable();
            $table->text('feat_description');
            $table->text('awards')->nullable();
            $table->string('photo_url')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->enum('type', ['veteran', 'personality'])->default('veteran');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('veterans');
    }
};