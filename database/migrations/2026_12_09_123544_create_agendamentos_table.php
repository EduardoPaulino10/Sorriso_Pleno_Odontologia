
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agendamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained('pacientes');
            $table->date('data');
            $table->time('horario_inicio');
            $table->time('horario_fim');
            $table->string('cadeira')->default('Cadeira 1');
            $table->decimal('valor_total', 10, 2)->default(0);
            $table->enum('status', [
                'pendente',
                'confirmado',
                'concluido',
                'cancelado'
            ])->default('pendente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agendamentos');
    }
};
