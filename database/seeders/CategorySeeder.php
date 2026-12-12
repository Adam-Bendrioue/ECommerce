<?php
namespace Database\Seeders;
use App\Models\Category;
use Illuminate\Database\Seeder;
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(__DIR__.'/catalogue.json'), true, 512, JSON_THROW_ON_ERROR)['categories'];
        $missing = array_values(array_filter($rows, fn ($row) => !Category::where('name', $row['name'])->exists()));
        // Sur une base vide : Category::factory()->count(10)->create().
        if ($missing) Category::factory()->count(count($missing))->sequence(...$missing)->create();
    }
}
