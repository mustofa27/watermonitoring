<?php

namespace Tests\Feature;

use App\Models\Tandon;
use App\Models\TandonReading;
use App\Models\User;
use App\Models\WaterUsage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TandonReadingTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_deletes_only_the_selected_tandons_readings(): void
    {
        $this->withSession(['user' => User::factory()->create()]);

        $tandon = Tandon::create([
            'name' => 'Tank A',
            'type' => 'PUSAT',
            'cross_section_area' => 1,
            'height_max' => 3,
            'height_min' => 0.5,
            'height_warning' => 1,
        ]);
        $otherTandon = Tandon::create([
            'name' => 'Tank B',
            'type' => 'PUSAT',
            'cross_section_area' => 1,
            'height_max' => 3,
            'height_min' => 0.5,
            'height_warning' => 1,
        ]);

        $reading = TandonReading::create([
            'tandon_id' => $tandon->id,
            'water_height' => 2,
            'water_volume' => 2,
            'recorded_at' => now(),
        ]);
        $otherReading = TandonReading::create([
            'tandon_id' => $otherTandon->id,
            'water_height' => 2,
            'water_volume' => 2,
            'recorded_at' => now(),
        ]);
        $usage = WaterUsage::create([
            'tandon_id' => $tandon->id,
            'usage_date' => today(),
            'volume_used' => 1,
        ]);

        $response = $this->delete(route('tandon-readings.delete-all', $tandon));

        $response->assertRedirect(route('tandon-readings.index', $tandon));
        $this->assertDatabaseMissing('tandon_readings', ['id' => $reading->id]);
        $this->assertDatabaseHas('tandon_readings', ['id' => $otherReading->id]);
        $this->assertDatabaseHas('water_usages', ['id' => $usage->id]);
    }
}
