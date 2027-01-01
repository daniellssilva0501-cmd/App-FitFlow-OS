<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabelas base do Laravel: utilizadores, recuperação de palavra-passe e sessões.
 * Alterada para o FitFlow OS: login com Google, perfis, estado da conta,
 * fuso horário e data do consentimento (RGPD).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();

            // O login é feito com a conta Google, por isso a palavra-passe é opcional.
            $table->string('password')->nullable();
            $table->string('google_id')->nullable()->unique();
            $table->string('avatar_url')->nullable();

            // Perfil: user (utilizador), nutritionist (nutricionista) ou admin (administrador).
            $table->string('role', 20)->default('user')->index();

            // Estado da conta: active, pending (nutricionista à espera de aprovação) ou rejected.
            $table->string('status', 20)->default('active')->index();

            // As datas são guardadas em UTC; o fuso horário serve para mostrar o plano à hora local.
            $table->string('timezone', 64)->default('Europe/Lisbon');

            // Data em que o utilizador aceitou o tratamento dos dados de saúde (RGPD).
            // Enquanto estiver vazia, a aplicação não guarda dados de saúde.
            $table->timestamp('consent_at')->nullable();

            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};