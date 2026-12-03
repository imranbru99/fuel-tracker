<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0458_record', function (Blueprint $table) {
            $table->id();
            $table->string('unit_code');
            $table->string('plate_no');
            $table->boolean('delivered')->default(false);
            $table->text('run_note')->nullable();
            $table->decimal('money_amount', 12, 2)->default(0);
            $table->unsignedInteger('sequence_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0458_record');
    }
};
