<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Detail - {{ $project->title }}</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#1f7689",
                        "background-light": "#ffffff",
                        "background-dark": "#191b1f",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        .custom-scrollbar::-webkit-scrollbar { width: 6px; height: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 20px; }
        
        .glass-panel {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body class="bg-background-light text-[#121617] font-display antialiased overflow-hidden selection:bg-primary selection:text-white">

    @php
        $total = $project->comments->count();
        $pos = $project->comments->where('sentiment_label', 'positive')->count();
        $neg = $project->comments->where('sentiment_label', 'negative')->count();
        $neu = $project->comments->where('sentiment_label', 'neutral')->count();
        
        $pos_percent = $total > 0 ? round(($pos / $total) * 100) : 0;
        $neg_percent = $total > 0 ? round(($neg / $total) * 100) : 0;
    @endphp

    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] bg-primary/10 rounded-full blur-[120px]"></div>
        <div class="absolute bottom-[10%] right-[-5%] w-[30%] h-[30%] bg-blue-500/10 rounded-full blur-[100px]"></div>
    </div>

    <div class="relative z-10 flex h-screen w-full flex-row">
        
        <aside class="hidden lg:flex flex-col w-72 h-full glass-panel border-r border-gray-200/50">
            <div class="flex items-center gap-3 p-6">
                <div class="flex items-center justify-center size-10 rounded-xl bg-gradient-to-br from-primary to-emerald-600 shadow-lg shadow-primary/20 text-white">
                    <span class="material-symbols-outlined">analytics</span>
                </div>
                <div class="flex flex-col">
                    <h1 class="text-base font-bold leading-tight tracking-tight">SentimentAI</h1>
                    <p class="text-xs text-gray-500 font-medium">Analytics Pro</p>
                </div>
            </div>
            <nav class="flex flex-col gap-1 px-4 py-4 grow overflow-y-auto">
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-gray-600 hover:bg-gray-100/50 transition-all duration-200 group" href="{{ route('projects.index') }}">
                    <span class="material-symbols-outlined">arrow_back</span>
                    <span class="text-sm font-medium">Back to Dashboard</span>
                </a>
                <div class="h-px w-full bg-gray-200 my-2"></div>
                <a class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary/10 text-primary transition-all duration-200 group" href="#">
                    <span class="material-symbols-outlined filled">pie_chart</span>
                    <span class="text-sm font-semibold">Project Report</span>
                </a>
            </nav>
        </aside>

        <main class="flex-1 flex flex-col h-full overflow-hidden relative">
            
            <header class="flex items-center justify-between px-8 py-6 z-20">
                <div class="max-w-2xl">
                    <h2 class="text-2xl font-bold tracking-tight text-gray-900 truncate">{{ $project->title }}</h2>
                    <a href="{{ $project->url }}" target="_blank" class="text-sm text-blue-500 hover:underline mt-1 flex items-center gap-1">
                        {{ $project->url }} <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                    </a>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase bg-green-100 text-green-700 border border-green-200">
                        {{ $project->status }}
                    </span>
                </div>
            </header>

            <div class="flex-1 overflow-y-auto custom-scrollbar p-8 pt-0 pb-20">
                <div class="max-w-7xl mx-auto flex flex-col gap-6">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="glass-panel p-5 rounded-xl flex flex-col gap-2 shadow-sm hover:translate-y-[-2px] transition-transform duration-300">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">Total Comments</p>
                                <span class="material-symbols-outlined text-primary bg-primary/10 p-1.5 rounded-lg text-lg">comment</span>
                            </div>
                            <h3 class="text-3xl font-bold text-gray-900">{{ $total }}</h3>
                        </div>

                        <div class="glass-panel p-5 rounded-xl flex flex-col gap-2 shadow-sm hover:translate-y-[-2px] transition-transform duration-300">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">Positive</p>
                                <span class="material-symbols-outlined text-emerald-500 bg-emerald-500/10 p-1.5 rounded-lg text-lg">thumb_up</span>
                            </div>
                            <div class="flex items-end gap-3 mt-1">
                                <h3 class="text-3xl font-bold text-gray-900">{{ $pos }}</h3>
                                <span class="text-xs font-bold text-emerald-600 bg-emerald-100 px-2 py-1 rounded-full mb-1">{{ $pos_percent }}%</span>
                            </div>
                        </div>

                        <div class="glass-panel p-5 rounded-xl flex flex-col gap-2 shadow-sm hover:translate-y-[-2px] transition-transform duration-300">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">Negative</p>
                                <span class="material-symbols-outlined text-red-500 bg-red-500/10 p-1.5 rounded-lg text-lg">thumb_down</span>
                            </div>
                            <div class="flex items-end gap-3 mt-1">
                                <h3 class="text-3xl font-bold text-gray-900">{{ $neg }}</h3>
                                <span class="text-xs font-bold text-red-600 bg-red-100 px-2 py-1 rounded-full mb-1">{{ $neg_percent }}%</span>
                            </div>
                        </div>

                        <div class="glass-panel p-5 rounded-xl flex flex-col gap-2 shadow-sm hover:translate-y-[-2px] transition-transform duration-300">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-medium text-gray-500">Neutral</p>
                                <span class="material-symbols-outlined text-gray-500 bg-gray-500/10 p-1.5 rounded-lg text-lg">remove</span>
                            </div>
                            <h3 class="text-3xl font-bold text-gray-900">{{ $neu }}</h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-auto">
                        
                        <div class="glass-panel p-6 rounded-xl shadow-sm flex flex-col justify-center items-center relative lg:col-span-1">
                            <h3 class="text-lg font-bold text-gray-900 absolute top-6 left-6">Model Accuracy</h3>
                            <div class="relative size-40 mt-6">
                                <svg class="size-full" viewBox="0 0 36 36">
                                    <path class="text-gray-200" d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" fill="none" stroke="currentColor" stroke-width="3"></path>
                                    <path class="text-primary transition-all duration-1000 ease-out" 
                                          stroke-dasharray="{{ ($project->accuracy ?? 0) * 100 }}, 100" 
                                          d="M18 2.0845 a 15.9155 15.9155 0 0 1 0 31.831 a 15.9155 15.9155 0 0 1 0 -31.831" 
                                          fill="none" stroke="currentColor" stroke-width="3"></path>
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-4xl font-bold text-gray-900">
                                        {{ round(($project->accuracy ?? 0) * 100) }}%
                                    </span>
                                    <span class="text-xs text-gray-500 uppercase">Confidence</span>
                                </div>
                            </div>
                            <p class="text-sm text-gray-500 text-center mt-4 px-4">Based on SVM Model Evaluation</p>
                        </div>

                        <div class="glass-panel p-6 rounded-xl shadow-sm flex flex-col relative lg:col-span-2">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Confusion Matrix</h3>
                            <div class="flex-1 flex items-center justify-center bg-white/50 rounded-lg p-2 overflow-hidden">
                                @if(file_exists(public_path('storage/reports/confusion_matrix_'.$project->id.'.png')))
                                    <img src="{{ asset('storage/reports/confusion_matrix_'.$project->id.'.png') }}" 
                                         class="h-64 object-contain rounded hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="flex flex-col items-center justify-center text-gray-400 py-10">
                                        <span class="material-symbols-outlined text-4xl mb-2">auto_graph</span>
                                        <p class="text-sm">Matrix will appear after AI Analysis.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 h-auto">
                        <div class="glass-panel p-6 rounded-xl shadow-sm flex flex-col relative">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Sentiment Distribution</h3>
                            <div class="flex-1 flex items-center justify-center bg-white/50 rounded-lg p-4">
                                @if(file_exists(public_path('storage/reports/sentiment_chart_'.$project->id.'.png')))
                                    <img src="{{ asset('storage/reports/sentiment_chart_'.$project->id.'.png') }}" 
                                         class="max-h-64 object-contain hover:scale-105 transition-transform duration-500">
                                @else
                                    <div class="text-gray-400 italic">Chart not available</div>
                                @endif
                            </div>
                        </div>

                        <div class="glass-panel p-6 rounded-xl shadow-sm flex flex-col relative">
                            <h3 class="text-lg font-bold text-gray-900 mb-4">Frequent Topics</h3>
                            <div class="flex-1 flex items-center justify-center bg-white/50 rounded-lg p-4 overflow-hidden">
                                @if(file_exists(public_path('storage/reports/wordcloud_'.$project->id.'.png')))
                                    <img src="{{ asset('storage/reports/wordcloud_'.$project->id.'.png') }}" 
                                         class="w-full object-cover rounded hover:scale-110 transition-transform duration-700">
                                @else
                                    <div class="text-gray-400 italic">WordCloud not available</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="glass-panel rounded-xl shadow-sm flex flex-col overflow-hidden">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900">Analysis Data</h3>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/50 text-gray-500 text-xs uppercase tracking-wider font-semibold">
                                        <th class="px-6 py-4 w-10">#</th>
                                        <th class="px-6 py-4">User</th>
                                        <th class="px-6 py-4 w-1/3">Original Text</th>
                                        <th class="px-6 py-4 w-1/3">Clean Text</th>
                                        <th class="px-6 py-4 text-center">Sentiment</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($comments as $index => $c)
                                    <tr class="hover:bg-primary/5 transition-colors group">
                                        <td class="px-6 py-4 text-xs text-gray-400">{{ $comments->firstItem() + $index }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                <div class="size-6 rounded-full bg-slate-100 flex items-center justify-center text-slate-600">
                                                    <span class="material-symbols-outlined text-[14px]">person</span>
                                                </div>
                                                <span class="text-sm font-semibold text-gray-900 truncate max-w-[150px]">{{ $c->author }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm text-gray-600 line-clamp-2 italic">"{{ Str::limit($c->text_original, 100) }}"</p>
                                        </td>
                                        <td class="px-6 py-4">
                                            <p class="text-sm text-emerald-800 bg-emerald-50/50 p-1 rounded line-clamp-2">{{ Str::limit($c->text_clean, 100) }}</p>
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <select onchange="updateLabel({{ $c->id }}, this.value)" 
                                                    class="text-xs font-bold rounded-full px-3 py-1 border cursor-pointer focus:ring-2 focus:ring-primary outline-none appearance-none
                                                    {{ $c->sentiment_label == 'positive' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : '' }}
                                                    {{ $c->sentiment_label == 'negative' ? 'bg-red-100 text-red-700 border-red-200' : '' }}
                                                    {{ $c->sentiment_label == 'neutral' ? 'bg-gray-100 text-gray-600 border-gray-200' : '' }}">
                                                <option value="positive" {{ $c->sentiment_label == 'positive' ? 'selected' : '' }}>Positive</option>
                                                <option value="neutral" {{ $c->sentiment_label == 'neutral' ? 'selected' : '' }}>Neutral</option>
                                                <option value="negative" {{ $c->sentiment_label == 'negative' ? 'selected' : '' }}>Negative</option>
                                            </select>
                                            <div class="text-[10px] text-gray-400 mt-1">Score: {{ $c->sentiment_score }}</div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-4 border-t border-gray-100 flex items-center justify-center">
                            {{ $comments->links() }}
                        </div>
                    </div>
                    
                </div>
            </div>
        </main>
    </div>
    <script>
    function updateLabel(commentId, newLabel) {
        fetch(`/comments/${commentId}/update`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ label: newLabel })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                // Opsional: Kasih notifikasi kecil atau ubah warna dropdown langsung
                console.log("Label updated to " + newLabel);
                location.reload(); // Refresh biar warna dropdown berubah sesuai logika PHP
            }
        })
        .catch(error => console.error('Error:', error));
    }
</script>
</body>
</html>