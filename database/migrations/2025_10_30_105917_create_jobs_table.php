<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Employer;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Employer::class);
            $table->string('title');
            $table->integer('salary');
            $table->text('description');
            $table->string('location');
            $table->string('schedule')->default('Full Time');
            $table->string('url')->nullable();
            $table->boolean('featured')->default(false);
            $table->enum('category', [
                'Web Development', 
                'Graphic Development', 
                'Embedded', 'Management', 
                'AI/ML', 
                'DevOps', 
                'Other'])->default('Other');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
