<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
         $menus = [
            [
                'name' => 'Dashboard',
                'route_name' => 'kasir.dashboard',
                'icon' => 'bi-grid-fill',
            ],
            [
                'name' => 'POS',
                'route_name' => 'kasir.pos.index',
                'icon' => 'bi-pc-display-horizontal',
            ],
            [
                'name' => 'Pembelian',
                'route_name' => 'kasir.purchase.index',
                'icon' => 'bi-cash-stack',
            ],
            [
                'name' => 'Produk',
                'route_name' => 'kasir.products.index',
                'icon' => 'bi-box-seam',
            ],
            [
                'name' => 'Kategori',
                'route_name' => 'kasir.categories.index',
                'icon' => 'bi-tags',
            ],
            [
                'name' => 'Member',
                'route_name' => 'kasir.members.index',
                'icon' => 'bi-people',
            ],
            [
                'name' => 'Kasir',
                'route_name' => 'kasir.cashiers.index',
                'icon' => 'bi-person-badge',
            ],
            [
                'name' => 'Modal',
                'route_name' => 'kasir.capitals.index',
                'icon' => 'bi-wallet2',
            ],
            [
                'name' => 'Aset Lancar',
                'route_name' => 'kasir.current-assets.index',
                'icon' => 'bi-bank',
            ],
            [
                'name' => 'Aset Tetap',
                'route_name' => 'kasir.fixed-assets.index',
                'icon' => 'bi-building',
            ],
            [
                'name' => 'Prive',
                'route_name' => 'kasir.prives.index',
                'icon' => 'bi-cash-coin',
            ],
            [
                'name' => 'Hutang Pihak Ketiga',
                'route_name' => 'kasir.third-party-debts.index',
                'icon' => 'bi-credit-card',
            ],
            [
                'name' => 'Piutang',
                'route_name' => 'kasir.receivables.index',
                'icon' => 'bi-receipt',
            ],
            [
                'name' => 'Hutang',
                'route_name' => 'kasir.payables.index',
                'icon' => 'bi-journal-text',
            ],
            [
                'name' => 'Pendapatan Lain',
                'route_name' => 'kasir.other-incomes.index',
                'icon' => 'bi-arrow-down-circle',
            ],
            [
                'name' => 'Pengeluaran Lain',
                'route_name' => 'kasir.other-expenses.index',
                'icon' => 'bi-arrow-up-circle',
            ],
            [
                'name' => 'Retur Stok',
                'route_name' => 'kasir.returnstock.index',
                'icon' => 'bi-arrow-repeat',
            ],
            [
                'name' => 'Produksi/Panen',
                'route_name' => 'kasir.harvest.index',
                'icon' => 'bi-basket',
            ],
            [
                'name' => 'Posting',
                'route_name' => 'kasir.posts.index',
                'icon' => 'bi-file-earmark-text',
            ],
            [
                'name' => 'Profil Usaha',
                'route_name' => 'kasir.profiles.index',
                'icon' => 'bi-building-gear',
            ],
           
        ];

        foreach ($menus as $menu) {
            Menu::updateOrCreate(
                ['route_name' => $menu['route_name']],
                $menu
            );
        }
    }
}
