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
        Schema::create('liburuak', function (Blueprint $table) {
            $table->id();
            $table->string('izenburua');
            $table->string('isbn', 13)->unique();
            $table->unsignedInteger('orrialdeak');
            $table->decimal('prezioa', 8, 2);
            $table->boolean('eskuragarri')->default(true);
            $table->string('azala')->nullable();
            $table->foreignId('generoa_id')->constrained('generoak')->restrictOnDelete();
            $table->foreignId('egilea_id')->nullable()->constrained('egileak')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('liburuak');
    }
};
