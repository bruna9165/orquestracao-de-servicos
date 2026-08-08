<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Frontend - Projeto Preparatório</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen font-sans text-slate-800 p-4">
    
    <?php
        $ambiente = getenv('APP_ENV');
        if (!$ambiente) {
            $ambiente = 'Não definido';
        }
    ?>
    
    <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl overflow-hidden p-8 border border-slate-100">
        
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-indigo-100 rounded-full mb-4 shadow-sm">
                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Projeto Final Preparatório</h1>
            <p class="text-sm text-slate-500 mt-2 font-medium">Arquitetura Docker Compose</p>
        </div>

        <div class="space-y-4">
            <div class="bg-indigo-50 p-4 rounded-xl flex items-center justify-between border border-indigo-100">
                <span class="font-semibold text-indigo-900">Ambiente Atual:</span>
                <span class="px-4 py-1 bg-indigo-600 text-white rounded-full text-sm font-bold shadow-md tracking-wide uppercase">
                    <?php echo htmlspecialchars($ambiente); ?>
                </span>
            </div>

            <div class="bg-emerald-50 p-4 rounded-xl border border-emerald-100 flex items-start">
                <svg class="w-6 h-6 text-emerald-500 mt-0.5 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-emerald-800 text-sm font-medium leading-relaxed">
                    O frontend está rodando em um contêiner separado (usando a dupla Nginx e PHP-FPM).
                </p>
            </div>
        </div>

        <div class="mt-8 space-y-3">
            <a href="http://localhost:8000/docs" target="_blank" class="w-full flex items-center justify-center px-4 py-3 border border-transparent text-base font-semibold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 transition-all duration-200 shadow-lg shadow-indigo-200 hover:-translate-y-0.5">
                Acessar Documentação da API
                <svg class="ml-2 -mr-1 w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                </svg>
            </a>
            
            <a href="http://localhost:8080/api/info" target="_blank" class="w-full flex items-center justify-center px-4 py-3 border-2 border-slate-200 text-base font-semibold rounded-xl text-slate-700 bg-white hover:bg-slate-50 hover:border-slate-300 transition-all duration-200">
                Testar Rota da API via Proxy Reverso
            </a>
        </div>
    </div>
</body>
</html>