<?php

namespace Database\Seeders;

use App\Models\File;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuarios de prueba
        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('test1234'),
        ]);

        $testUser = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test2@example.com',
            'password' => bcrypt('test1234'),
        ]);

        $colaborador1 = User::factory()->create([
            'name' => 'María García',
            'email' => 'maria@example.com',
        ]);

        $colaborador2 = User::factory()->create([
            'name' => 'Juan Pérez',
            'email' => 'juan@example.com',
        ]);

        // Crear más usuarios aleatorios
        $otherUsers = User::factory(7)->create();
        $allUsers = collect([$colaborador1, $colaborador2])->concat($otherUsers);

        // Crear archivos para el usuario de prueba
        $file1 = File::factory()->create([
            'name' => 'hello-world',
            'extension' => 'cpp',
            'user_id' => $testUser->id,
            'content' => "#include <iostream>\nusing namespace std;\n\nint main() {\n    cout << \"Hello World from Test User!\" << endl;\n    return 0;\n}"
        ]);

        $file2 = File::factory()->create([
            'name' => 'script',
            'extension' => 'js',
            'user_id' => $testUser->id,
            'content' => "// Script de prueba\nfunction greet(name) {\n    console.log(`Hello, \${name}!`);\n}\n\ngreet('World');"
        ]);

        $file3 = File::factory()->create([
            'name' => 'index',
            'extension' => 'html',
            'user_id' => $testUser->id,
        ]);

        $file4 = File::factory()->create([
            'name' => 'notebook',
            'extension' => 'ipynb',
            'user_id' => $testUser->id,
        ]);

        $file5 = File::factory()->create([
            'name' => 'notas',
            'extension' => 'txt',
            'user_id' => $testUser->id,
            'content' => "Estas son mis notas de prueba.\n\nPuedo escribir lo que quiera aquí.\n\nColaboradores pueden editar este archivo."
        ]);

        // Asignar colaboradores a los archivos
        $file1->collaborators()->attach([$colaborador1->id, $colaborador2->id]);
        $file2->collaborators()->attach([$colaborador1->id]);
        $file3->collaborators()->attach([$colaborador2->id]);
        $file5->collaborators()->attach([$colaborador1->id, $colaborador2->id]);

        // Crear archivos para otros usuarios con colaboradores aleatorios
        foreach ($allUsers->take(5) as $user) {
            $files = File::factory(rand(2, 5))->create([
                'user_id' => $user->id
            ]);

            // Asignar colaboradores aleatorios
            foreach ($files as $file) {
                $randomCollaborators = $allUsers
                    ->except($user->id)
                    ->random(rand(1, 3))
                    ->pluck('id');
                
                $file->collaborators()->attach($randomCollaborators);
            }
        }

        $this->command->info('✅ Database seeded successfully!');
        $this->command->info("📧 Test user: test@example.com (password: password)");
        $this->command->info("📁 Created {$testUser->files()->count()} files for test user");
        $this->command->info("👥 Total users: " . User::count());
        $this->command->info("📄 Total files: " . File::count());
    }
}
