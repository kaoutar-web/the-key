<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('agent_id')->nullable()->after('id');

            // Clé étrangère vers la table agents
            $table->foreign('agent_id')
                ->references('id')
                ->on('agents')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Supprimer la contrainte étrangère d'abord
            $table->dropForeign(['agent_id']);
            $table->dropColumn('agent_id');
        });
    }
};
