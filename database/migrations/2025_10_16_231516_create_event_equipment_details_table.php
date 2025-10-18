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
        Schema::create('event_equipment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_detail_id')
                ->constrained('event_details')
                ->cascadeOnDelete();
            $table->foreignId('equipment_id')
                ->nullable()
                ->constrained('equipment')
                ->nullOnDelete();
            $table->text('note')->nullable();
            $table->unsignedSmallInteger('quantity')->default(1);
            $table->unsignedTinyInteger('is_checked')->default(0);
            $table->timestamps();

            $table->unique(['event_detail_id', 'equipment_id'], 'uniq_event_equipment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_equipment_details');
    }
};
