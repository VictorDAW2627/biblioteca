<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('new_notes', function (Blueprint $table) {
            $table->id();
            $table -> string("title");
            $table -> text("description");
            $table -> boolean("done");
            $table -> date("deadline")->default(date('2026-12-04'));
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('new_notes');
    }
};
