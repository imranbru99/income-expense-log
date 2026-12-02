<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_flow_rows', function (Blueprint $table) {
            $table->id();
            $table->string('kind');
            $table->string('label');
            $table->decimal('amount', 12, 2)->default(0);
            $table->date('on_date')->nullable();
            $table->string('source');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_flow_rows');
    }
};
