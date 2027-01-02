<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index(['is_active', 'name'], 'categories_active_name_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order', 'id'], 'products_active_sort_id_idx');
            $table->index(['category_id', 'is_active', 'sort_order', 'id'], 'products_category_active_sort_idx');
            $table->index(['category_id', 'is_active', 'created_at'], 'products_category_active_created_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->index(['user_id', 'created_at'], 'orders_user_created_idx');
            $table->index('created_at', 'orders_created_at_idx');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->index(['order_id', 'created_at'], 'order_items_order_created_idx');
            $table->index('product_id', 'order_items_product_id_idx');
            $table->index('created_at', 'order_items_created_at_idx');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->index(['user_id', 'product_id'], 'cart_items_user_product_idx');
            $table->index(['cart_token', 'product_id'], 'cart_items_token_product_idx');
        });

        Schema::table('sidebar_items', function (Blueprint $table) {
            $table->index(['is_active', 'sort_order', 'id'], 'sidebar_items_active_sort_id_idx');
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropIndex('categories_active_name_idx');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_active_sort_id_idx');
            $table->dropIndex('products_category_active_sort_idx');
            $table->dropIndex('products_category_active_created_idx');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex('orders_user_created_idx');
            $table->dropIndex('orders_created_at_idx');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropIndex('order_items_order_created_idx');
            $table->dropIndex('order_items_product_id_idx');
            $table->dropIndex('order_items_created_at_idx');
        });

        Schema::table('cart_items', function (Blueprint $table) {
            $table->dropIndex('cart_items_user_product_idx');
            $table->dropIndex('cart_items_token_product_idx');
        });

        Schema::table('sidebar_items', function (Blueprint $table) {
            $table->dropIndex('sidebar_items_active_sort_id_idx');
        });
    }
};
