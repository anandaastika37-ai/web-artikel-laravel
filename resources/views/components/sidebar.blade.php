<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-10 w-72 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-out
              bg-slate-900 text-slate-300 flex flex-col shrink-0 lg:fixed mt-15">

    <button id="closeSidebar"
        class="lg:hidden absolute top-4 right-4 w-8 h-8 flex items-center justify-center rounded-lg hover:bg-white/5 text-slate-400">
        <i class="fa-solid fa-xmark text-base"></i>
    </button>

    <nav class="flex-1 overflow-y-auto px-4 pt-8 pb-6 space-y-6">
        <div>
            <p class="px-3 font-Roboto text-[11px] font-semibold tracking-wider text-slate-500 uppercase mb-2">Menu Utama</p>
            <div class="space-y-1">

                <a href="/dashboard"
                    class="sidebar-link relative flex items-center gap-3 px-3 py-2.5 rounded-lg font-Open-Sans text-sm font-medium hover:bg-white/5 hover:text-white transition {{ request()->routeIs('dashboard.statistic') ? 'active' : '' }}">
                    <span class="bar absolute left-0 top-1.5 bottom-1.5 w-1 rounded-full bg-blue-500"></span>
                    <i class="fa-solid fa-chart-column text-base w-[18px] text-center"></i> Dashboard
                </a>

                <a href="{{ route('dashboard.myarticle') }}"
                    class="sidebar-link relative flex items-center gap-3 px-3 py-2.5 rounded-lg font-Open-Sans text-sm font-medium hover:bg-white/5 hover:text-white transition {{ request()->routeIs('dashboard.myarticle*') ? 'active' : '' }}">
                    <span class="bar absolute left-0 top-1.5 bottom-1.5 w-1 rounded-full bg-blue-500"></span>
                    <i class="fa-solid fa-user-pen text-base w-[18px] text-center"></i> My Article
                </a>

                <a href="{{ route('dashboard.readlater') }}"
                    class="sidebar-link relative flex items-center gap-3 px-3 py-2.5 rounded-lg font-Open-Sans text-sm font-medium hover:bg-white/5 hover:text-white transition {{ request()->routeIs('dashboard.readlater') ? 'active' : '' }}">
                    <span class="bar absolute left-0 top-1.5 bottom-1.5 w-1 rounded-full bg-blue-500"></span>
                    <i class="fa-solid fa-bookmark text-base w-[18px] text-center"></i> Read Later
                </a>

                <a href=""
                    class="sidebar-link relative flex items-center gap-3 px-3 py-2.5 rounded-lg font-Open-Sans text-sm font-medium hover:bg-white/5 hover:text-white transition {{ request()->routeIs('dashboard.notification') ? 'active' : '' }}">
                    <span class="bar absolute left-0 top-1.5 bottom-1.5 w-1 rounded-full bg-blue-500"></span>
                    <i class="fa-solid fa-bell text-base w-[18px] text-center"></i> Notification
                    @if(($unreadNotifications ?? 0) > 0)
                        <span class="ml-auto font-Roboto text-[11px] font-semibold bg-blue-500/20 text-blue-300 px-2 py-0.5 rounded-full">
                            {{ $unreadNotifications }}
                        </span>
                    @endif
                </a>

                <a href=""
                    class="sidebar-link relative flex items-center gap-3 px-3 py-2.5 rounded-lg font-Open-Sans text-sm font-medium hover:bg-white/5 hover:text-white transition {{ request()->routeIs('dashboard.comment') ? 'active' : '' }}">
                    <span class="bar absolute left-0 top-1.5 bottom-1.5 w-1 rounded-full bg-blue-500"></span>
                    <i class="fa-solid fa-comments text-base w-[18px] text-center"></i> Komentar
                    @if(($unreadComments ?? 0) > 0)
                        <span class="ml-auto font-Roboto text-[11px] font-semibold bg-blue-500/20 text-blue-300 px-2 py-0.5 rounded-full">
                            {{ $unreadComments }}
                        </span>
                    @endif
                </a>
            </div>
        </div>

        <div>
            <p class="px-3 font-Roboto text-[11px] font-semibold tracking-wider text-slate-500 uppercase mb-2">Lainnya</p>
            <div class="space-y-1">
                <a href="{{ route('dashboard.profile') }}"
                    class="sidebar-link relative flex items-center gap-3 px-3 py-2.5 rounded-lg font-Open-Sans text-sm font-medium hover:bg-white/5 hover:text-white transition {{ request()->routeIs('dashboard.profile') ? 'active' : '' }}">
                    <span class="bar absolute left-0 top-1.5 bottom-1.5 w-1 rounded-full bg-blue-500"></span>
                    <i class="fa-solid fa-circle-user text-base w-[18px] text-center"></i> Profile
                </a>
                <a href=""
                    class="sidebar-link relative flex items-center gap-3 px-3 py-2.5 rounded-lg font-Open-Sans text-sm font-medium hover:bg-white/5 hover:text-white transition {{ request()->routeIs('dashboard.help') ? 'active' : '' }}">
                    <span class="bar absolute left-0 top-1.5 bottom-1.5 w-1 rounded-full bg-blue-500"></span>
                    <i class="fa-solid fa-circle-question text-base w-[18px] text-center"></i> Bantuan
                </a>
            </div>
        </div>
    </nav>
</aside>
