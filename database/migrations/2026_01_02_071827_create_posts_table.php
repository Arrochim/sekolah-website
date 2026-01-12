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
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->enum('type', ['berita', 'artikel'])->index();
        $table->string('title');
        $table->string('slug')->unique();
        $table->string('img')->nullable();          // biar blade kamu tetap pakai key 'img'
        $table->string('excerpt')->nullable();
        $table->longText('content');
        $table->string('date')->nullable();         // biar blade kamu tetap pakai key 'date'
        $table->boolean('is_published')->default(true);
        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
