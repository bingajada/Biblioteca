<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('emprestimos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('livro_id');
            $table->unsignedBigInteger('utilizador_id');
            $table->date('data_emprestimo')->nullable();
            $table->boolean('devolvido')->default(0);
            $table->timestamps();

            if (Schema::hasTable('livros')) {
                $table->foreign('livro_id')->references('id')->on('livros')->onDelete('cascade');
            }
            if (Schema::hasTable('utilizadores')) {
                $table->foreign('utilizador_id')->references('id')->on('utilizadores')->onDelete('cascade');
            }
        });
    }

    public function down()
    {
        Schema::dropIfExists('emprestimos');
    }
};
