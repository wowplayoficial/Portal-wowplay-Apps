<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A raiz do sistema exige autenticação; visitantes são enviados ao login.
     */
    public function test_visitante_na_raiz_e_redirecionado_para_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }
}
