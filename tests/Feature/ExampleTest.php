<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Unduh CV');
        $response->assertSee('Jelajahi');
        $response->assertDontSee('Hubungi Saya');
        $response->assertDontSee('Keahlian Utama');
        $response->assertDontSee('Tautan Cepat');
        $response->assertDontSee('Catatan Ngoding');
    }

    public function test_about_redirects_to_the_combined_home_page(): void
    {
        $this->get('/about')->assertRedirect('/');
    }

    public function test_the_standalone_cv_page_has_been_removed(): void
    {
        $this->get('/cv')->assertNotFound();
    }

    public function test_contact_form_sends_email_without_storing_a_dashboard_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'message' => 'Halo, ini pesan uji.',
        ]);

        $response->assertRedirect('/contact');
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('messages', ['email' => 'test@example.com']);
    }
}
