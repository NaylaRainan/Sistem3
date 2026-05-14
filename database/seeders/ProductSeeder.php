<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Stock;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $products = [
            [
                'sku' => 'NET-001',
                'name' => 'Laptop ASUS ROG',
                'description' => 'Laptop gaming ASUS ROG dengan prosesor Intel i7',
                'category_id' => 2,
                'purchase_price' => 15000000,
                'selling_price' => 17500000,
                'min_stock' => 5,
                'max_stock' => 50,
                'unit' => 'unit',
                'is_active' => true
            ],
            [
                'sku' => 'NET-002',
                'name' => 'Mouse Logitech MX Master 3',
                'description' => 'Mouse wireless Logitech MX Master 3',
                'category_id' => 5,
                'purchase_price' => 1500000,
                'selling_price' => 1850000,
                'min_stock' => 10,
                'max_stock' => 100,
                'unit' => 'unit',
                'is_active' => true
            ],
            [
                'sku' => 'NET-003',
                'name' => 'Router TP-Link Archer AX6000',
                'description' => 'Router WiFi 6 TP-Link Archer AX6000',
                'category_id' => 3,
                'purchase_price' => 3500000,
                'selling_price' => 4200000,
                'min_stock' => 3,
                'max_stock' => 30,
                'unit' => 'unit',
                'is_active' => true
            ],
            [
                'sku' => 'NET-004',
                'name' => 'Windows 11 Pro License',
                'description' => 'Lisensi Windows 11 Pro OEM',
                'category_id' => 4,
                'purchase_price' => 1500000,
                'selling_price' => 2100000,
                'min_stock' => 20,
                'max_stock' => 100,
                'unit' => 'license',
                'is_active' => true
            ],
            [
                'sku' => 'NET-005',
                'name' => 'Samsung SSD 1TB',
                'description' => 'SSD Samsung 970 EVO Plus 1TB NVMe',
                'category_id' => 2,
                'purchase_price' => 1200000,
                'selling_price' => 1450000,
                'min_stock' => 8,
                'max_stock' => 80,
                'unit' => 'unit',
                'is_active' => true
            ],
            [
                'sku' => 'NET-006',
                'name' => 'Monitor LG 27" 4K',
                'description' => 'Monitor LG 27 inch 4K UHD',
                'category_id' => 1,
                'purchase_price' => 5500000,
                'selling_price' => 6500000,
                'min_stock' => 2,
                'max_stock' => 20,
                'unit' => 'unit',
                'is_active' => true
            ],
            [
                'sku' => 'NET-007',
                'name' => 'Keyboard Mechanical RGB',
                'description' => 'Keyboard mechanical dengan backlight RGB',
                'category_id' => 5,
                'purchase_price' => 800000,
                'selling_price' => 1100000,
                'min_stock' => 15,
                'max_stock' => 150,
                'unit' => 'unit',
                'is_active' => true
            ],
            [
                'sku' => 'NET-008',
                'name' => 'Switch Cisco 24 Port',
                'description' => 'Switch Cisco Catalyst 24 port Gigabit',
                'category_id' => 3,
                'purchase_price' => 8000000,
                'selling_price' => 9500000,
                'min_stock' => 1,
                'max_stock' => 10,
                'unit' => 'unit',
                'is_active' => true
            ]
        ];

        foreach ($products as $product) {
            $createdProduct = Product::create($product);
            
            // Create stock entry with random quantities
            $quantity = rand(1, 50);
            Stock::create([
                'product_id' => $createdProduct->id,
                'quantity' => $quantity,
                'reserved' => 0,
                'last_updated' => now()
            ]);
            
            // Create initial stock movement
            StockMovement::create([
                'product_id' => $createdProduct->id,
                'type' => 'in',
                'quantity' => $quantity,
                'reference' => 'INITIAL_STOCK',
                'description' => 'Stok awal',
                'unit_cost' => $product['purchase_price'],
                'user_id' => 1 // Admin
            ]);
        }

        // Create sample customers
        $customers = [
            ['code' => 'CUST-001', 'name' => 'PT. Teknologi Maju', 'email' => 'info@tekmaju.com', 'phone' => '021-5551234'],
            ['code' => 'CUST-002', 'name' => 'CV. Komputer Cerdas', 'email' => 'sales@kompcerdas.com', 'phone' => '021-5555678'],
            ['code' => 'CUST-003', 'name' => 'UD. Digital Solution', 'email' => 'contact@digitalsol.com', 'phone' => '021-5559012']
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // Create sample sales
        if (Sale::count() == 0) {
            for ($i = 0; $i < 5; $i++) {
                DB::transaction(function () use ($i) {
                    $sale = Sale::create([
                        'invoice_number' => 'INV-' . date('Ym') . sprintf('%04d', $i + 1),
                        'customer_id' => rand(1, 3),
                        'sale_date' => now()->subDays(rand(0, 7)),
                        'subtotal' => 0,
                        'tax' => 0,
                        'discount' => 0,
                        'total' => 0,
                        'paid_amount' => 0,
                        'change' => 0,
                        'payment_method' => ['cash', 'transfer'][rand(0, 1)],
                        'status' => 'paid',
                        'user_id' => 2 // Kasir
                    ]);

                    $subtotal = 0;
                    $numItems = rand(1, 3);
                    $productIds = range(1, 8);
                    shuffle($productIds);
                    
                    for ($j = 0; $j < $numItems; $j++) {
                        $product = Product::find($productIds[$j]);
                        $quantity = rand(1, 3);
                        $unitPrice = $product->selling_price;
                        $itemSubtotal = $quantity * $unitPrice;
                        
                        SaleDetail::create([
                            'sale_id' => $sale->id,
                            'product_id' => $product->id,
                            'quantity' => $quantity,
                            'unit_price' => $unitPrice,
                            'subtotal' => $itemSubtotal,
                            'discount' => 0
                        ]);
                        
                        $subtotal += $itemSubtotal;
                        
                        // Update stock
                        $stock = $product->stock;
                        if ($stock && $stock->quantity >= $quantity) {
                            $stock->quantity -= $quantity;
                            $stock->last_updated = now();
                            $stock->save();
                            
                            StockMovement::create([
                                'product_id' => $product->id,
                                'type' => 'out',
                                'quantity' => $quantity,
                                'reference' => $sale->invoice_number,
                                'description' => 'Penjualan ' . $sale->invoice_number,
                                'user_id' => 2
                            ]);
                        }
                    }
                    
                    $total = $subtotal;
                    $sale->update([
                        'subtotal' => $subtotal,
                        'total' => $total,
                        'paid_amount' => $total
                    ]);
                });
            }
        }
    }
}
