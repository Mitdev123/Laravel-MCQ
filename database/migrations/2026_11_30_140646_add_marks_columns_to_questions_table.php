<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Schema::table('questions', function (Blueprint $table) {
        //     $table->decimal('marks', 8, 2)->default(1);
        //     $table->decimal('negative_marks', 8, 2)->default(0);
        //     $table->string('question_type')->default('single');
        // });
    }

    public function down(): void
    {
        // Schema::table('questions', function (Blueprint $table) {
        //     $table->dropColumn([
        //         'marks',
        //         'negative_marks',
        //         'question_type'
        //     ]);
        // });
    }
};
