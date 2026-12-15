<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('hrd_insentif_import_batches')) {
            Schema::create('hrd_insentif_import_batches', function (Blueprint $table) {
                $table->id();
                $table->string('kode_batch', 25)->unique();
                $table->unsignedBigInteger('id_user');
                $table->string('duplicate_action', 20)->default('update');
                $table->integer('total_inserted')->default(0);
                $table->integer('total_updated')->default(0);
                $table->integer('total_skipped')->default(0);
                $table->string('status', 20)->default('active'); // active | cancelled
                $table->unsignedBigInteger('cancelled_by')->nullable();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('hrd_insentif_import_batch_items')) {
            Schema::create('hrd_insentif_import_batch_items', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('batch_id');
                $table->string('kode_insentif', 20)->index();
                $table->string('action', 20); // inserted | updated
                $table->json('old_data')->nullable();
                $table->timestamps();

                $table->foreign('batch_id')
                    ->references('id')
                    ->on('hrd_insentif_import_batches')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('hrd_insentif_import_batch_items');
        Schema::dropIfExists('hrd_insentif_import_batches');
    }
};
