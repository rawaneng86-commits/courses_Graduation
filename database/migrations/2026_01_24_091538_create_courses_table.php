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
        Schema::create('courses', function (Blueprint $table) {
            $table->id();


        $table->string('title');              // اسم الكورس
        $table->text('description');          // وصف الكورس

        $table->string('thumbnail')
      ->default('images/1676397363029.gif');


        $table->enum('type', ['free', 'paid'])
              ->default('free');              // مجاني / مدفوع

        $table->decimal('price', 8, 2)
              ->nullable();                   // السعر (للمدفوع)

        $table->string('video_link')->nullable(); // رابط الفيديو

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};
