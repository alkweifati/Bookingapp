<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('apartments', function (Blueprint $table) {
        $table->id();

        $table->foreignId('owner_id')
              ->constrained('users')
              ->cascadeOnDelete();

        $table->string('title');
        $table->text('description');

        $table->string('city');
        $table->string('area');
        
        $table->unsignedTinyInteger('rooms')
        ->default(2);

        $table->unsignedTinyInteger('bathrooms')
        ->default( 1);

        $table->decimal('price_per_night', 10, 2);

        $table->enum('status', ['pending', 'approved', 'rejected'])
              ->default('pending');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('apartments');
    }
};
