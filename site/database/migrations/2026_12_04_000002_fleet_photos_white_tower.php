<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * New fleet photos in Thessaloniki (White Tower, plates blanked) instead of the island beach photos.
 * Only the cars listed here change; the others keep their photos.
 */
return new class extends Migration
{
    public const PHOTOS = [
        'panda' => ['panda-wt1'],
        'picanto' => ['picanto-wt1', 'picanto-wt2'],
        'aygo' => ['aygo-wt1', 'aygo-wt2'],
        'fiat500' => ['fiat500-wt1', 'fiat500-wt2', 'fiat500-4'],
        'fiat500a' => ['fiat500-wt1', 'fiat500-wt2', 'fiat500-4'],
        'c3' => ['c3-wt1', 'c3-wt2'],
        'clio' => ['clio-wt1', 'clio-wt2'],
        'tipo' => ['tipo-wt1', 'tipo-wt2', 'tipo-wt3'],
    ];

    public function up(): void
    {
        foreach (self::PHOTOS as $slug => $files) {
            $vehicle = DB::table('vehicles')->where('slug', $slug)->first();
            if (! $vehicle) {
                continue;
            }
            DB::table('vehicle_photos')->where('vehicle_id', $vehicle->id)->delete();
            foreach ($files as $i => $file) {
                DB::table('vehicle_photos')->insert([
                    'vehicle_id' => $vehicle->id,
                    'path' => "images/fleet/{$file}.webp",
                    'alt' => $vehicle->name,
                    'sort_order' => $i,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
            DB::table('vehicles')->where('id', $vehicle->id)->update(['photo_position' => '50% 65%']);
        }
    }

    public function down(): void
    {
    }
};
