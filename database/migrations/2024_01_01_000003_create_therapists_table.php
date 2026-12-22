<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('therapists', function (Blueprint $table) {
            $table->id();
            $table->string('therapist_name');
            $table->string('contact', 15);
            $table->string('specialization');
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('therapists'); }
};
