<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_revisions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained();
            $table->string('path')->unique();
            $table->string('original_name');
            $table->foreignId('replaced_by')->constrained('users');
            $table->timestamp('replaced_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('document_revisions');
    }
};
