<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_company(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post('/admin/companies', [
            'name' => 'My Company',
            'email' => 'c@example.com',
            'website' => 'https://example.com',
        ])->assertRedirect('/admin/companies');

        $this->assertDatabaseHas('companies', ['name' => 'My Company']);
    }

    public function test_companies_pagination_shows_second_page_with_11_records(): void
	{
	    $user = User::factory()->create();
	    $this->actingAs($user);

	    for ($i = 1; $i <= 11; $i++) {
	        Company::create([
	            'name' => "Test Company {$i}",
	            'email' => null,
	            'website' => null,
	            'logo' => null,
	        ]);
	    }

	    // Page 1 should contain company 11 and NOT company 1 (as a full cell)
	    $this->get('/admin/companies')
	        ->assertOk()
	        ->assertSee('Test Company 11')
	        ->assertDontSee('>Test Company 1<', false); // avoids matching "Test Company 11"

	    // Page 2 should contain company 1
	    $this->get('/admin/companies?page=2')
	        ->assertOk()
	        ->assertSee('Test Company 1');
	}
}
