<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>StockFlow Pro — Warehouse Management System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-slate-700">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
{{-- Hero --}}
<section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">
    <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wMyI+PGNpcmNsZSBjeD0iMzAiIGN5PSIzMCIgcj0iMiIvPjwvZz48L2c+PC9zdmc+')] opacity-40"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-32">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-orange-500/20 text-orange-400 border border-orange-500/30 mb-6">v2.0 — Enterprise Ready</div>
                <h1 class="text-4xl lg:text-6xl font-extrabold tracking-tight leading-tight">
                    Precision Inventory.<br>
                    <span class="text-orange-400">Seamless Logistics.</span>
                </h1>
                <p class="mt-4 text-lg text-slate-300 max-w-xl">Real-time warehouse management with barcode scanning, multi-warehouse support, and powerful analytics. From receiving to shipping — stay in control.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    @if(Route::has('login'))
                        @auth
                            <a href="{{ route('dashboard') }}" class="inline-flex items-center px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-lg transition-colors shadow-lg shadow-orange-500/25">Go to Dashboard &rarr;</a>
                        @else
                            <a href="{{ route('login') }}" class="inline-flex items-center px-6 py-3 bg-orange-500 hover:bg-orange-600 text-white font-semibold rounded-lg transition-colors shadow-lg shadow-orange-500/25">Sign In</a>
                            <a href="{{ route('register') }}" class="inline-flex items-center px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-lg transition-colors border border-white/20">Get Started</a>
                        @endauth
                    @endif
                </div>
            </div>
            <div class="hidden lg:block">
                <div class="bg-slate-800/60 rounded-2xl border border-slate-700/50 p-6 backdrop-blur-sm">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-slate-700/40 rounded-xl p-4">
                            <div class="text-2xl font-bold text-emerald-400">12,847</div>
                            <div class="text-xs text-slate-400 mt-1">Items Managed</div>
                        </div>
                        <div class="bg-slate-700/40 rounded-xl p-4">
                            <div class="text-2xl font-bold text-orange-400">98.7%</div>
                            <div class="text-xs text-slate-400 mt-1">Order Accuracy</div>
                        </div>
                        <div class="bg-slate-700/40 rounded-xl p-4">
                            <div class="text-2xl font-bold text-cyan-400">3.2s</div>
                            <div class="text-xs text-slate-400 mt-1">Avg. Scan Time</div>
                        </div>
                        <div class="bg-slate-700/40 rounded-xl p-4">
                            <div class="text-2xl font-bold text-violet-400">24/7</div>
                            <div class="text-xs text-slate-400 mt-1">System Uptime</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Features --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-slate-900">Everything you need to run a warehouse</h2>
            <p class="mt-4 text-lg text-slate-500 max-w-2xl mx-auto">Real-time inventory tracking, intelligent reorder alerts, barcode integration, and powerful reporting in one platform.</p>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $features = [
                    ['icon' => 'cube', 'title' => 'Real-Time Tracking', 'desc' => 'Live stock levels across all warehouses. Every scan, every move, every adjustment — updated instantly.'],
                    ['icon' => 'barcode', 'title' => 'Barcode Integration', 'desc' => 'Generate and scan barcodes for all products. Reduce errors with label printing and mobile scanning support.'],
                    ['icon' => 'chart', 'title' => 'Advanced Analytics', 'desc' => 'Dashboard with KPI cards, movement charts, category distribution, and top-moving item reports.'],
                    ['icon' => 'truck', 'title' => 'Inbound & Outbound', 'desc' => 'Full GRN and packing slip workflows. Auto-generate PDF documents for every transaction.'],
                    ['icon' => 'bell', 'title' => 'Low Stock Alerts', 'desc' => 'Automated alerts when stock drops below reorder levels. Never run out of critical inventory.'],
                    ['icon' => 'users', 'title' => 'Role-Based Access', 'desc' => 'Admin and Staff roles with granular permissions. Keep your operations secure and auditable.'],
                ];
                $featureIcons = [
                    'cube' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />',
                    'barcode' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 6.75h.008v.008H6.75V6.75zM6.75 16.5h.008v.008H6.75V16.5zM16.5 6.75h.008v.008H16.5V6.75z" />',
                    'chart' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />',
                    'truck' => '<path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12" />',
                    'bell' => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />',
                    'users' => '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />',
                ];
            @endphp
            @foreach($features as $f)
                <div class="group relative bg-white rounded-xl border border-slate-200 p-6 hover:shadow-lg hover:border-orange-200 transition-all duration-200">
                    <div class="w-12 h-12 bg-orange-100 group-hover:bg-orange-500 rounded-lg flex items-center justify-center transition-colors mb-4">
                        <svg class="w-6 h-6 text-orange-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $featureIcons[$f['icon']] !!}</svg>
                    </div>
                    <h3 class="text-lg font-semibold text-slate-900">{{ $f['title'] }}</h3>
                    <p class="mt-2 text-sm text-slate-500 leading-relaxed">{{ $f['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Stats --}}
<section class="py-16 bg-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 text-center">
            <div><div class="text-4xl font-bold text-orange-400">99.9%</div><div class="text-sm text-slate-400 mt-1">Uptime Guarantee</div></div>
            <div><div class="text-4xl font-bold text-orange-400">128K+</div><div class="text-sm text-slate-400 mt-1">Transactions Processed</div></div>
            <div><div class="text-4xl font-bold text-orange-400">5,000+</div><div class="text-sm text-slate-400 mt-1">Warehouses Powered</div></div>
            <div><div class="text-4xl font-bold text-orange-400">ISO 27001</div><div class="text-sm text-slate-400 mt-1">Security Certified</div></div>
        </div>
    </div>
</section>

{{-- Pricing --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-3xl lg:text-4xl font-bold text-slate-900">Simple, transparent pricing</h2>
            <p class="mt-4 text-lg text-slate-500">Start small, scale as you grow. No hidden fees.</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto">
            @php
                $plans = [
                    ['name' => 'Starter', 'price' => '$29', 'users' => 'Up to 3 users', 'items' => '1,000 items', 'support' => 'Email support', 'featured' => false],
                    ['name' => 'Professional', 'price' => '$79', 'users' => 'Up to 15 users', 'items' => '10,000 items', 'support' => 'Priority support', 'featured' => true],
                    ['name' => 'Enterprise', 'price' => '$199', 'users' => 'Unlimited users', 'items' => 'Unlimited items', 'support' => '24/7 dedicated', 'featured' => false],
                ];
            @endphp
            @foreach($plans as $plan)
                <div class="rounded-xl border {{ $plan['featured'] ? 'border-orange-500 ring-2 ring-orange-500/20 bg-orange-50' : 'border-slate-200 bg-white' }} p-8">
                    @if($plan['featured'])<span class="text-xs font-semibold text-orange-600 uppercase tracking-wider">Most Popular</span>@endif
                    <h3 class="text-xl font-bold text-slate-900 mt-1">{{ $plan['name'] }}</h3>
                    <div class="mt-4 flex items-baseline gap-1"><span class="text-4xl font-extrabold text-slate-900">{{ $plan['price'] }}</span><span class="text-slate-500">/month</span></div>
                    <ul class="mt-6 space-y-3 text-sm text-slate-600">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> {{ $plan['users'] }}</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> {{ $plan['items'] }}</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg> {{ $plan['support'] }}</li>
                    </ul>
                    <a href="{{ route('register') }}" class="mt-8 block w-full text-center px-4 py-2.5 rounded-lg font-semibold text-sm {{ $plan['featured'] ? 'bg-orange-500 text-white hover:bg-orange-600' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }} transition-colors">Get Started</a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Footer --}}
<footer class="bg-slate-900 text-slate-400 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 text-white font-bold text-lg">StockFlow<span class="text-orange-400">Pro</span></div>
                <p class="mt-3 text-sm">Precision inventory management for modern warehouses.</p>
            </div>
            <div><h4 class="text-white font-semibold mb-3">Product</h4><ul class="space-y-2 text-sm"><li>Features</li><li>Pricing</li><li>Integrations</li><li>API</li></ul></div>
            <div><h4 class="text-white font-semibold mb-3">Company</h4><ul class="space-y-2 text-sm"><li>About</li><li>Blog</li><li>Careers</li><li>Contact</li></ul></div>
            <div><h4 class="text-white font-semibold mb-3">Legal</h4><ul class="space-y-2 text-sm"><li>Privacy</li><li>Terms</li><li>Security</li><li>GDPR</li></ul></div>
        </div>
        <div class="mt-12 pt-8 border-t border-slate-800 text-sm text-center">&copy; {{ date('Y') }} StockFlow Pro. All rights reserved.</div>
    </div>
</footer>
</body>
</html>
