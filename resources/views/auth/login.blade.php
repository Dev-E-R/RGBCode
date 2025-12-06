<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="backdrop-grayscale-25 backdrop-blur-xs bg-[url('../../../public/media/bg.gif')] bg-cover bg-center bg-fixed bg-no-repeat">
    <div class="flex items-center justify-center min-h-screen bg-gradient-to-bl from-sky-200/20 to-indigo-600/0 backdrop-blur-xs">
        
        <div class="bg-white backdrop-blur-md p-10 pt-30 mt-10 rounded-lg shadow-2xl w-96 flex flex-col items-center border border-white/20">
            <img src="../../../public/media/a1.jpeg" class="absolute rounded-2xl w-100 h-45 scale-70 hover:scale-75 transition ease-in-out -top-21 z-10" alt="">
            <h2 class="absolute -top-8 z-20 text-white text-4xl font-bold flex items-center"> 
                <p class="bg-indigo-700 rounded-xs p-1 m-2">RGB</p>
                Code 
            </h2> 

            <div class="animate-spin [animation-duration:3s] size-14 rounded-full bg-conic/decreasing from-violet-700 via-lime-300 to-violet-700 top-10 shadow-lg absolute z-20"></div>
            
            <h2 class="text-2xl font-bold m-4 text-center bg-gradient-to-r from-sky-500 to-indigo-600 bg-clip-text text-transparent">Bienvenido!</h2>
            
            <form action="{{url('/login')}}"  method="POST" class="w-full">
                @csrf
                <div class="mb-4">
                    <label for="email" class="block text-stone-800 font-semibold mb-2 text-sm">Correo</label>
                    <input type="email" id="email" name="email" placeholder="Example@test.com" class="w-full px-3 py-2 border border-none  rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-200/50 backdrop-blur-sm transition-all" required>
                </div>

                <div class="mb-6">
                    <label for="password" class="block text-stone-800 font-semibold mb-2 text-sm">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Password" class="w-full px-3 py-2 border border-none rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-gray-200/50 backdrop-blur-sm transition-all" required>
                </div>
                <button type="submit" class="w-full bg-indigo-600 text-white font-semibold py-2 px-4 rounded-md hover:bg-indigo-700 hover:shadow-lg transition-all transform hover:-translate-y-0.5">Iniciar Sesión</button>
                <p class="mt-4 text-center text-stone-600 text-sm">¿No tienes una cuenta? <a href="#" class="text-indigo-600 hover:underline font-bold">Regístrate</a></p>
            </form> 
        </div>
    </div>
</body>
</html>