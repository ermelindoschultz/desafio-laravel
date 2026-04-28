<?php

use App\Models\Vehicle;

it('lists vehicles', function () {
    Vehicle::factory()->count(12)->create();

    $this->getJson('/api/vehicles')
        ->assertOk()
        ->assertJsonCount(10, 'data')
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonPath('per_page', 10);
});

it('creates a vehicle', function () {
    $payload = [
        'brand' => 'Honda',
        'model' => 'Civic',
        'year' => 2025,
        'color' => 'White',
        'plate' => 'DEF-5678',
    ];

    $this->postJson('/api/vehicles', $payload)
        ->assertCreated()
        ->assertJsonFragment($payload);

    $this->assertDatabaseHas('vehicles', $payload);
});

it('shows a vehicle', function () {
    $vehicle = Vehicle::query()->create([
        'brand' => 'Ford',
        'model' => 'Focus',
        'year' => 2023,
        'color' => 'Blue',
        'plate' => 'GHI-9012',
    ]);

    $this->getJson("/api/vehicles/{$vehicle->id}")
        ->assertOk()
        ->assertJsonFragment([
            'id' => $vehicle->id,
            'plate' => 'GHI-9012',
        ]);
});

it('updates a vehicle', function () {
    $vehicle = Vehicle::query()->create([
        'brand' => 'Chevrolet',
        'model' => 'Onix',
        'year' => 2022,
        'color' => 'Gray',
        'plate' => 'JKL-3456',
    ]);

    $this->putJson("/api/vehicles/{$vehicle->id}", [
        'color' => 'Red',
        'year' => 2024,
    ])
        ->assertOk()
        ->assertJsonFragment([
            'id' => $vehicle->id,
            'color' => 'Red',
            'year' => 2024,
        ]);

    $this->assertDatabaseHas('vehicles', [
        'id' => $vehicle->id,
        'color' => 'Red',
        'year' => 2024,
    ]);
});

it('deletes a vehicle', function () {
    $vehicle = Vehicle::query()->create([
        'brand' => 'Volkswagen',
        'model' => 'Golf',
        'year' => 2021,
        'color' => 'Silver',
        'plate' => 'MNO-7890',
    ]);

    $this->deleteJson("/api/vehicles/{$vehicle->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('vehicles', [
        'id' => $vehicle->id,
    ]);
});

it('validates required fields when creating a vehicle', function () {
    $this->postJson('/api/vehicles', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['brand', 'model', 'year', 'plate']);
});