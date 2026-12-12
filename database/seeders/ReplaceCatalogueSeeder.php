<?php
namespace Database\Seeders;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class ReplaceCatalogueSeeder extends Seeder
{
    public function run(): void
    {
        // Commande volontaire, à utiliser uniquement pour les données de démonstration.
        if (!app()->environment('local', 'testing')) throw new \RuntimeException('Catalogue de démonstration : environnement local uniquement.');
        DB::transaction(function () {
            $rows = json_decode(file_get_contents(__DIR__.'/catalogue.json'), true, 512, JSON_THROW_ON_ERROR);
            // Les lignes de panier des produits supprimés disparaissent (cascade).
            // Les commandes gardent le nom et le prix historique (product_id nullable).
            Product::whereNotIn('name', array_column($rows['products'], 'name'))->delete();
            $this->call([CategorySeeder::class, ProductSeeder::class]);
            // Synchroniser les offres déjà présentes sans créer de doublons.
            foreach ($rows['products'] as $row) {
                $row['category_id'] = Category::where('name', $row['category'])->firstOrFail()->id;
                unset($row['category']);
                Product::where('name', $row['name'])->update($row);
            }
            Category::whereNotIn('name', array_column($rows['categories'], 'name'))->delete();
        });
    }
}
