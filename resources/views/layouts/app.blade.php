{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Design Studio') | Visualizer Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Outfit', 'sans-serif'] },
                    colors: {
                        brand: {
                            50: '#f5f3ff',
                            100: '#ede9fe',
                            200: '#ddd6fe',
                            300: '#c4b5fd',
                            400: '#a78bfa',
                            500: '#8b5cf6', // Vite Purple
                            600: '#7c3aed',
                            700: '#6d28d9',
                        },
                        accent: {
                            500: '#3b82f6', // Vite Blue
                        }
                    },
                    backdropBlur: {
                        xs: '2px',
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-10px)' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        
        .glass {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.4);
        }
        
        .glass-dark {
            background: rgba(15, 23, 42, 0.85);
            backdrop-filter: blur(20px) saturate(200%);
            -webkit-backdrop-filter: blur(20px) saturate(200%);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.07);
        }

        .hover-glow:hover {
            box-shadow: 0 0 20px rgba(139, 92, 246, 0.3);
            transform: translateY(-2px);
        }
        
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: rgba(139, 92, 246, 0.2); border-radius: 10px; }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: rgba(139, 92, 246, 0.4); }
        
        .text-gradient {
            background: linear-gradient(135deg, #8b5cf6 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .bg-gradient-vite {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1) 0%, rgba(59, 130, 246, 0.1) 100%);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        .sidebar-transition {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f0f2f5] text-slate-900 antialiased font-sans selection:bg-brand-500 selection:text-white">
    @auth
    <div x-data="{ sidebarOpen: true, mobileMenuOpen: false }" class="flex h-screen overflow-hidden">
        {{-- Sidebar --}}
        <aside class="glass-dark text-white flex-shrink-0 sidebar-transition relative z-30 hidden lg:flex flex-col overflow-hidden" 
               :class="sidebarOpen ? 'w-72' : 'w-24'">
            
            {{-- Logo Section --}}
            <div class="h-20 flex items-center px-6 border-b border-white/10">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-tr from-brand-500 to-accent-500 rounded-xl flex items-center justify-center shadow-lg shadow-brand-500/30 animate-float">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1h-3a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4h-1a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path>
                        </svg>
                    </div>
                    <span x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" class="text-xl font-black tracking-tighter uppercase">
                        SASH<span class="text-brand-400">-VISUALIZER</span>
                    </span>
                </div>
            </div>

            {{-- Nav Section --}}
            <div class="flex-1 overflow-y-auto custom-scrollbar px-4 py-6 space-y-1.5">
                @php
                    $navGroups = [];
                    if(auth()->user()->isSuperAdmin()) {
                        $navGroups = [
                            'CORE' => [
                                ['route' => 'admin.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard'],
                                ['route' => 'admin.tenants.index', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Tenants'],
                            ],
                            'INVENTORY' => [
                                ['route' => 'tenant.products.index', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'label' => 'Global Products'],
                                ['route' => 'tenant.categories.index', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z', 'label' => 'Global Categories'],
                            ],
                            'SYSTEM' => [
                                ['route' => 'admin.plans.index', 'icon' => 'M3 10h18M6 14h6m-6 4h12M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z', 'label' => 'Plans'],
                                ['route' => 'admin.modules.index', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'label' => 'Modules'],
                                ['route' => 'admin.settings.index', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'label' => 'System Settings'],
                            ],
                            'ANALYTICS' => [
                                ['route' => 'admin.reports.index', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'label' => 'Platform Reports'],
                                ['route' => 'admin.audit.logs', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Audit Logs'],
                            ]
                        ];
                    } else {
                        $navGroups = [
                            'WORKSPACE' => [
                                ['route' => 'tenant.dashboard', 'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', 'label' => 'Dashboard'],
                                ['route' => 'tenant.drafts.index', 'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z', 'label' => 'Design Drafts'],
                                ['route' => 'tenant.designs.index', 'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'label' => 'Design Registry'],
                            ],
                            'INVENTORY' => [
                                ['route' => 'tenant.products.index', 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'label' => 'Products'],
                                ['route' => 'tenant.attachments.index', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'label' => 'Hardware Registry'],
                            ],
                            'BUSINESS' => [
                                ['route' => 'tenant.pricing.index', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Pricing Matrices'],
                                ['route' => 'tenant.sundries.index', 'icon' => 'M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Extras & Sundries'],
                                ['route' => 'tenant.integrations.index', 'icon' => 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1h-3a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4h-1a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z', 'label' => 'CRM Integrations'],
                            ],
                        ];
                        if(auth()->user()->isTenantAdmin()) {
                            $navGroups['INVENTORY'][] = ['route' => 'tenant.categories.index', 'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l5 5a2 2 0 01.586 1.414V19a2 2 0 01-2 2H7a2 2 0 01-2-2V5a2 2 0 012-2z', 'label' => 'Categories'];
                            $navGroups['MANAGEMENT'] = [
                                ['route' => 'tenant.users.index', 'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z', 'label' => 'Team Members'],
                                ['route' => 'tenant.modules.manage', 'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z', 'label' => 'Module Licensing'],
                                ['route' => 'tenant.reports.index', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'label' => 'Analytics'],
                            ];
                        }
                    }
                @endphp

                @foreach($navGroups as $group => $items)
                    <div class="pt-6 pb-2" x-show="sidebarOpen">
                        <span class="px-4 text-[11px] font-bold text-white/30 uppercase tracking-[0.25em]">{{ $group }}</span>
                    </div>
                    @foreach($items as $item)
                    <a href="{{ route($item['route']) }}" 
                       class="flex items-center px-4 py-3 rounded-xl transition-all duration-300 group {{ request()->routeIs($item['route'] . '*') ? 'bg-gradient-to-r from-brand-600 to-brand-500 text-white shadow-lg shadow-brand-500/30 ring-1 ring-white/20' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                        <div class="w-8 h-8 flex items-center justify-center rounded-lg {{ request()->routeIs($item['route'] . '*') ? 'bg-white/10' : 'bg-transparent group-hover:bg-white/5' }} transition-colors duration-300">
                            <svg class="w-5 h-5 transition-transform duration-300 group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"></path>
                            </svg>
                        </div>
                        <span x-show="sidebarOpen" class="ml-3 font-semibold text-[13px] tracking-wide">{{ $item['label'] }}</span>
                    </a>
                    @endforeach
                @endforeach
            </div>

            {{-- Bottom Section --}}
            <div class="p-6 border-t border-white/10 bg-white/5">
                <div class="flex items-center" :class="sidebarOpen ? '' : 'justify-center'">
                    <div class="relative group cursor-pointer" @click="window.location.href='{{ route('tenant.profile.index') }}'">
                        <div class="w-10 h-10 bg-gradient-to-tr from-brand-600 to-accent-500 rounded-xl flex items-center justify-center text-white font-black shadow-inner group-hover:scale-105 transition-transform">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 border-2 border-[#0f172a] rounded-full"></div>
                    </div>
                    <div x-show="sidebarOpen" class="ml-4 truncate">
                        <p class="text-[13px] font-bold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] text-brand-400 font-bold uppercase tracking-widest">{{ auth()->user()->role->name ?? 'User' }}</p>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Content Area --}}
        <div class="flex-1 flex flex-col min-w-0 bg-[#f0f2f5] relative">
            
            {{-- Header --}}
            <header class="h-20 glass sticky top-0 z-20 px-6 lg:px-8 flex items-center justify-between border-b border-slate-200/50">
                <div class="flex items-center space-x-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="hidden lg:flex p-2.5 text-slate-500 hover:bg-white/50 rounded-xl transition-all duration-300 glass hover:shadow-sm">
                        <svg class="w-5 h-5" :class="!sidebarOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"></path>
                        </svg>
                    </button>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="lg:hidden p-2.5 text-slate-500 hover:bg-white/50 rounded-xl transition-all duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                    <div class="animate-fade-in">
                        <h2 class="text-xl font-black text-slate-800 tracking-tight">@yield('header')</h2>
                        @hasSection('subheader')
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">@yield('subheader')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center space-x-3 lg:space-x-5">
                    {{-- Quick Search --}}
                    <div class="hidden md:flex relative group">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 group-focus-within:text-brand-500 transition-colors duration-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2.5"></path></svg>
                        </span>
                        <input type="text" placeholder="Search anything..." class="bg-slate-200/50 border-transparent focus:border-brand-300 focus:bg-white rounded-xl pl-10 pr-4 py-2.5 text-[13px] font-medium focus:ring-4 focus:ring-brand-500/10 transition-all duration-300 w-64">
                    </div>

                    @if(session('impersonate'))
                        <form method="POST" action="{{ route('admin.leave.impersonate') }}">
                            @csrf
                            <button type="submit" class="bg-amber-100/80 text-amber-700 px-4 py-2.5 rounded-xl text-[11px] font-black hover:bg-amber-100 transition shadow-sm border border-amber-200">
                                EXIT IMPERSONATION
                            </button>
                        </form>
                    @endif

                    {{-- User Dropdown --}}
                    <div class="relative" x-data="{ userMenuOpen: false }">
                        <button @click="userMenuOpen = !userMenuOpen" class="flex items-center space-x-3 focus:outline-none p-1.5 hover:bg-white/50 rounded-2xl transition duration-300 border border-transparent hover:border-white group">
                            <div class="w-9 h-9 bg-gradient-to-tr from-brand-500 to-accent-500 text-white rounded-xl flex items-center justify-center font-black text-xs shadow-md shadow-brand-500/20 group-hover:scale-105 transition-transform duration-300">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                            <div class="hidden sm:block text-left mr-1">
                                <p class="text-[12px] font-bold text-slate-700 leading-none">{{ explode(' ', auth()->user()->name)[0] }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-tighter">{{ auth()->user()->role->name ?? 'User' }}</p>
                            </div>
                            <svg class="w-3.5 h-3.5 text-slate-400 transition-transform duration-300" :class="userMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="3"></path></svg>
                        </button>
                        <div x-show="userMenuOpen" @click.away="userMenuOpen = false" x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                             x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                             class="absolute right-0 mt-3 w-64 bg-white/95 backdrop-blur-xl rounded-2xl shadow-2xl shadow-slate-200 border border-slate-100 py-2 z-50 overflow-hidden">
                            <div class="px-5 py-4 border-b border-slate-50 mb-1 bg-slate-50/50">
                                <p class="text-[13px] font-black text-slate-800">{{ auth()->user()->name }}</p>
                                <p class="text-[11px] font-medium text-slate-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <div class="px-2 py-1">
                                <a href="{{ route('tenant.profile.index') }}" class="flex items-center px-4 py-3 text-[13px] font-bold text-slate-600 hover:bg-brand-50 hover:text-brand-600 rounded-xl transition duration-200">
                                    <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center mr-3 group-hover:bg-brand-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" stroke-width="2"></path></svg>
                                    </div>
                                    My Profile
                                </a>
                                @if(auth()->user()->isTenantAdmin())
                                <a href="{{ route('tenant.subscription.index') }}" class="flex items-center px-4 py-3 text-[13px] font-bold text-slate-600 hover:bg-brand-50 hover:text-brand-600 rounded-xl transition duration-200">
                                    <div class="w-8 h-8 bg-slate-100 rounded-lg flex items-center justify-center mr-3 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2"></path></svg>
                                    </div>
                                    Subscription
                                </a>
                                @endif
                            </div>
                            <div class="border-t border-slate-50 my-1 mx-2"></div>
                            <div class="px-2 pb-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-3 text-[13px] font-bold text-rose-500 hover:bg-rose-50 rounded-xl transition duration-200">
                                        <div class="w-8 h-8 bg-rose-100 rounded-lg flex items-center justify-center mr-3 transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" stroke-width="2.5"></path></svg>
                                        </div>
                                        Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Main Scrollable Content --}}
            <main class="flex-1 overflow-y-auto custom-scrollbar p-6 lg:p-10">
                
                {{-- Flash Messages --}}
                <div class="max-w-7xl mx-auto space-y-4 mb-8">
                    @if(session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition class="glass border-emerald-200/50 flex items-center p-4 rounded-2xl shadow-xl shadow-emerald-500/5 animate-fade-in">
                            <div class="bg-gradient-to-tr from-emerald-500 to-teal-400 p-2.5 rounded-xl text-white mr-4 shadow-lg shadow-emerald-500/20">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M5 13l4 4L19 7" stroke-width="3"></path></svg>
                            </div>
                            <p class="text-[13px] font-bold text-emerald-800">{{ session('success') }}</p>
                            <button @click="show = false" class="ml-auto text-emerald-400 hover:text-emerald-600 p-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"></path></svg>
                            </button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition class="glass border-rose-200/50 flex items-center p-4 rounded-2xl shadow-xl shadow-rose-500/5 animate-fade-in">
                            <div class="bg-gradient-to-tr from-rose-500 to-pink-500 p-2.5 rounded-xl text-white mr-4 shadow-lg shadow-rose-500/20">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-width="2.5"></path></svg>
                            </div>
                            <p class="text-[13px] font-bold text-rose-800">{{ session('error') }}</p>
                            <button @click="show = false" class="ml-auto text-rose-400 hover:text-rose-600 p-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"></path></svg>
                            </button>
                        </div>
                    @endif
                </div>

                {{-- Page Content --}}
                <div class="max-w-7xl mx-auto">
                    @yield('content')
                </div>

                {{-- Footer --}}
                <footer class="max-w-7xl mx-auto mt-20 py-10 border-t border-slate-200/60 flex flex-col md:flex-row justify-between items-center text-slate-400 text-[11px] font-bold uppercase tracking-widest space-y-6 md:space-y-0">
                    <div class="flex items-center space-x-2">
                        <span class="text-slate-300">Powered by</span>
                        <span class="text-brand-500 font-black">SASH-VISUALIZER ENGINE</span>
                    </div>
                    <p>&copy; {{ date('Y') }} Visualizer Cloud. All rights reserved.</p>
                    <div class="flex space-x-8">
                        <a href="#" class="hover:text-brand-500 transition-colors">Support</a>
                        <a href="#" class="hover:text-brand-500 transition-colors">Docs</a>
                        <a href="#" class="hover:text-brand-500 transition-colors">Legal</a>
                    </div>
                </footer>
            </main>
        </div>

        {{-- Mobile Sidebar Overlay --}}
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             x-cloak class="fixed inset-0 z-40 lg:hidden">
            <div @click="mobileMenuOpen = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-md"></div>
            <div class="fixed inset-y-0 left-0 w-72 glass-dark flex flex-col shadow-2xl transition-transform duration-300 transform"
                 :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full'">
                 {{-- Mobile Menu Header --}}
                 <div class="p-6 border-b border-white/10 flex justify-between items-center bg-white/5">
                    <span class="text-xl font-black tracking-tighter text-white uppercase">SASH<span class="text-brand-400">-VISUALIZER</span></span>
                    <button @click="mobileMenuOpen = false" class="p-2 text-white/40 hover:text-white transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"></path></svg>
                    </button>
                 </div>
                 {{-- Mobile Nav (Mirror of Desktop Sidebar) --}}
                 <div class="flex-1 overflow-y-auto custom-scrollbar px-4 py-6 space-y-1.5">
                    {{-- Same nav loop as above ... --}}
                 </div>
            </div>
        </div>
    </div>
    <script src="//unpkg.com/alpinejs" defer></script>
    @stack('scripts')
    @else
        {{-- Auth Layout (Login) --}}
        <div class="min-h-screen bg-[#f0f2f5] flex flex-col justify-center py-12 px-6 lg:px-8 relative overflow-hidden">
            {{-- Decorative Background Elements --}}
            <div class="absolute top-0 left-0 w-full h-full overflow-hidden z-0">
                <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-brand-500/10 rounded-full blur-[120px] animate-pulse-slow"></div>
                <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-accent-500/10 rounded-full blur-[120px] animate-pulse-slow" style="animation-delay: 2s"></div>
            </div>
            
            <div class="sm:mx-auto sm:w-full sm:max-w-md relative z-10 text-center">
                <div class="w-20 h-20 bg-gradient-to-tr from-brand-600 to-accent-500 rounded-[2rem] mx-auto flex items-center justify-center shadow-2xl shadow-brand-500/30 mb-8 animate-float">
                    <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1h-3a1 1 0 01-1-1v-3a1 1 0 011-1h1a2 2 0 100-4h-1a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path>
                    </svg>
                </div>
                <h2 class="text-4xl font-black tracking-tighter text-slate-900 mb-2">Welcome Back</h2>
                <p class="text-[11px] font-black text-slate-400 uppercase tracking-[0.4em]">Management Portal</p>
            </div>

            <div class="mt-10 sm:mx-auto sm:w-full sm:max-w-md relative z-10">
                <div class="glass p-10 sm:p-12 rounded-[2.5rem] shadow-2xl shadow-slate-200 border-white relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-brand-500 to-accent-500"></div>
                    @yield('content')
                </div>
                <p class="mt-8 text-center text-xs font-bold text-slate-400 uppercase tracking-widest">
                    &copy; {{ date('Y') }} Visualizer Cloud System
                </p>
            </div>
        </div>
    @endauth
</body>
</html>