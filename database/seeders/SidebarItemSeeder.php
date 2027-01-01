<?php

namespace Database\Seeders;

use App\Models\SidebarItem;
use Illuminate\Database\Seeder;

class SidebarItemSeeder extends Seeder
{
    /**
     * Dynamically seed the default admin sidebar menu items.
     */
    public function run(): void
    {
        SidebarItem::ensureDefaultsExist();

        foreach (SidebarItem::defaultDefinitions() as $item) {
            SidebarItem::firstOrCreate(
                ['route_name' => $item['route_name'], 'title' => $item['title']],
                $item
            );
        }
    }
}
