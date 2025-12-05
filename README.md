# Sistema de Controle de Produtos – Qualidade de Software

Este projeto foi desenvolvido para a disciplina **Qualidade de Software** e tem como objetivo aplicar boas práticas de desenvolvimento e **testes automatizados** em um sistema Web utilizando **Laravel** e **PHPUnit**.

---

## ✅ Funcionalidades do Sistema

- Listagem de produtos com paginação
- Cadastro de novos produtos
- Edição de produtos existentes
- Exclusão de produtos
- Busca de produtos pelo nome
- Cálculo de valor total em estoque por produto (preço × quantidade)

---

## 🛠 Tecnologias Utilizadas

- PHP
- Laravel
- PHPUnit
- Banco de dados (SQLite/MySQL)
- Blade (views)

---

## 🧪 Testes Automatizados

Os testes foram organizados em:

### Testes Unitários (`tests/Unit/ProdutoTest.php`)

Focados na classe `Produto`:

- Cálculo do valor total em estoque (`valor_total_estoque`)
- Cálculo com quantidade ou preço igual a zero
- Verificação de estoque mínimo (`temEstoqueMinimo`)
- Aplicação de desconto no preço (`aplicarDesconto`)
- Exceção para percentuais de desconto inválidos

### Testes de Integração (`tests/Feature/ProdutoIntegrationTest.php` e `tests/Feature/ProdutoSearchAndValidationTest.php`)

Focados no fluxo da aplicação:

- Listagem de produtos
- Criação de produtos válidos
- Atualização de produtos válidos
- Exclusão de produtos
- Busca de produtos pelo nome
- Validação de dados ao criar/editar produtos
- Paginação da lista de produtos

### Teste de Resposta Inicial (`tests/Feature/ExampleTest.php`)

- Verifica se a rota inicial (`/`) responde corretamente com redirecionamento para a área principal do sistema.

---

## ▶️ Como Executar o Projeto

```bash
composer install

cp .env.example .env
php artisan key:generate

# Configurar o banco de dados no .env

php artisan migrate

php artisan serve
