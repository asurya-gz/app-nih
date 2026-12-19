<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Document::CATEGORIES as $category => $group) {
            foreach (Document::ACTIONS as $action => $label) {
                Permission::updateOrCreate(
                    ['slug' => "$category.$action"],
                    ['nama' => $label, 'groupby' => $group]
                );
            }
        }
    }
}
