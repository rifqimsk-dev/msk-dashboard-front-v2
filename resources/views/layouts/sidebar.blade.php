<!-- Sidebar -->
<aside class="fixed top-0 left-0 h-screen w-20 bg-slate-900 text-gray-200 flex flex-col z-50">
    <!-- Logo -->
    <div class="h-16 flex items-center justify-center border-b border-slate-700">
        <i class="fas fa-layer-group text-2xl"></i>
    </div>

    <!-- Menu -->
    <nav class="flex-1 mt-4 space-y-2">
        <!-- Item -->
        <a href="{{ url('/') }}" class="group relative flex items-center justify-center h-12 hover:bg-slate-800 transition">
            <i class="fas fa-home text-lg"></i>
            <!-- Tooltip -->
            <span class="absolute left-20 ml-3 px-3 py-1.5 rounded-md bg-slate-800 text-sm text-white whitespace-nowrap opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200 pointer-events-none shadow-lg before:content-[''] before:absolute before:left-[-6px] before:top-3 before:w-3 before:h-3 before:bg-slate-800 before:rotate-45">
                Home
            </span>
        </a>

        <a href="{{ route('profiling') }}" class="group relative flex items-center justify-center h-12 hover:bg-slate-800 transition">
            <i class="fas fa-chart-pie text-lg"></i>
            <span class="absolute left-20 ml-3 px-3 py-1.5 rounded-md bg-slate-800 text-sm text-white whitespace-nowrap opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200 pointer-events-none shadow-lg before:content-[''] before:absolute before:left-[-6px] before:top-3 before:w-3 before:h-3 before:bg-slate-800 before:rotate-45">
                Profiling Unit Entry
            </span>
        </a>

        <a href="{{ route('trend') }}" class="group relative flex items-center justify-center h-12 hover:bg-slate-800 transition">
            <i class="fas fa-chart-line text-lg"></i>

            <span class="absolute left-20 ml-3 px-3 py-1.5 rounded-md bg-slate-800 text-sm text-white whitespace-nowrap opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200 pointer-events-none shadow-lg before:content-[''] before:absolute before:left-[-6px] before:top-3 before:w-3 before:h-3 before:bg-slate-800 before:rotate-45">
                Daily Unit Entry Trend
            </span>
        </a>
    </nav>

    <!-- Logout -->
    <div class="border-t border-slate-700 py-4">
        @if(Auth::check())
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="group w-full relative flex items-center justify-center h-12 hover:bg-red-600 transition">
                    <i class="fas fa-right-from-bracket"></i>
                    <span class="absolute left-20 ml-3 px-3 py-1.5 rounded-md bg-slate-800 text-sm text-white whitespace-nowrap opacity-0 translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all duration-200 pointer-events-none shadow-lg before:content-[''] before:absolute before:left-[-6px] before:top-3 before:w-3 before:h-3 before:bg-slate-800 before:rotate-45">
                        Logout
                    </span>
                </button>
            </form>
        @endif
    </div>
</aside>