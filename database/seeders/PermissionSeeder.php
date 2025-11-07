<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Group 0 - Dashboard
            ['name' => 'Dashboard', 'slug' => 'dashboard', 'groupby' => 0],

            // Group 1 - User
            ['name' => 'User', 'slug' => 'user', 'groupby' => 1],
            ['name' => 'Add User', 'slug' => 'add-user', 'groupby' => 1],
            ['name' => 'Edit User', 'slug' => 'edit-user', 'groupby' => 1],
            ['name' => 'Delete User', 'slug' => 'delete-user', 'groupby' => 1],

            // Group 2 - Role
            ['name' => 'Role', 'slug' => 'role', 'groupby' => 2],
            ['name' => 'Add Role', 'slug' => 'add-role', 'groupby' => 2],
            ['name' => 'Edit Role', 'slug' => 'edit-role', 'groupby' => 2],
            ['name' => 'Delete Role', 'slug' => 'delete-role', 'groupby' => 2],

            // Group 3 - Category
            ['name' => 'Category', 'slug' => 'category', 'groupby' => 3],
            ['name' => 'Add Category', 'slug' => 'add-category', 'groupby' => 3],
            ['name' => 'Edit Category', 'slug' => 'edit-category', 'groupby' => 3],
            ['name' => 'Delete Category', 'slug' => 'delete-category', 'groupby' => 3],

            // Group 4 - Sub Category
            ['name' => 'Sub Category', 'slug' => 'sub-category', 'groupby' => 4],
            ['name' => 'Add Sub Category', 'slug' => 'add-sub-category', 'groupby' => 4],
            ['name' => 'Edit Sub Category', 'slug' => 'edit-sub-category', 'groupby' => 4],
            ['name' => 'Delete Sub Category', 'slug' => 'delete-sub-category', 'groupby' => 4],

            // Group 5 - Product
            ['name' => 'Product', 'slug' => 'product', 'groupby' => 5],
            ['name' => 'Add Product', 'slug' => 'add-product', 'groupby' => 5],
            ['name' => 'Edit Product', 'slug' => 'edit-product', 'groupby' => 5],
            ['name' => 'Delete Product', 'slug' => 'delete-product', 'groupby' => 5],

            // Group 6 - Setting
            ['name' => 'Setting', 'slug' => 'setting', 'groupby' => 6],
        ];
        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['slug' => $permission['slug']], // condition
                $permission                      // data to insert or update
            );
        }
    }
}
