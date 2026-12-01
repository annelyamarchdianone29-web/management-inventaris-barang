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
        Schema::create('t_asset_in_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_code', 10);
            $table->string('asset_code', 10);
            $table->foreignId('user_id')->constrained('m_users');
            $table->string('status', 3);
            $table->timestamp('moved_at');
            $table->timestamps();
        });
    }

    protected function casts(): array
    {
        return ['moved_at' => 'datetime'];
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('t_asset_in_rooms');
    }
};
