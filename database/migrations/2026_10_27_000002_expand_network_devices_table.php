<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add new columns to network_devices, migrate device_type → category_id,
     * then drop the old device_type column.
     *
     * SAFE: no existing device rows are deleted. Data is migrated.
     */
    public function up(): void
    {
        // ── 1. Add new columns ───────────────────────────────────────────────
        Schema::table('network_devices', function (Blueprint $table) {
            // category_id replaces device_type – nullable during migration
            $table->unsignedBigInteger('category_id')
                  ->nullable()
                  ->after('device_name');

            // additional device detail fields
            $table->string('manufacturer', 100)->nullable()->after('location');
            $table->string('model_number', 100)->nullable()->after('manufacturer');
            $table->string('serial_number', 100)->nullable()->unique()->after('model_number');
            $table->date('purchase_date')->nullable()->after('serial_number');
            $table->date('warranty_expiry_date')->nullable()->after('purchase_date');
            $table->string('image_path', 500)->nullable()->after('warranty_expiry_date');
            $table->text('description')->nullable()->after('image_path');

            $table->index('category_id');
            $table->index('status');
        });

        // ── 2. Add FK separately (SQLite-safe pattern) ──────────────────────
        Schema::table('network_devices', function (Blueprint $table) {
            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->nullOnDelete();
        });

        // ── 3. Migrate existing device_type → categories + category_id ───────
        // Only runs if the device_type column still exists (i.e., first-time).
        if (Schema::hasColumn('network_devices', 'device_type')) {
            $existingTypes = DB::table('network_devices')
                ->whereNotNull('device_type')
                ->distinct()
                ->pluck('device_type');

            $iconMap = [
                'Router'       => '🌐',
                'Switch'       => '🔗',
                'Modem'        => '📡',
                'Firewall'     => '🛡️',
                'Access Point' => '📶',
            ];

            foreach ($existingTypes as $type) {
                // Insert category only if not already present
                $existingCat = DB::table('categories')->where('name', $type)->first();
                if ($existingCat) {
                    $categoryId = $existingCat->id;
                } else {
                    $categoryId = DB::table('categories')->insertGetId([
                        'name'        => $type,
                        'description' => $type . ' network devices',
                        'icon'        => $iconMap[$type] ?? null,
                        'created_at'  => now(),
                        'updated_at'  => now(),
                    ]);
                }

                DB::table('network_devices')
                    ->where('device_type', $type)
                    ->update(['category_id' => $categoryId]);
            }

            // ── 4. Drop old column ──────────────────────────────────────────
            Schema::table('network_devices', function (Blueprint $table) {
                $table->dropColumn('device_type');
            });
        }
    }

    public function down(): void
    {
        Schema::table('network_devices', function (Blueprint $table) {
            // Restore device_type column
            if (!Schema::hasColumn('network_devices', 'device_type')) {
                $table->string('device_type')->nullable()->after('ip_address');
            }
        });

        // Restore device_type values from category names
        $devices = DB::table('network_devices')
            ->join('categories', 'network_devices.category_id', '=', 'categories.id')
            ->select('network_devices.id', 'categories.name')
            ->get();

        foreach ($devices as $device) {
            DB::table('network_devices')
                ->where('id', $device->id)
                ->update(['device_type' => $device->name]);
        }

        Schema::table('network_devices', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropIndex(['category_id']);
            $table->dropIndex(['status']);
            $table->dropColumn([
                'category_id',
                'manufacturer',
                'model_number',
                'serial_number',
                'purchase_date',
                'warranty_expiry_date',
                'image_path',
                'description',
            ]);
        });
    }
};
