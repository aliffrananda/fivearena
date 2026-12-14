<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            // rincian harga
            $table->unsignedInteger('field_price')->default(0)->after('end_hour');
            $table->unsignedInteger('addons_total')->default(0)->after('field_price');
            $table->unsignedInteger('discount')->default(0)->after('addons_total');
            // poin
            $table->unsignedInteger('points_used')->default(0)->after('total_price');
            $table->unsignedInteger('points_earned')->default(0)->after('points_used');
            $table->boolean('points_refunded')->default(false)->after('points_earned');
            // cari lawan
            $table->boolean('is_open_match')->default(false);
            $table->string('team_name')->nullable();
            $table->string('match_note')->nullable();
            $table->foreignId('opponent_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('opponent_team')->nullable();
            // patungan
            $table->unsignedTinyInteger('split_count')->nullable();
            $table->string('split_code')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropForeign(['opponent_id']);
            $table->dropUnique(['split_code']);
            $table->dropColumn([
                'field_price', 'addons_total', 'discount', 'points_used', 'points_earned', 'points_refunded',
                'is_open_match', 'team_name', 'match_note', 'opponent_id', 'opponent_team',
                'split_count', 'split_code',
            ]);
        });
    }
};
