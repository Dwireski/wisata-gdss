<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_halaman_awal_adalah_halaman_publik(): void
    {
        $this->get('/')->assertOk()->assertSee('Masuk sebagai DM');
    }
}
