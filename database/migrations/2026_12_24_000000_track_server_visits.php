<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servers', function (Blueprint $table) {
            $table->timestamp('tracking_started_at')->nullable();
            $table->unsignedInteger('player_record')->nullable();
        });

        Schema::create('server_visits', function (Blueprint $table) {
            $table->unsignedInteger('server_id');
            $table->char('player_hash', 64);
            $table->dateTime('first_seen_at');
            $table->dateTime('last_seen_at');
            $table->primary(['server_id', 'player_hash']);
            $table->index(['server_id', 'last_seen_at']);
            $table->foreign('server_id')->references('id')->on('servers')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_visits');
        Schema::table('servers', function (Blueprint $table) {
            $table->dropColumn(['tracking_started_at', 'player_record']);
        });
    }
};
