<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('assignments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('equipment_id')
              ->constrained('equipments')   // ← явно указываем таблицу
              ->cascadeOnDelete();
        $table->foreignId('employee_id')
              ->constrained('employees')
              ->cascadeOnDelete();
        $table->date('issued_at');
        $table->date('returned_at')->nullable();
        $table->text('note')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('assignments');
    }
};
