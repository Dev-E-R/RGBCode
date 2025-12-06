<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\File>
 */
class FileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $extension = fake()->randomElement(['txt', 'cpp', 'ipynb', 'html', 'js']);
        
        return [
            'name' => fake()->words(2, true),
            'extension' => $extension,
            'content' => $this->getContentForExtension($extension),
            'user_id' => User::factory(),
        ];
    }

    /**
     * Generar contenido de ejemplo según la extensión
     */
    private function getContentForExtension(string $extension): string
    {
        return match($extension) {
            'txt' => fake()->paragraphs(3, true),
            'cpp' => "#include <iostream>\nusing namespace std;\n\nint main() {\n    cout << \"Hello World!\" << endl;\n    return 0;\n}",
            'ipynb' => json_encode([
                'cells' => [
                    [
                        'cell_type' => 'code',
                        'source' => ['print("Hello from Jupyter")'],
                        'metadata' => []
                    ]
                ],
                'metadata' => [],
                'nbformat' => 4,
                'nbformat_minor' => 2
            ]),
            'html' => "<!DOCTYPE html>\n<html>\n<head>\n    <title>" . fake()->word() . "</title>\n</head>\n<body>\n    <h1>" . fake()->sentence() . "</h1>\n    <p>" . fake()->paragraph() . "</p>\n</body>\n</html>",
            'js' => "// " . fake()->sentence() . "\nfunction hello() {\n    console.log('Hello World!');\n}\n\nhello();",
            default => fake()->text()
        };
    }

    /**
     * Estado para archivos de tipo específico
     */
    public function ofType(string $extension): static
    {
        return $this->state(fn (array $attributes) => [
            'extension' => $extension,
            'content' => $this->getContentForExtension($extension),
        ]);
    }
}
