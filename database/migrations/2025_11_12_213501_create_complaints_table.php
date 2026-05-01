<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplaintsTable extends Migration
{
    public function up()
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('user_name');          // kullanıcı adı
            $table->string('title');              // konu
            $table->text('description');          // açıklama
            $table->enum('type', ['complaint', 'suggestion']); // şikayet veya öneri
            $table->enum('status', ['pending', 'read', 'resolved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('complaints');
    }
}