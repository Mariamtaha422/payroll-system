<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emp_salaries', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('empID');
            $table->unsignedBigInteger('salaryMonthID');
            $table->decimal('salaryAmount', 10, 2);

            $table->foreign('empID')
                ->references('id')
                ->on('employees')
                ->cascadeOnDelete();

            $table->foreign('salaryMonthID')
                ->references('id')
                ->on('salary_months')
                ->cascadeOnDelete();

            $table->unique(['empID', 'salaryMonthID']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emp_salaries');
    }
};
