<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            ['MNU001','Es Kopi Hazelnut','espresso based',15000],
            ['MNU002','Es Kopi Aren','espresso based',15000],
            ['MNU003','Es Kopi Kiwi','espresso based',13000],
            ['MNU004','Es Kopi Susu','espresso based',13000],
            ['MNU005','Americano','espresso based',10000],

            ['MNU006','Blue Citrus','fresh drink',13000],
            ['MNU007','Peach Soda','fresh drink',13000],

            ['MNU008','Chocolate Ice','milk based',13000],
            ['MNU009','Chocolate Hot','milk based',12000],
            ['MNU010','Red Velvet Ice','milk based',13000],
            ['MNU011','Red Velvet Hot','milk based',12000],
            ['MNU012','Matcha Ice','milk based',13000],
            ['MNU013','Matcha Hot','milk based',12000],
            ['MNU014','Taro Ice','milk based',13000],
            ['MNU015','Taro Hot','milk based',12000],
            ['MNU016','Fresh Milk Ice','milk based',10000],
            ['MNU017','Fresh Milk Hot','milk based',8000],

            ['MNU018','Vietnam Drip Hot','manual brew',12000],
            ['MNU019','Vietnam Drip Ice','manual brew',13000],
            ['MNU020','Tubruk Susu','manual brew',10000],
            ['MNU021','Tubruk','manual brew',7000],
        ];

        foreach ($menus as $menu) {
            Menu::create([
                'menu_code'     => $menu[0],
                'menu_name'     => $menu[1],
                'category'      => $menu[2],
                'selling_price' => $menu[3],
                'description'   => null,
            ]);
        }
    }
}