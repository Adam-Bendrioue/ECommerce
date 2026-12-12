<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(__DIR__.'/catalogue.json'), true, 512, JSON_THROW_ON_ERROR)['products'];
        $missing = [];
        foreach ($rows as $row) {
            if (Product::where('name', $row['name'])->exists()) continue;
            $row['category_id'] = Category::where('name', $row['category'])->firstOrFail()->id;
            unset($row['category']);
            $missing[] = $row;
        }
        // Sur une base vide : Product::factory()->count(30)->create().
        if ($missing) Product::factory()->count(count($missing))->sequence(...$missing)->create();
    }
}
