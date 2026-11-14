<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->text('problem')->nullable()->after('description');
            $table->text('goal')->nullable()->after('problem');
            $table->string('tech_stack')->nullable()->after('goal');
            $table->string('role')->nullable()->after('tech_stack');
            $table->text('features')->nullable()->after('role');
            $table->string('demo_link')->nullable()->after('github_link');
            $table->text('documentation')->nullable()->after('demo_link');
            $table->text('detail')->nullable()->after('documentation');
            $table->text('user_feedback')->nullable()->after('detail');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn([
                'problem', 'goal', 'tech_stack', 'role', 'features',
                'demo_link', 'documentation', 'detail', 'user_feedback',
            ]);
        });
    }
};
