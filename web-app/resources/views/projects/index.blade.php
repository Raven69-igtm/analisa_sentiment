<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Sentiment Analysis Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#1f7689",
              "primary-dark": "#165a69",
              "secondary": "#667f85",
              "background-light": "#f8f9fa",
              "background-dark": "#191b1f",
              "surface-light": "#ffffff",
              "surface-dark": "#24272e",
              "positive": "#4CAF50",
              "negative": "#EF5350",
              "neutral": "#9E9E9E",
            },
            fontFamily: {
              "display": ["Manrope", "sans-serif"]
            },
            boxShadow: {
                'soft': '0 2px 8px -2px rgba(31, 118, 137, 0.08), 0 0 4px -1px rgba(0, 0, 0, 0.04)',
                'hover': '0 10px 15px -3px rgba(31, 118, 137, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
            }
          },
        },
      }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #e0e0e0; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
        .custom-scrollbar { scrollbar-width: thin; scrollbar-color: #e0e0e0 transparent; }
    </style>
</head>
<body class="bg-background-light text-slate-800 font-display transition-colors duration-200">
<div class="flex h-screen w-full overflow-hidden">
    
    <aside class="flex w-64 flex-col border-r border-slate-200 bg-surface-light h-full shrink-0 z-20">
        <div class="flex flex-col px-6 py-8">
            <div class="flex items-center gap-2 mb-1">
                <div class="flex items-center justify-center w-8 h-8 rounded bg-primary text-white">
                    <span class="material-symbols-outlined text-[20px]">psychology</span>
                </div>
                <h1 class="text-slate-900 text-lg font-bold tracking-tight">Sentiment<span class="text-primary">AI</span></h1>
            </div>
            <p class="text-secondary text-xs font-medium pl-10">Intelligence Dashboard</p>
        </div>
        <nav class="flex-1 flex flex-col gap-2 px-4">
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg bg-primary/10 text-primary font-semibold transition-colors" href="#">
                <span class="material-symbols-outlined fill-current">dashboard</span>
                <span class="text-sm">Dashboard</span>
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-lg text-secondary hover:bg-slate-50 hover:text-slate-900 font-medium transition-colors" href="#">
                <span class="material-symbols-outlined">description</span>
                <span class="text-sm">Reports</span>
            </a>
        </nav>
        <div class="p-4 mt-auto border-t border-slate-100">
            <div class="flex items-center gap-3 px-2 py-2">
                <div class="w-8 h-8 rounded-full bg-slate-200 flex items-center justify-center text-slate-500 font-bold">
                    A
                </div>
                <div class="flex flex-col">
                    <p class="text-sm font-semibold text-slate-900">Admin User</p>
                    <p class="text-xs text-secondary">Pro Plan</p>
                </div>
            </div>
        </div>
    </aside>

    <main class="flex-1 flex flex-col h-full relative overflow-y-auto overflow-x-hidden">
        <div class="absolute top-0 left-0 right-0 h-64 bg-gradient-to-b from-slate-100 to-transparent pointer-events-none -z-10"></div>
        
        <div class="max-w-7xl mx-auto w-full p-6 lg:p-10 flex flex-col gap-8">
            
            <section class="flex flex-col gap-4">
                
                @if(session('success'))
                    <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg border border-green-200 flex items-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-sm">check_circle</span>
                        <span class="text-sm font-medium">{{ session('success') }}</span>
                    </div>
                @endif
                @if(session('error'))
                    <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg border border-red-200 flex items-center gap-2 shadow-sm">
                        <span class="material-symbols-outlined text-sm">error</span>
                        <span class="text-sm font-medium">{{ session('error') }}</span>
                    </div>
                @endif

                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="flex flex-col">
                        <h2 class="text-2xl font-bold text-slate-900">Overview</h2>
                        <p class="text-secondary text-sm">Welcome back, here's your project analysis.</p>
                    </div>
                </div>

                <form action="{{ route('projects.store') }}" method="POST" class="bg-surface-light p-2 rounded-xl shadow-soft border border-slate-100 flex flex-col sm:flex-row items-center gap-2 mt-2 transition-all focus-within:ring-2 focus-within:ring-primary/20">
                    @csrf
                    <div class="flex-1 w-full flex items-center px-4 h-12 border-r border-slate-100">
                        <span class="material-symbols-outlined text-secondary mr-3">title</span>
                        <input name="title" class="w-full bg-transparent border-none outline-none text-slate-900 placeholder:text-slate-400 text-base h-full focus:ring-0" placeholder="Project Name (e.g., iPhone 15 Review)" type="text" required/>
                    </div>
                    <div class="flex-[2] w-full flex items-center px-4 h-12">
                        <span class="material-symbols-outlined text-secondary mr-3">link</span>
                        <input name="url" class="w-full bg-transparent border-none outline-none text-slate-900 placeholder:text-slate-400 text-base h-full focus:ring-0" placeholder="Paste YouTube URL here..." type="url" required/>
                    </div>
                    <button type="submit" class="w-full sm:w-auto px-6 h-12 bg-primary hover:bg-primary-dark text-white rounded-lg font-bold text-sm tracking-wide transition-colors flex items-center justify-center gap-2 shadow-lg shadow-primary/20">
                        <span class="material-symbols-outlined text-[20px]">add</span>
                        Add Project
                    </button>
                </form>
            </section>

            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-surface-light p-6 rounded-lg shadow-soft border border-slate-100 hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4"><div class="p-2 bg-blue-50 rounded-lg text-primary"><span class="material-symbols-outlined">library_books</span></div></div>
                    <p class="text-secondary text-sm font-medium mb-1">Total Projects</p><h3 class="text-3xl font-bold text-slate-900">{{ $projects->count() }}</h3>
                </div>
                <div class="bg-surface-light p-6 rounded-lg shadow-soft border border-slate-100 hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4"><div class="p-2 bg-green-50 rounded-lg text-positive"><span class="material-symbols-outlined">check_circle</span></div></div>
                    <p class="text-secondary text-sm font-medium mb-1">Completed Analysis</p><h3 class="text-3xl font-bold text-slate-900">{{ $projects->where('status', 'completed')->count() }}</h3>
                </div>
                <div class="bg-surface-light p-6 rounded-lg shadow-soft border border-slate-100 hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4"><div class="p-2 bg-yellow-50 rounded-lg text-yellow-600"><span class="material-symbols-outlined">hourglass_top</span></div></div>
                    <p class="text-secondary text-sm font-medium mb-1">Pending / Scraping</p><h3 class="text-3xl font-bold text-slate-900">{{ $projects->whereIn('status', ['pending', 'scraping', 'scraping_completed'])->count() }}</h3>
                </div>
                <div class="bg-surface-light p-6 rounded-lg shadow-soft border border-slate-100 hover:shadow-hover hover:-translate-y-1 transition-all duration-300">
                    <div class="flex justify-between items-start mb-4"><div class="p-2 bg-slate-50 rounded-lg text-slate-500"><span class="material-symbols-outlined">dns</span></div><span class="text-xs font-bold text-positive bg-green-50 px-2 py-1 rounded-full">Online</span></div>
                    <p class="text-secondary text-sm font-medium mb-1">System Status</p><h3 class="text-lg font-bold text-slate-900 mt-1">Ready to process</h3>
                </div>
            </section>

            <section class="bg-surface-light rounded-xl shadow-soft border border-slate-100 p-6 flex flex-col min-h-[500px]">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Project List</h3>
                        <p class="text-xs text-secondary">Manage your YouTube sentiment analysis tasks</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs text-secondary border-b border-slate-100">
                                <th class="font-semibold py-4 px-4">PROJECT INFO</th>
                                <th class="font-semibold py-4 px-4">STATUS</th>
                                <th class="font-semibold py-4 px-4">VISUALIZATION</th>
                                <th class="font-semibold py-4 px-4 text-right">ACTION</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            @forelse($projects as $p)
                            <tr class="group hover:bg-slate-50 transition-colors border-b border-slate-50 last:border-none">
                                <td class="py-4 px-4">
                                    <div class="flex flex-col">
                                        <a href="{{ route('projects.show', $p->id) }}" class="font-bold text-slate-900 hover:text-primary transition-colors text-base mb-1">{{ $p->title }}</a>
                                        <a href="{{ $p->url }}" target="_blank" class="text-xs text-secondary hover:text-primary flex items-center gap-1"><span class="material-symbols-outlined text-[12px]">open_in_new</span>Open Video</a>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    @if($p->status == 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600"><span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Pending</span>
                                    @elseif($p->status == 'scraping_completed')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-600"><span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span> Ready</span>
                                    @elseif($p->status == 'completed')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-green-50 text-green-600"><span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Completed</span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-600"><span class="animate-pulse w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Processing</span>
                                    @endif
                                </td>

                                <td class="py-4 px-4">
                                    @if($p->status == 'completed')
                                        <a href="{{ route('projects.show', $p->id) }}" class="relative group/img block w-24 h-16 rounded overflow-hidden border border-slate-200 shadow-sm">
                                            <img src="{{ asset('storage/reports/wordcloud_'.$p->id.'.png') }}" class="w-full h-full object-cover">
                                            <div class="absolute inset-0 bg-black/10 group-hover/img:bg-transparent transition-colors"></div>
                                        </a>
                                    @else
                                        <div class="w-24 h-16 rounded bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-300"><span class="material-symbols-outlined">image</span></div>
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-right">
                                    @if($p->status == 'pending')
                                        <form action="{{ route('projects.scrape', $p->id) }}" method="POST">
                                            @csrf
                                            <button class="bg-slate-900 text-white px-4 py-2 rounded-lg text-xs font-bold shadow hover:bg-slate-700 transition-colors">START SCRAPE</button>
                                        </form>
                                    @elseif($p->status == 'scraping_completed')
                                        <form action="{{ route('projects.analyze', $p->id) }}" method="POST">
                                            @csrf
                                            <button class="bg-primary text-white px-4 py-2 rounded-lg text-xs font-bold shadow hover:bg-primary-dark transition-colors flex items-center gap-1 ml-auto">
                                                <span class="material-symbols-outlined text-[14px]">psychology</span> RUN AI
                                            </button>
                                        </form>
                                    @elseif($p->status == 'completed')
                                        <div class="flex items-center justify-end gap-2">
                                            <form action="{{ route('projects.analyze', $p->id) }}" method="POST">
                                                @csrf
                                                <button class="p-2 rounded-lg bg-purple-50 text-purple-600 hover:bg-purple-100 border border-purple-200 transition-colors" title="Retrain AI Model">
                                                    <span class="material-symbols-outlined text-[18px]">autorenew</span>
                                                </button>
                                            </form>

                                            <a href="{{ route('projects.show', $p->id) }}" class="inline-flex items-center gap-1 text-primary font-bold text-xs hover:underline">
                                                VIEW REPORT <span class="material-symbols-outlined text-[14px]">arrow_forward</span>
                                            </a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="py-12 text-center text-secondary"><div class="flex flex-col items-center gap-2"><span class="material-symbols-outlined text-4xl opacity-20">dataset</span><p>No projects found. Add a YouTube link above to start.</p></div></td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
            
            <div class="flex justify-center py-4"><p class="text-[10px] text-slate-400 uppercase tracking-widest font-semibold">SentimentAI System • v1.0</p></div>
        </div>
    </main>
</div>
</body>
</html>