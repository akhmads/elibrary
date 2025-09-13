<?php

namespace Database\Seeders;

use Spatie\SimpleExcel\SimpleExcelReader;
use Illuminate\Database\Seeder;
use App\Models\Item;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rows = SimpleExcelReader::create(__DIR__.'/data/Item.xlsx')->getRows();
        $rows->each(function(array $row) {

            $data['code'] = $row['code'];
            $data['name'] = $row['name'];
            $data['type'] = $row['type'];
            $data['transport'] = $row['transport'];
            $data['buying_coa_id'] = 0;
            $data['selling_coa_id'] = 0;
            $data['is_active'] = $row['is_active'];

            Item::create($data);
        });
    }
}
