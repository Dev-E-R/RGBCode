<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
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
                <p class="text-white font-semibold">Home</p>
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
            <button onclick="location.href='{{ route('collaborations') }}'" class="hover:bg-white/20 hover:rounded-lg transition-all duration-500 cursor-pointer p-2 text-white hover:text-gray-200 flex items-center min-w-max">
                <svg class="w-6 h-6 flex-shrink-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M4.5 17H4a1 1 0 0 1-1-1 3 3 0 0 1 3-3h1m0-3.05A2.5 2.5 0 1 1 9 5.5M19.5 17h.5a1 1 0 0 0 1-1 3 3 0 0 0-3-3h-1m0-3.05a2.5 2.5 0 1 0-2-4.45m.5 13.5h-7a1 1 0 0 1-1-1 3 3 0 0 1 3-3h3a3 3 0 0 1 3 3 1 1 0 0 1-1 1Zm-1-9.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z"/>
                </svg>
                <span class="ml-2 sidebar-text whitespace-nowrap opacity-0 transition-opacity duration-300 delay-100">Colaboraciones</span>
            </button>
            
            <!-- Users -->
            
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
        <!-- The Dashboard -->
        <div class="w-screen bg-gradient-to-t from-white to-stone-300 p-6 pt-20 h-screen resize-none">
            <h1 class="text-3xl font-bold text-gray-800 text-center p-4"> <div class="text-gray-500 text-6xl">Bienvenido!</div> {{ Auth::user()->name }}</h1>
            <div class="flex justify-between items-center mb-6">
                <p class="mt-4 p-2 text-2xl text-gray-700">Archivos Recientes</p>
                <button id="open-modal" class="bg-blue-500 text-white p-2 gap-1 rounded flex items-center hover:bg-blue-600 transition-all cursor-pointer"> 
                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7 7V5"/>
                    </svg>

                    Crear Archivo 
                </button>
            </div>
            @php
                $recentFiles = \App\Models\File::where('user_id', Auth::id())
                                ->orderBy('updated_at', 'desc')
                                ->take(4)
                                ->get();
            @endphp
            <!-- archivos recientes -->
            <div class="grid grid-cols-2 gap-4">
                @if($recentFiles->isEmpty())
                    <p class="text-gray-600 text-center p-10">No hay archivos recientes.</p>
                @endif
                @foreach($recentFiles as $file)
                <div id="file-{{ $file->id }}" class="bg-white p-4 rounded-lg shadow-md border border-none hover:shadow-lg transition-all cursor-pointer flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-center">
                            <h3 class="text-lg font-semibold mb-2 text-start">{{ $file->name }}<p class="text-sm text-stone-400 mt-1">{{ $file->extension }}</p></h3>
                            <button class="cursor-pointer p-2 hover:bg-gray-200 rounded-lg transition-all mb-2">
                                <svg class="w-10 h-10 brightness-0 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M6 12h.01m6 0h.01m5.99 0h.01"/>
                                </svg>

                            </button>
                        </div>
                        <p class="text-sm text-stone-400 mt-1 text-start">Colaboradores: {{ $file->collaborators->count() }}</p>
                        <p class="text-gray-600 bg-stone-200 h-fit p-2 mb-2 rounded-lg overflow-clip"><code>{{ $file->content }}</code></p>
                    </div>
                    <p class="text-gray-600 text-xs text-start">Tamaño: {{ $file->size }} | Última modificación: {{ $file->updated_at }}</p>
                </div>
                @endforeach
            </div>
        </div>
        <div id="create-file-modal" class="h-screen w-screen backdrop-blur-2xl absolute z-20 flex items-center transition-all duration-300 ease-in-out justify-center hidden">
            <div class="bg-white w-100 h-120 p-4 mt-20 ml-4 rounded-lg shadow-lg border border-gray-300/50 mb-20 flex flex-col">
                <button id="close-modal" class="top-6 w-10 right-6 p-2 hover:bg-gray-200 rounded-lg transition-all cursor-pointer">
                    <svg class="w-6 h-6 text-gray-800 dark:text-white brightness-0" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M5 12l4-4m-4 4 4 4"/>
                    </svg>
                </button>
                <div class="flex justify-center relative flex-col items-center gap-2">
                    <div class="animate-spin [animation-duration:3s] size-14  rounded-full bg-conic/decreasing from-violet-700 via-lime-300 to-violet-700 shadow-lg z-20"></div>
                    <h1 class="text-2xl font-semibold mb-4 text-center">Crear Archivo</h1>
                </div>

                <form action="{{ route('file.create') }}" method="POST" class="p-4">
                    @csrf
                    <label for="file_name" class="block mb-2">Nombre del Archivo:</label>
                    <input type="text" id="file_name" name="name" placeholder="Ejemplo: documento" class="border border-gray-300 p-2 rounded-lg w-full mb-4" required>
                    <label for="extension" class="block mb-2">Extensión:</label>
                    <input type="text" id="extension" name="extension" placeholder="Ejemplo: .txt" class="border border-gray-300 p-2 rounded-lg w-full mb-4" required>
                    <button type="submit" class="bg-blue-500 w-full text-white p-2 rounded-lg hover:bg-blue-600 transition-all">Crear</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('sidebar');
        const toggleButton = document.getElementById('toggle-sidebar');
        const openModalButton = document.getElementById('open-modal');
        const closeModalButton = document.getElementById('close-modal');
        const createFileModal = document.getElementById('create-file-modal');

        toggleButton.addEventListener('click', () => {
            sidebar.classList.toggle('w-15');
            sidebar.classList.toggle('w-64');
            
            const texts = document.querySelectorAll('.sidebar-text');
            texts.forEach(text => {
                text.classList.toggle('opacity-0');
                text.classList.toggle('opacity-100');
            });
        });

        openModalButton.addEventListener('click', () => {
            createFileModal.classList.toggle('hidden');
            
        });
        closeModalButton.addEventListener('click', () => {
            createFileModal.classList.add('hidden');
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