<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('creator_work', function (Blueprint $table) {
            $table->foreignId('creator_id')->constrained()->cascadeOnDelete();
            $table->foreignId('work_id')->constrained()->cascadeOnDelete();

            $table->primary(['creator_id', 'work_id']);
            // PK gabungan sudah meng-index creator_id; index ini untuk Work::creators().
            $table->index('work_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('creator_work');
    }
};
