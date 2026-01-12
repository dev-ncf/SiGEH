<!DOCTYPE html>
<html lang="pt-mz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EDIS - Gestão Verde</title>
    
    <!-- Tailwind CSS (Via CDN para prototipagem rápida) -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Fontes: Inter (Interface) e DM Serif Display (Toque Clássico/Papel) -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // Paleta "Medical Paper" (Verdes e Cremes)
                        medical: {
                            50: '#f2f9f6', // Fundo Principal (Menta Papel Suave)
                            100: '#e0f2eb', // Fundo Secundário
                            200: '#bce3d4', // Bordas Suaves
                            300: '#8ecfb5', // Bordas Fortes
                            700: '#0f766e', // Verde Hospitalar (Botões/Destaques)
                            800: '#115e59', // Texto Secundário
                            900: '#134e4a', // Tinta Principal (Verde Petróleo Profundo)
                        },
                        // Cores Manchester (Mantidas para segurança clínica)
                        triage: {
                            red: '#dc2626',
                            orange: '#ea580c',
                            yellow: '#ca8a04',
                            green: '#16a34a',
                            blue: '#2563eb',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['DM Serif Display', 'serif'],
                    },
                    boxShadow: {
                        'paper': '0 2px 4px rgba(19, 78, 74, 0.05), 0 1px 2px rgba(19, 78, 74, 0.1)', // Sombra esverdeada sutil
                        'card': '0 1px 0 0 rgba(19,78,74,0.1), 0 0 0 1px rgba(19,78,74,0.05)',
                    }
                }
            }
        }
    </script>

    <style>
        /* CSS Puro para Scrollbars personalizadas (Verdes) */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: #f2f9f6; }
        ::-webkit-scrollbar-thumb { background: #bce3d4; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #8ecfb5; }

        /* Textura de papel sutil no fundo */
        body {
            background-color: #f2f9f6;
            background-image: radial-gradient(#115e59 0.5px, transparent 0.5px);
            background-size: 24px 24px;
            background-blend-mode: soft-light;
            opacity: 0.98; /* Suaviza o grid */
        }
        
        /* Classe utilitária para esconder/mostrar modal sem Alpine */
        .modal-hidden { display: none; }
        .modal-flex { display: flex; }
    </style>
</head>
<body class="text-medical-900 font-sans antialiased h-screen flex overflow-hidden selection:bg-medical-200 selection:text-medical-900">

    <!-- SIDEBAR (Verde Escuro - Estilo Prontuário Antigo) -->
    <aside class="w-20 md:w-64 bg-medical-800 text-white flex flex-col justify-between shadow-lg z-20 transition-all duration-300">
        <div>
            <!-- Logo Area -->
            <div class="h-16 flex items-center justify-center border-b border-medical-700 bg-medical-900">
                <div class="flex items-center space-x-3 px-4">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.384-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    <span class="font-serif text-xl tracking-wider hidden md:block">EDIS<span class="text-medical-300 text-sm align-top">mz</span></span>
                </div>
            </div>

            <!-- Navegação -->
            <nav class="mt-6 px-2 space-y-2">
                <!-- Item Ativo -->
                <a href="#" class="group flex items-center space-x-3 px-3 py-3 bg-medical-700 rounded border-l-4 border-white shadow-md transition-all">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 01-2-2h-2a2 2 0 01-2 2"></path></svg>
                    <span class="font-medium hidden md:block">Fluxo Geral</span>
                </a>
                
                <!-- Item Inativo -->
                <a href="#" class="group flex items-center space-x-3 px-3 py-3 text-medical-200 hover:bg-medical-700 hover:text-white rounded border-l-4 border-transparent hover:border-medical-300 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span class="font-medium hidden md:block">Admissão</span>
                </a>

                <a href="#" class="group flex items-center space-x-3 px-3 py-3 text-medical-200 hover:bg-medical-700 hover:text-white rounded border-l-4 border-transparent hover:border-medical-300 transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                    <span class="font-medium hidden md:block">Triagem</span>
                </a>
            </nav>
        </div>

        <!-- Footer Sidebar -->
        <div class="p-4 border-t border-medical-700 bg-medical-900 md:block hidden">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-full bg-medical-200 text-medical-900 flex items-center justify-center font-serif font-bold border-2 border-medical-700">
                    DM
                </div>
                <div>
                    <p class="text-sm font-bold text-white">Dr. Matsinhe</p>
                    <p class="text-xs text-medical-300">Coord. Fluxo</p>
                </div>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <main class="flex-1 flex flex-col h-full overflow-hidden bg-medical-50 relative">
        
        <!-- TOPBAR -->
        <header class="bg-white border-b border-medical-200 h-20 px-8 flex justify-between items-center shadow-sm z-10">
            <div>
                <h1 class="font-serif text-3xl text-medical-900 tracking-tight">Painel de Controlo</h1>
                <p class="text-xs font-bold text-medical-700 uppercase tracking-widest flex items-center gap-1">
                    <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
                    Sistema Online • Hospital Central
                </p>
            </div>

            <div class="flex items-center gap-6">
                <!-- Indicador de 24 Horas -->
                <div class="bg-medical-100 border border-medical-200 px-4 py-2 rounded flex flex-col items-end">
                    <span class="text-[10px] font-bold uppercase text-medical-700 tracking-wide">Violação de 24h</span>
                    <span class="text-2xl font-serif font-bold text-triage-red">2</span>
                </div>

                <!-- Botão Vaga Zero (Vanilla JS Trigger) -->
                <button onclick="toggleModal('vagaZeroModal')" class="bg-triage-red hover:bg-red-800 text-white font-bold py-2 px-6 rounded shadow-lg transform hover:scale-105 transition-transform flex items-center gap-2 border-b-4 border-red-900 active:border-b-0 active:translate-y-1">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    VAGA ZERO
                </button>
            </div>
        </header>

        <!-- KANBAN BOARD AREA -->
        <div class="flex-1 overflow-x-auto overflow-y-hidden p-6">
            <div class="flex h-full space-x-6 min-w-max pb-4">

                <!-- COLUNA 1: ADMISSÃO (ESTILO "PAPEL VERDE CLARO") -->
                <div class="w-80 flex flex-col h-full bg-medical-100/50 rounded-lg border border-medical-200">
                    <div class="p-3 border-b border-medical-200 bg-medical-100 rounded-t-lg flex justify-between items-center">
                        <h2 class="font-serif font-bold text-medical-900">1. Admissão</h2>
                        <span class="bg-white text-medical-800 text-xs font-bold px-2 py-1 rounded border border-medical-200">3 Pacientes</span>
                    </div>
                    
                    <div class="p-3 space-y-3 overflow-y-auto flex-1 custom-scrollbar">
                        <!-- Card: Aguardando -->
                        <div class="bg-white p-4 rounded border-l-4 border-medical-300 border-r border-t border-b border-medical-200 shadow-card hover:shadow-paper transition-all cursor-pointer group">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-medical-900 group-hover:text-medical-700">Mondlane, Júlia</h3>
                                <span class="text-xs font-mono text-medical-600">09:30</span>
                            </div>
                            <div class="text-sm text-medical-800 mb-2">Feminino, 28 anos</div>
                            <div class="bg-medical-50 text-medical-700 text-xs px-2 py-1 rounded border border-medical-100 flex items-center gap-1">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Espera: 15 min
                            </div>
                        </div>
                    </div>
                </div>

                <!-- COLUNA 2: TRIAGEM (ESTILO CARD MANCHESTER) -->
                <div class="w-80 flex flex-col h-full bg-medical-100/50 rounded-lg border border-medical-200">
                    <div class="p-3 border-b border-medical-200 bg-medical-100 rounded-t-lg flex justify-between items-center">
                        <h2 class="font-serif font-bold text-medical-900">2. Aguardando Médico</h2>
                        <span class="bg-white text-medical-800 text-xs font-bold px-2 py-1 rounded border border-medical-200">4 Pacientes</span>
                    </div>

                    <div class="p-3 space-y-3 overflow-y-auto flex-1 custom-scrollbar">
                        
                        <!-- Card Laranja -->
                        <div class="bg-white p-4 rounded border-t-4 border-triage-orange border-l border-r border-b border-medical-200 shadow-card relative">
                            <div class="absolute top-2 right-2 w-3 h-3 rounded-full bg-triage-orange"></div>
                            <h3 class="font-bold text-medical-900 mb-1">Chissano, Pedro</h3>
                            <p class="text-xs text-triage-orange font-bold uppercase mb-2">Muito Urgente</p>
                            
                            <p class="text-sm text-medical-800 italic mb-3">"Dor no peito irradiando..."</p>
                            
                            <div class="w-full bg-gray-200 h-1.5 rounded-full overflow-hidden">
                                <div class="bg-triage-orange h-full" style="width: 85%"></div>
                            </div>
                            <div class="flex justify-between mt-1 text-[10px] text-medical-600 font-bold">
                                <span>8 min</span>
                                <span class="text-red-600">Max: 10m</span>
                            </div>
                        </div>

                        <!-- Card Amarelo -->
                        <div class="bg-white p-4 rounded border-t-4 border-triage-yellow border-l border-r border-b border-medical-200 shadow-card relative">
                            <div class="absolute top-2 right-2 w-3 h-3 rounded-full bg-triage-yellow"></div>
                            <h3 class="font-bold text-medical-900 mb-1">Guambe, Sara</h3>
                            <p class="text-xs text-triage-yellow font-bold uppercase mb-2">Urgente</p>
                            <p class="text-sm text-medical-800 italic">Febre alta e tosse</p>
                        </div>

                    </div>
                </div>

                <!-- COLUNA 3: OBSERVAÇÃO (ÁREA CRÍTICA - 24H) -->
                <div class="w-96 flex flex-col h-full bg-white rounded-lg border-2 border-medical-300 shadow-paper">
                    <div class="p-3 border-b border-medical-300 bg-medical-700 rounded-t flex justify-between items-center text-white">
                        <h2 class="font-serif font-bold">3. Em Observação</h2>
                        <span class="bg-medical-900 text-white text-xs font-bold px-2 py-1 rounded">5 Ativos</span>
                    </div>

                    <div class="p-3 space-y-3 overflow-y-auto flex-1 custom-scrollbar bg-medical-50">
                        
                        <!-- ALERTA DE VIOLAÇÃO (VERMELHO SOBRE VERDE) -->
                        <div class="bg-red-50 p-4 rounded border-2 border-red-400 shadow-md">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-red-900 text-lg">Macuacua, Jorge</h3>
                                <span class="bg-red-600 text-white text-xs font-bold px-2 py-1 rounded animate-pulse">! 25h 10m</span>
                            </div>
                            <div class="text-sm text-red-800 mb-2">
                                <span class="font-bold">Status:</span> Violação CFM 2.077/14
                            </div>
                            <div class="grid grid-cols-2 gap-2 mt-3">
                                <button class="bg-white border border-red-300 text-red-700 text-xs font-bold py-2 rounded hover:bg-red-100">Ver Ficha</button>
                                <button class="bg-red-700 text-white text-xs font-bold py-2 rounded hover:bg-red-800">Alta/Transf.</button>
                            </div>
                        </div>

                        <!-- Card Verde (Normal) -->
                        <div class="bg-white p-4 rounded border border-medical-200 shadow-card">
                            <div class="flex justify-between items-start mb-2">
                                <h3 class="font-bold text-medical-900">Tembe, Luís</h3>
                                <span class="bg-medical-100 text-medical-700 text-xs font-bold px-2 py-1 rounded">4h Permanência</span>
                            </div>
                            <p class="text-sm text-medical-800 mb-2">Hidratação venosa em curso.</p>
                            <div class="flex items-center gap-2 mt-2 pt-2 border-t border-medical-100">
                                <div class="w-6 h-6 rounded-full bg-medical-200 flex items-center justify-center text-[10px] font-bold text-medical-800">DR</div>
                                <span class="text-xs text-medical-600">Dr. Ricardo</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- COLUNA 4: ALTA/TRANSFERÊNCIA -->
                <div class="w-80 flex flex-col h-full bg-medical-100/30 rounded-lg border border-medical-200 border-dashed">
                    <div class="p-3 border-b border-medical-200 bg-transparent rounded-t-lg">
                        <h2 class="font-serif font-bold text-medical-800">4. Disposição</h2>
                    </div>
                    <div class="p-3 space-y-3 overflow-y-auto flex-1 custom-scrollbar">
                        <div class="bg-white/60 p-4 rounded border border-medical-200 grayscale opacity-75 hover:grayscale-0 hover:opacity-100 transition-all">
                            <h3 class="font-bold text-medical-900">Nhantumbo, E.</h3>
                            <p class="text-xs text-medical-700">Aguardando transporte (Ambulância)</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- MODAL VAGA ZERO (Vanilla JS puro) -->
        <div id="vagaZeroModal" class="modal-hidden fixed inset-0 bg-medical-900/80 backdrop-blur-sm z-50 items-center justify-center p-4">
            <div class="bg-white rounded-lg shadow-2xl max-w-lg w-full border-t-8 border-red-600 p-6 transform transition-all scale-100">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-serif font-bold text-red-700 flex items-center gap-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        Acionamento Vaga Zero
                    </h2>
                    <button onclick="toggleModal('vagaZeroModal')" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>
                
                <p class="text-gray-700 mb-4 font-medium">Este recurso deve ser utilizado APENAS para risco iminente de morte conforme Resolução CFM.</p>
                
                <form action="/vaga-zero" method="POST" class="space-y-4">
                    <!-- @csrf no Laravel real -->
                    <div>
                        <label class="block text-sm font-bold text-medical-900 mb-1">Nome do Paciente</label>
                        <input type="text" class="w-full border-2 border-medical-200 rounded p-2 focus:border-red-500 focus:outline-none bg-medical-50" placeholder="Digite o nome...">
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-medical-900 mb-1">Médico Solicitante</label>
                        <input type="text" class="w-full border-2 border-medical-200 rounded p-2 focus:border-red-500 focus:outline-none bg-medical-50" value="Dr. Matsinhe (Logado)" readonly>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-medical-900 mb-1">Justificativa Clínica (Obrigatório)</label>
                        <textarea class="w-full border-2 border-medical-200 rounded p-2 h-24 focus:border-red-500 focus:outline-none bg-medical-50" placeholder="Descreva o quadro clínico crítico..."></textarea>
                    </div>

                    <div class="flex gap-3 pt-4">
                        <button type="button" onclick="toggleModal('vagaZeroModal')" class="flex-1 bg-gray-200 text-gray-800 font-bold py-3 rounded hover:bg-gray-300">Cancelar</button>
                        <button type="submit" class="flex-1 bg-red-600 text-white font-bold py-3 rounded hover:bg-red-700 shadow-lg">CONFIRMAR VAGA ZERO</button>
                    </div>
                </form>
            </div>
        </div>

    </main>

    <!-- SCRIPT VANILLA JS (Sem frameworks) -->
    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal.classList.contains('modal-hidden')) {
                modal.classList.remove('modal-hidden');
                modal.classList.add('modal-flex');
            } else {
                modal.classList.remove('modal-flex');
                modal.classList.add('modal-hidden');
            }
        }

        // Fechar modal ao clicar fora (Overlay)
        window.onclick = function(event) {
            const modal = document.getElementById('vagaZeroModal');
            if (event.target == modal) {
                toggleModal('vagaZeroModal');
            }
        }
    </script>
</body>
</html>