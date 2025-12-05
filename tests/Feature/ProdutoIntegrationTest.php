<?php

namespace Tests\Feature;

use App\Models\Produto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdutoIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_produtos()
    {
        Produto::factory()->count(3)->create();

        $response = $this->get('/produtos');

        $response->assertStatus(200);
        $response->assertSee('Lista de Produtos');
    }

    public function test_cria_produto_com_sucesso()
    {
        $dados = [
            'nome' => 'Produto Teste',
            'descricao' => 'Descrição de teste',
            'preco' => 50.00,
            'quantidade' => 10,
        ];

        $response = $this->post('/produtos', $dados);

        $response->assertRedirect('/produtos');
        $this->assertDatabaseHas('produtos', ['nome' => 'Produto Teste']);
    }

    public function test_atualiza_produto_com_sucesso()
    {
        $produto = Produto::factory()->create();

        $novosDados = [
            'nome' => 'Produto Atualizado',
            'descricao' => 'Descrição atualizada',
            'preco' => 99.90,
            'quantidade' => 5,
        ];

        $response = $this->put("/produtos/{$produto->id}", $novosDados);

        $response->assertRedirect('/produtos');
        $this->assertDatabaseHas('produtos', ['nome' => 'Produto Atualizado']);
    }

    public function test_deleta_produto_com_sucesso()
    {
        $produto = Produto::factory()->create();

        $response = $this->delete("/produtos/{$produto->id}");

        $response->assertRedirect('/produtos');
        $this->assertDatabaseMissing('produtos', ['id' => $produto->id]);
    }
}
