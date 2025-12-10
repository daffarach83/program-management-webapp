<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->timestamps();
            $table->date('due_date')->nullable()->after('category_id');
            $table->string('status')->default('pending')->after('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
