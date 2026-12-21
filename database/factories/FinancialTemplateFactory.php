<?php

namespace Database\Factories;

use App\Models\FinancialTemplate;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FinancialTemplate>
 */
class FinancialTemplateFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(['word', 'excel', 'pdf', 'image']);
        $ext = match ($type) {
            'word' => 'docx',
            'excel' => 'xlsx',
            'pdf' => 'pdf',
            'image' => 'png',
        };

        $filename = fake()->words(3, true).'.'.$ext;

        return [
            'name' => fake()->sentence(3, false),
            'file_type' => $type,
            'file_path' => 'financial-templates/'.$filename,
            'original_filename' => $filename,
        ];
    }
}
