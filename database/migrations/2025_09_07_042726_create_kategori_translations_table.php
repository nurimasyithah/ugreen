<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKategoriTranslationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('kategori_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('kategori')->onDelete('cascade');
            $table->string('nama');
            $table->string('slug');
            $table->string('bahasa', 2); // 'id' atau 'en'
            $table->timestamps();

            // Kombinasi kategori_id dan bahasa harus unik
            $table->unique(['kategori_id', 'bahasa']);
            // Slug juga harus unik per bahasa
            $table->unique(['slug', 'bahasa']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('kategori_translations');
    }
}
