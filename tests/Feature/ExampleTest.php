<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Testa se a página inicial responde com redirecionamento (302).
     */
    public function test_the_application_returns_a_redirect_response(): void
    {
        $response = $this->get('/');

        // A aplicação está retornando 302 (redirect), então validamos isso
        $response->assertStatus(302);
    }
}
