<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([CategorySeeder::class, ProductSeeder::class]);
        if (!app()->environment('local','testing')) return;
        foreach (['admin'=>'Admin ECommerce','client'=>'Client Démo'] as $role=>$name) {
            $email = $role.'@ecommerce.test';
            $user = User::where('email',$email)->first();
            if (!$user) {
                $user = User::where('email',$role.'@techshop.test')->first();
                if ($user) $user->email = $email;
            }
            if (!$user) $user = new User(['name'=>$name,'email'=>$email,'password'=>Hash::make('ECommerce2026!')]);
            if (Hash::check('TechShop2026!', $user->password)) $user->password = Hash::make('ECommerce2026!');
            if ($role === 'admin') $user->role = 'admin';
            $user->save();
        }
    }
}
