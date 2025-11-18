<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
public function up(): void
{
Schema::table('products', function (Blueprint $table) {
if (! Schema::hasColumn('products', 'is_featured')) {
$table->boolean('is_featured')->default(false)->after('price');
}
if (! Schema::hasColumn('products', 'sales_count')) {
$table->unsignedBigInteger('sales_count')->default(0)->after('is_featured');
}
// Make sure stock exists (no-op if already)
if (! Schema::hasColumn('products', 'stock')) {
$table->integer('stock')->default(0)->after('sales_count');
}
});
}


public function down(): void
{
Schema::table('products', function (Blueprint $table) {
if (Schema::hasColumn('products', 'is_featured')) {
$table->dropColumn('is_featured');
}
if (Schema::hasColumn('products', 'sales_count')) {
$table->dropColumn('sales_count');
}
// don't remove stock automatically to avoid data loss; remove manually if desired
});
}
};