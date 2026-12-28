
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    public function up(): void
    {
        Schema::table('attempts', function (Blueprint $table) {
            if (! Schema::hasColumn('attempts', 'correct_answers')) {
                $table->unsignedInteger('correct_answers')->default(0);
            }

            if (! Schema::hasColumn('attempts', 'wrong_answers')) {
                $table->unsignedInteger('wrong_answers')->default(0);
            }

            if (! Schema::hasColumn('attempts', 'unanswered')) {
                $table->unsignedInteger('unanswered')->default(0);
            }

            if (! Schema::hasColumn('attempts', 'obtained_marks')) {
                $table->decimal('obtained_marks', 8, 2)->default(0);
            }

            if (! Schema::hasColumn('attempts', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('attempts', function (Blueprint $table) {
            $table->dropColumn([
                'correct_answers',
                'wrong_answers',
                'unanswered',
                'obtained_marks',
                'submitted_at',
            ]);
        });
    }
};
