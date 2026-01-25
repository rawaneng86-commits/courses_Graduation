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
        Schema::create('plan_requests', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('user_id'); // الربط باليوزر
    $table->string('plan'); // اسم الخطة: Free / Pro / Yearly
    $table->string('whatsapp'); // رقم واتس
    $table->enum('status', ['pending','approved','rejected'])->default('pending');
   
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plan_requests');
    }
};
