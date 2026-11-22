<?php

use App\Models\User;

beforeEach(function () {
    $this->seed();
});

test('route beranda returns success and contains navbar and heading 1', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get('/beranda');

    $response->assertStatus(200);
    $response->assertSee('Perpusda Sleman');
    $response->assertSee('Ini adalah beranda');
});

test('route buku returns success and contains navbar and heading 1', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get('/buku');

    $response->assertStatus(200);
    $response->assertSee('Perpusda Sleman');
    $response->assertSee('Ini adalah buku');
    $response->assertSee('Laskar Pelangi');
    $response->assertSee('Bumi Manusia');
    $response->assertSee('Filosofi Teras');
});

test('route tentang-kami returns success and contains navbar and heading 1', function () {
    $this->actingAs(User::factory()->create());

    $response = $this->get('/tentang-kami');

    $response->assertStatus(200);
    $response->assertSee('Perpusda Sleman');
    $response->assertSee('Ini adalah tentang kami');
});
