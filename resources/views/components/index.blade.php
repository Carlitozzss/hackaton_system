<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body>
    
    <div class="fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-blue-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-purple-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-12 left-20 w-96 h-96 bg-pink-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000"></div>
    </div>

    <nav class="relative top-0 w-full h-20 z-50 bg-white shadow-lg shadow-black/5">
        <div x-data="{ isOpen: false, currentPath: window.location.pathname }" class="relative">
        
            <button 
                @click="isOpen = !isOpen" 
                class="fixed top-5 left-5 z-50 p-2 bg-indigo-600 text-white rounded-md focus:outline-none hover:bg-indigo-700 transition-colors cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path x-show="!isOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                    <path x-show="isOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div 
                x-show="isOpen" 
                @click="isOpen = false" 
                x-transition:enter="transition opacity ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition opacity ease-in duration-300"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                class="fixed inset-0 bg-slate-900/50 z-40"
            ></div>

            <aside 
                class="fixed top-0 left-0 h-full w-64 bg-white shadow-2xl z-40 transform transition-transform duration-300 ease-in-out"
                :class="isOpen ? 'translate-x-0' : '-translate-x-full'"
            >
                <div class="p-6 pt-20">
                    <h2 class="text-xl font-bold mb-4 px-4 text-slate-800">Navigation</h2>
                    <nav class="space-y-1.5 px-4">
                        
                        <a href="/" 
                           :class="currentPath.includes('dashboard') ? 'text-indigo-700 bg-indigo-50 border-indigo-100 font-semibold' : 'text-gray-500 hover:text-indigo-600 hover:bg-gray-50 border-transparent'"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all border group">
                            <svg xmlns="http://www.w3.org/2000/svg" :class="currentPath.includes('dashboard') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-500'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            Dashboard
                        </a>

                        <a href="/upload_docu" 
                           :class="currentPath.includes('upload_docu') ? 'text-indigo-700 bg-indigo-50 border-indigo-100 font-semibold' : 'text-gray-500 hover:text-indigo-600 hover:bg-gray-50 border-transparent'"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all border group">
                            <svg xmlns="http://www.w3.org/2000/svg" :class="currentPath.includes('upload_process') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-500'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            Upload/Process
                        </a>

                        <a href="/live_tracking" 
                           :class="currentPath.includes('live_tracking') ? 'text-indigo-700 bg-indigo-50 border-indigo-100 font-semibold' : 'text-gray-500 hover:text-indigo-600 hover:bg-gray-50 border-transparent'"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all border group">
                            <svg xmlns="http://www.w3.org/2000/svg" :class="currentPath.includes('live-tracking') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-500'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Live Tracking
                        </a>

                        <a href="/archive_category" 
                           :class="currentPath.includes('archive_category') ? 'text-indigo-700 bg-indigo-50 border-indigo-100 font-semibold' : 'text-gray-500 hover:text-indigo-600 hover:bg-gray-50 border-transparent'"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all border group">
                            <svg xmlns="http://www.w3.org/2000/svg" :class="currentPath.includes('archive') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-500'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Archive
                        </a>

                        <a href="/settings" 
                        :class="currentPath.includes('settings') ? 'text-indigo-700 bg-indigo-50 border-indigo-100 font-semibold' : 'text-gray-500 hover:text-indigo-600 hover:bg-gray-50 border-transparent'"
                        class="flex items-center gap-3 px-4 py-2.5 text-sm rounded-xl transition-all border group">
                            <svg xmlns="http://www.w3.org/2000/svg" :class="currentPath.includes('settings') ? 'text-indigo-600' : 'text-gray-400 group-hover:text-indigo-500'" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Settings
                        </a>

                        

                    </nav>
                </div>
            </aside>
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>
    

</body>
</html>