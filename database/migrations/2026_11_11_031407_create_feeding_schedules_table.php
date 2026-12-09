<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feeding_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('device_id')->constrained()->cascadeOnDelete();
            $table->string('label')->nullable();
            $table->time('feed_time');
            $table->unsignedSmallInteger('duration_ms')->default(1000);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['device_id', 'feed_time']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feeding_schedules');
    }
};