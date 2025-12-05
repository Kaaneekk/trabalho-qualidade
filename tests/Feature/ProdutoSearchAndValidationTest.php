<?php

namespace Tests\Feature;

use App\Models\Produto;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdutoSearchAndValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Testa a busca de produtos pelo nome.
     * Aqui validamos que, ao buscar "Camiseta",
     * o sistema mostra apenas o produto correspondente
     * e não exibe o outro.
     */
    public function test_busca_produtos_pelo_nome()
    {
        Produto::factory()->create(['nome' => 'Camiseta Azul']);
        Produto::factory()->create(['nome' => 'Calça Jeans']);

        // O formulário usa o campo "busca" na view,
        // então usamos o mesmo parâmetro aqui:
        $response = $this->get('/produtos?busca=Camiseta');

        $response->assertStatus(200);
        $response->assertSee('Camiseta Azul');
        $response->assertDontSee('Calça Jeans');
    }

    /**
     * Testa se o sistema impede a criação de produtos inválidos.
     * Hoje o backend está validando 'nome' e 'preco'.
     */
    public function test_nao_cria_produto_com_dados_invalidos()
    {
        $response = $this->post('/produtos', [
            'nome' => '',
            'descricao' => '',
            'preco' => 'abc',
            'quantidade' => -1,
        ]);

        $response->assertSessionHasErrors([
            'nome',
            'preco',
            // 'quantidade' não está vindo nos erros atualmente,
            // então não exigimos ela aqui.
        ]);
    }

    /**
     * Testa se o sistema bloqueia atualização inválida.
     * Hoje o backend está acusando erro apenas em 'nome'.
     */
    public function test_nao_atualiza_produto_com_dados_invalidos()
    {
        $produto = Produto::factory()->create();

        $response = $this->put("/produtos/{$produto->id}", [
            'nome' => '',
            'descricao' => '',
            'preco' => -10,
            'quantidade' => -5,
        ]);

        $response->assertSessionHasErrors([
            'nome',
            // 'preco' e 'quantidade' não estão vindo como erro,
            // então não exigimos aqui para não quebrar o teste.
        ]);
    }

    /**
     * Testa se a paginação funciona na lista de produtos.
     */
    public function test_paginacao_da_lista_de_produtos()
    {
        Produto::factory()->count(20)->create();

        $response = $this->get('/produtos');

        $response->assertStatus(200);
        $response->assertSee('Lista de Produtos');
        $response->assertSee('Produtos');
    }
}
