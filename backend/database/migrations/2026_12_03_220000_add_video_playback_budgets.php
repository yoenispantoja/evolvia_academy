<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_sessions', function (Blueprint $t): void {
            $t->decimal('playback_budget_seconds', 12, 3)->default(0);
            $t->decimal('credited_seconds', 12, 3)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('learning_sessions', fn (Blueprint $t) => $t->dropColumn(['playback_budget_seconds', 'credited_seconds']));
    }
};
