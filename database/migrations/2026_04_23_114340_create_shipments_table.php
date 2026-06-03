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
        Schema::create('shipments', function (Blueprint $table) {
              $table->id();

        $table->string('tracking_number')->unique();

        $table->string('sender_name');
        $table->string('sender_phone');
        $table->text('sender_address');

        $table->string('receiver_name');
        $table->string('receiver_phone');
        $table->text('receiver_address');

        $table->string('from_city');
        $table->string('to_city');

        $table->string('type')->nullable();
        $table->string('weight')->nullable();
        $table->decimal('charges', 10, 2)->nullable();

        $table->string('status')->default('Pending');
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipments');
    }
};
