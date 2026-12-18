<?php

namespace Tests\Feature;

use Database\Seeders\LegacyJsonImportSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_store_routes_return_successful_responses(): void
    {
        $this->seed(LegacyJsonImportSeeder::class);

        $this->get('/')->assertStatus(200)->assertSee('DEABLA Zip Hoodie - Love Bombing');
        $this->get('/blog')->assertStatus(200)->assertSee('Cotton Fleece 310 GSM');
        $this->get('/contact?size=XL')->assertStatus(200)->assertSee('Formulir pesanan');
    }
}
