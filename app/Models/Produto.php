<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use InvalidArgumentException;

class Produto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'descricao',
        'preco',
        'quantidade',
    ];

    /**
     * Calcula o valor total em estoque (preço × quantidade).
     */
    public function getValorTotalEstoqueAttribute(): float
    {
        return (float) $this->preco * $this->quantidade;
    }

    /**
     * Verifica se possui estoque igual ou superior ao mínimo informado.
     */
    public function temEstoqueMinimo(int $minimo): bool
    {
        return $this->quantidade >= $minimo;
    }

    /**
     * Aplica um desconto percentual ao preço.
     * Retorna o novo preço com 2 casas decimais.
     * Lança exceção caso o percentual seja inválido.
     */
    public function aplicarDesconto(float $percentual): float
    {
        if ($percentual < 0 || $percentual > 100) {
            throw new InvalidArgumentException('Percentual de desconto deve estar entre 0 e 100.');
        }

        $novoPreco = $this->preco * (1 - $percentual / 100);

        return round($novoPreco, 2);
    }
}
