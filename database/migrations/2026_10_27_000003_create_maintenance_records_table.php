<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('network_device_id')
                  ->constrained('network_devices')
                  ->cascadeOnDelete();
            $table->date('maintenance_date');
            $table->text('issue_description');
            $table->text('action_taken')->nullable();
            $table->string('technician_name', 100);
            $table->decimal('repair_cost', 10, 2)->default(0.00);
            $table->enum('status', ['Pending', 'In Progress', 'Completed'])->default('Pending');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('network_device_id');
            $table->index('status');
            $table->index('maintenance_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_records');
    }
};
