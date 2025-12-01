<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BarangRouteTest extends TestCase
{
    use RefreshDatabase;
    /** @test */
    public function barang_route_returns_ok_and_shows_heading()
    {
        $response = $this->get('/barang');

        $response->assertStatus(200);
        $response->assertSee('Daftar Barang');
    }
}
