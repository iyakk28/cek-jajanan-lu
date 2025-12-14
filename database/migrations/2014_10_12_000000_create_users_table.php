<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Primary key column
            $table->string('name'); // Name column
            $table->string('email')->unique(); // Email column, unique
            $table->timestamp('email_verified_at')->nullable(); // Email verification timestamp
            $table->string('password'); // Password column
            $table->rememberToken(); // Remember token column
            $table->timestamps(); // Timestamps columns (created_at and updated_at)
        });

        Schema::create("password_reset_tokens",function(Blueprint $table){
            $table->string('email')->primary(); // Primary key column
            $table->string('token'); // Token column
            $table->timestamp('created_at')->nullable(); // Created at timestamp
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary(); // Primary key column
            $table->foreignId('user_id')->nullable()->index(); // Foreign key to users table
            $table->string('ip_address', 45)->nullable();   // IP address column
            $table->text('user_agent')->nullable();  // User agent column
            $table->longText('payload');          // Payload column
            $table->integer('last_activity')->index();  // Last activity timestamp
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('users'); 
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
