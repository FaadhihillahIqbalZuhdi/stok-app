<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use App\Models\Material;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $materials = [
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT001','material_name'=>'Beans Robusta','purchase_price'=>155000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>2,'material_code'=>'MAT002','material_name'=>'Sirup Hazelnut','purchase_price'=>105000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT003','material_name'=>'Aren Powder','purchase_price'=>50000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>2,'material_code'=>'MAT004','material_name'=>'Kiwi Sirup','purchase_price'=>100000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>2,'material_code'=>'MAT005','material_name'=>'Blue Citrus Sirup','purchase_price'=>89000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>2,'material_code'=>'MAT006','material_name'=>'Peach Sirup','purchase_price'=>105000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT007','material_name'=>'Chocolate Powder','purchase_price'=>258000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT008','material_name'=>'Red Velvet Powder','purchase_price'=>69000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT009','material_name'=>'Matcha Powder','purchase_price'=>500000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT010','material_name'=>'Taro Powder','purchase_price'=>58000,'lead_time'=>1,'ordering_cost'=>10000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT011','material_name'=>'SKM','purchase_price'=>25000,'lead_time'=>1,'ordering_cost'=>5000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT012','material_name'=>'Gula Pasir','purchase_price'=>18000,'lead_time'=>1,'ordering_cost'=>5000],
            ['category_id'=>2,'unit_id'=>1,'material_code'=>'MAT013','material_name'=>'Creamer','purchase_price'=>52000,'lead_time'=>1,'ordering_cost'=>5000],
            ['category_id'=>1,'unit_id'=>2,'material_code'=>'MAT014','material_name'=>'UHT','purchase_price'=>23000,'lead_time'=>1,'ordering_cost'=>5000],
            ['category_id'=>2,'unit_id'=>2,'material_code'=>'MAT015','material_name'=>'Air Cleo','purchase_price'=>21000,'lead_time'=>1,'ordering_cost'=>5000],
            ['category_id'=>1,'unit_id'=>1,'material_code'=>'MAT016','material_name'=>'Ice Tube','purchase_price'=>1000,'lead_time'=>1,'ordering_cost'=>1000],
            ['category_id'=>2,'unit_id'=>2,'material_code'=>'MAT017','material_name'=>'Sprite','purchase_price'=>10000,'lead_time'=>1,'ordering_cost'=>2000],
        ];

        foreach ($materials as $material) {

            $category = Category::find($material['category_id']);
            $holdingCost = $material['purchase_price'] * ($category->holding_percentage / 100);

            Material::create([
                'category_id'    => $material['category_id'],
                'unit_id'        => $material['unit_id'],
                'material_code'  => $material['material_code'],
                'material_name'  => $material['material_name'],
                'purchase_price' => $material['purchase_price'],
                'holding_cost'   => $holdingCost,
                'lead_time'      => $material['lead_time'],
                'ordering_cost'  => $material['ordering_cost'],
            ]);
        }
    }
}