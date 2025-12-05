<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de Produtos</title>

    {{-- Vite --}}
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-50 text-gray-900 min-h-screen">

    {{-- Cabeçalho --}}
    <header class="bg-blue-600 text-white p-4 shadow">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Sistema de Produtos</h1>
            <nav>
                <a href="{{ route('produtos.index') }}" class="hover:underline">Produtos</a>
            </nav>
        </div>
    </header>

    {{-- Conteúdo --}}
    <main class="container mx-auto mt-6">
        @yield('content')
    </main>

    {{-- Rodapé --}}
    <footer class="bg-gray-200 text-gray-700 p-4 mt-10 text-center">
        &copy; {{ date('Y') }} Trabalho de Qualidade
    </footer>

</body>
</html>
