<?php

use App\Models\User;
use App\Models\Todolist;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('todolist_members', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Todolist::class);
            $table->foreignIdFor(User::class);
            $table->timestamps();
            $table->unique(['todolist_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todolist_members');
    }
};
