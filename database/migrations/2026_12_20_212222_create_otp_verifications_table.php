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
        if (! Schema::hasTable('student_registries') && Schema::hasTable('student_registry')) {
            Schema::rename('student_registry', 'student_registries');
        }

        if (! Schema::hasTable('otp_verifications')) {
            Schema::create('otp_verifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('student_registry_id')
                    ->unique()
                    ->constrained()
                    ->cascadeOnDelete();
                $table->string('code_hash');
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->timestamp('expires_at');
                $table->timestamps();
            });

            return;
        }

        if (! Schema::hasIndex('otp_verifications', ['student_registry_id'], 'unique')) {
            Schema::table('otp_verifications', function (Blueprint $table) {
                $table->unique('student_registry_id');
            });
        }

        $hasStudentRegistryForeignKey = collect(Schema::getForeignKeys('otp_verifications'))
            ->contains(fn (array $foreignKey): bool => $foreignKey['columns'] === ['student_registry_id']
                && $foreignKey['foreign_table'] === 'student_registries'
                && $foreignKey['foreign_columns'] === ['id']
                && $foreignKey['on_delete'] === 'cascade');

        if (! $hasStudentRegistryForeignKey) {
            Schema::table('otp_verifications', function (Blueprint $table) {
                $table->foreign('student_registry_id')
                    ->references('id')
                    ->on('student_registries')
                    ->cascadeOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_verifications');
    }
};
