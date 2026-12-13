<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'voter_type')) {
                $table->string('voter_type', 20)->default('student')->after('nim')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'voter_type')) {
                $table->dropIndex(['voter_type']);
                $table->dropColumn('voter_type');
            }
        });
    }
};
