
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('branch_id')
                  ->constrained('branches');

            $table->foreignId('department_id')
                  ->constrained('departments');

            $table->foreignId('job_title_id')
                  ->constrained('job_titles');
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['branch_id']);
            $table->dropForeign(['department_id']);
            $table->dropForeign(['job_title_id']);

            $table->dropColumn([
                'branch_id',
                'department_id',
                'job_title_id',
            ]);
        });
    }
};
