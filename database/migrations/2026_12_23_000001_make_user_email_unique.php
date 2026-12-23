<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * La migrazione originale rendeva unico solo lo username (indice chiamato "email").
 */
return new class extends Migration
{
    public function up(): void
    {
        $duplicates = DB::table('user')->select('email')->groupBy('email')->havingRaw('count(*) > 1')->pluck('email');

        if ($duplicates->isNotEmpty()) {
            throw new RuntimeException(
                'Più utenti hanno la stessa email: '.$duplicates->implode(', ').'. Correggi i duplicati e rilancia la migrazione.'
            );
        }

        Schema::table('user', fn (Blueprint $table) => $table->unique('email', 'user_email_unique'));
    }

    public function down(): void
    {
        Schema::table('user', fn (Blueprint $table) => $table->dropUnique('user_email_unique'));
    }
};
