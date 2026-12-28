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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('avatar')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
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


        # OTROS
        Schema::create('usu_modulos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users');
            #
            $table->boolean('servicios')->default(true);
            $table->boolean('inscripciones')->default(false);
            $table->boolean('suscripciones')->default(false);
            $table->boolean('eventos')->default(false);
            $table->boolean('pagos')->default(false);
            $table->boolean('pedidos')->default(false);
            $table->boolean('cobro_tarjeta')->default(false);
            #
            $table->timestamps();
        });


        Schema::create('usu_sub', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users');
            #
            $table->json('stripe_compilance');
            $table->enum('estado', ['active', 'inactive', 'trialing'])->default('trialing');
            #
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
