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
        // Apenas mapeando a estrutura existente, como não temos controle de criação real,
        // garantimos que o Schema::create não crashe se a tabela existir.

        if (!Schema::hasTable('Departamento')) {
            Schema::create('Departamento', function (Blueprint $table) {
                $table->id();
                $table->string('Nome');
            });
        }

        if (!Schema::hasTable('Especialidade')) {
            Schema::create('Especialidade', function (Blueprint $table) {
                $table->id();
                $table->string('Nome');
            });
        }

        if (!Schema::hasTable('Enfermaria')) {
            Schema::create('Enfermaria', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ID_Departamento');
                $table->integer('Capacidade');
            });
        }

        if (!Schema::hasTable('Pessoa')) {
            Schema::create('Pessoa', function (Blueprint $table) {
                $table->string('CPF')->primary();
                $table->string('Nome');
                $table->string('Sexo');
                $table->date('Data_Nascimento');
                $table->string('Endereco');
                $table->string('Email');
                $table->string('RG');
            });
        }

        if (!Schema::hasTable('Pessoa_Telefone')) {
            Schema::create('Pessoa_Telefone', function (Blueprint $table) {
                $table->string('Pessoa_CPF');
                $table->string('Telefone');
            });
        }

        if (!Schema::hasTable('Paciente')) {
            Schema::create('Paciente', function (Blueprint $table) {
                $table->string('Pessoa_CPF')->primary();
                $table->string('Tipo_Sanguineo');
                $table->text('Historico_Doencas')->nullable();
            });
        }

        if (!Schema::hasTable('Medico')) {
            Schema::create('Medico', function (Blueprint $table) {
                $table->string('Pessoa_CPF')->primary();
                $table->string('CRM');
                $table->unsignedBigInteger('ID_Departamento');
            });
        }

        if (!Schema::hasTable('E_Especializado')) {
            Schema::create('E_Especializado', function (Blueprint $table) {
                $table->string('Medico_CPF');
                $table->unsignedBigInteger('ID_Especialidade');
            });
        }

        if (!Schema::hasTable('Enfermeiro')) {
            Schema::create('Enfermeiro', function (Blueprint $table) {
                $table->string('Pessoa_CPF')->primary();
                $table->string('COREN');
                $table->unsignedBigInteger('ID_Enfermaria');
            });
        }

        if (!Schema::hasTable('Consulta')) {
            Schema::create('Consulta', function (Blueprint $table) {
                $table->id();
                $table->date('Data');
                $table->time('Hora');
                $table->string('Motivo');
                $table->string('CPF_Paciente');
            });
        }

        if (!Schema::hasTable('Triagem')) {
            Schema::create('Triagem', function (Blueprint $table) {
                $table->unsignedBigInteger('ID_Consulta')->primary();
                $table->string('Urgencia'); // Vermelho/Laranja/Amarelo/Verde/Azul
            });
        }

        if (!Schema::hasTable('Internacao')) {
            Schema::create('Internacao', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('ID_Enfermaria');
                $table->string('CPF_Enfermeiro');
                $table->string('CPF_Paciente');
                $table->dateTime('Previsao_Alta')->nullable();
            });
        }

        if (!Schema::hasTable('Medicamento')) {
            Schema::create('Medicamento', function (Blueprint $table) {
                $table->id();
                $table->string('Nome');
            });
        }

        if (!Schema::hasTable('E_Receitado')) {
            Schema::create('E_Receitado', function (Blueprint $table) {
                $table->unsignedBigInteger('ID_Consulta');
                $table->unsignedBigInteger('ID_Medicamento');
                $table->integer('Quantidade')->nullable();
                $table->string('Frequencia')->nullable();
                $table->string('Duracao')->nullable();
            });
        }

        if (!Schema::hasTable('Exame')) {
            Schema::create('Exame', function (Blueprint $table) {
                $table->id();
                $table->string('CPF_Paciente');
                $table->string('CPF_Medico');
            });
        }

        if (!Schema::hasTable('Log_Internacao')) {
            Schema::create('Log_Internacao', function (Blueprint $table) {
                $table->id();
                $table->text('Acao');
                $table->timestamp('Data_Acao')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Se a migration for revertida, ela não deve dropar as tabelas legadas para evitar perda de dados
    }
};
