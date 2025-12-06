<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Colaboraciones</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
    <nav class="w-screen bg-stone-600/50 backdrop-blur-sm p-3 flex justify-between items-center fixed top-0 left-0 z-10">
        <div class="flex gap-10 items-center">
            <div class="flex items-center">
                <button id="toggle-sidebar" class="text-white hover:bg-white/20 hover:rounded-lg transition-all duration-500 ease-in-out hover:text-gray-200 cursor-pointer p-2">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h14"/>
                    </svg>
                </button>
            </div>
            <!-- Conection state -->
            <div>
                <p class="text-white font-semibold">Colaboraciones</p>
            </div>
        </div>
        
        <div class="text-white font-bold text-xl pr-4">
            OnCode
        </div>
    </nav>
    <div class="flex flex-row">
        <aside id="sidebar" class="shadow-lg/30 z-9 transition-all duration-300 flex flex-col gap-4 p-2 py-20 w-15 bg-gradient-to-t from-red-300 via-violet-600 to-sky-500 h-screen overflow-hidden">
            <!-- Home -->
            <button onclick="location.href='{{ route('home') }}'" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m4 12 8-8 8 8M6 10.5V19a1 1 0 0 0 1 1h3v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h3a1 1 0 0 0 1-1v-8.5"/>
                </svg>

                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Home</span>
            </button>
        
            <!-- File -->
            <button onclick="location.href='{{ route('files') }}'" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 3v4a1 1 0 0 1-1 1H5m4 8h6m-6-4h6m4-8v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Z"/>
                </svg>
                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Archivos</span>
            </button>

            <!-- Collaborations -->
            <button onclick="location.href='{{ route('collaborations') }}'" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max bg-white/10">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
                </svg>
                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Colaboraciones</span>
            </button>
            
            <!-- Settings -->
            <button class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13v-2a1 1 0 0 0-1-1h-.757l-.707-1.707.535-.536a1 1 0 0 0 0-1.414l-1.414-1.414a1 1 0 0 0-1.414 0l-.536.535L14 4.757V4a1 1 0 0 0-1-1h-2a1 1 0 0 0-1 1v.757l-1.707.707-.536-.535a1 1 0 0 0-1.414 0L4.929 6.343a1 1 0 0 0 0 1.414l.536.536L4.757 10H4a1 1 0 0 0-1 1v2a1 1 0 0 0 1 1h.757l.707 1.707-.535.536a1 1 0 0 0 0 1.414l1.414 1.414a1 1 0 0 0 1.414 0l.536-.535 1.707.707V20a1 1 0 0 0 1 1h2a1 1 0 0 0 1-1v-.757l1.707-.708.536.536a1 1 0 0 0 1.414 0l1.414-1.414a1 1 0 0 0 0-1.414l-.535-.536.707-1.707H20a1 1 0 0 0 1-1Z"/>
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z"/>
                </svg>
                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Configuración</span>
            </button>
            
            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                    <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H8m12 0-4 4m4-4-4-4M9 4H7a3 3 0 0 0-3 3v10a3 3 0 0 0 3 3h2"/>
                    </svg>
                    <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Cerrar sesión</span>
                </button>
            </form>
        </aside>

        <div class="w-screen bg-gradient-to-t from-white to-stone-300 p-6 pt-20 h-screen resize-none">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <p class="mt-4 p-2 text-2xl text-gray-700">Colaboraciones</p>
                    <p class="px-2 text-sm text-gray-500">Archivos donde eres colaborador</p>
                </div>
            </div>

            <!-- The Collaboration Files -->
            <div class="grid grid-cols-2 gap-4">
                @if($collaborationFiles->isEmpty())
                    <div class="col-span-2 text-center py-10">
                        <svg class="w-20 h-20 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-gray-600 text-lg">No tienes colaboraciones aún</p>
                        <p class="text-gray-500 text-sm mt-2">Cuando otros usuarios te agreguen como colaborador, verás sus archivos aquí</p>
                    </div>
                @else
                    @foreach($collaborationFiles as $file)
                    <div id="file-{{ $file->id }}" class="bg-white p-4 rounded-lg shadow-md border border-none hover:shadow-lg transition-all cursor-pointer flex flex-col justify-between">
                        <div>
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold mb-2 text-start flex flex-row items-center gap-1">
                                    {{ $file->name }}
                                    <p class="text-sm text-stone-400 mt-1">{{ $file->extension }}</p>
                                </h3>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs bg-blue-100 text-blue-600 px-2 py-1 rounded">Colaborador</span>
                                </div>
                            </div>
                            
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-4 h-4 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                                </svg>
                                <p class="text-sm text-stone-500">Propietario: {{ $file->creator->name }}</p>
                            </div>
                            
                            <p class="text-sm text-stone-400 mt-1 text-start">Colaboradores: {{ $file->collaborators->count() }}</p>

                            <p class="text-gray-600 bg-stone-200 h-fit p-2 mb-2 rounded-lg overflow-clip"><code>{{ Str::limit($file->content, 100) }}</code></p>
                        </div>
                        <p class="text-gray-600 text-xs text-start">Última modificación: {{ $file->updated_at->diffForHumans() }}</p>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleButton = document.getElementById('toggle-sidebar');

        toggleButton.addEventListener('click', () => {
            sidebar.classList.toggle('w-15');
            sidebar.classList.toggle('w-64');
            
            const texts = document.querySelectorAll('.sidebar-text');
            texts.forEach(text => {
                text.classList.toggle('opacity-0');
                text.classList.toggle('opacity-100');
            });
        });

        // for open files
        const fileElements = document.querySelectorAll('[id^="file-"]');
        fileElements.forEach(fileElement => {
            fileElement.addEventListener('click', () => {
                const fileId = fileElement.id.split('-')[1];
                window.location.href = `/files/${fileId}`;
            });
        });
    </script>
</body>
</html>
