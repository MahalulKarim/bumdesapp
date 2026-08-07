<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\BiologicalAsset;
use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
use App\Models\Profile;
use App\Models\StockMutation;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PagesController extends Controller
{
    //
    public function index()
    {
        // $product=Product::paginate(5);

           $product = Product::withCount('transactionDetails') // Menghasilkan 'transaction_details_count'
            ->orderBy('transaction_details_count', 'desc')   // Urutkan dari yang paling banyak dibeli
            ->paginate(6);
        $totalProduct=Product::count();
        $totalAssetBiologis=BiologicalAsset::count();
        $totalTransaction=Transaction::count();
        $totalPanen=StockMutation::where('type','panen')->count();
        $totalPost=Post::count();
        $totalItemsSoldAllTime = DB::table('transaction_details')->sum('qty') ?? 0; 
        $post=Post::with('user')->latest()->paginate(4);

        return view('guest.index',compact('totalItemsSoldAllTime','product','totalProduct','totalAssetBiologis','totalTransaction','totalPanen','totalPost','post'));
    }
    public function product(Request $request)
    {
    // 1. Ambil data inputan dari form filter
    $search = $request->input('search');
    $category_id = $request->input('category_id');

    // 2. Susun query dasar beserta hitungan transaksi terlaris
    $product = Product::withCount('transactionDetails')
        
        // Filter Berdasarkan Nama Produk (jika input 'search' diisi)
        ->when($search, function($query, $search) {
            return $query->where('name', 'like', '%' . $search . '%');
        })
        
        // Filter Berdasarkan Kategori (jika input 'category_id' diisi)
        // Opsi A: Jika menggunakan Relasi (Tabel Products punya 'category_id')
        ->when($category_id, function($query, $category_id) {
            return $query->where('category_id', $category_id);
        })
        
        /* Opsi B: Jika kolom kategori di tabel product langsung berupa string biasa (misal nama kategorinya langsung), gunakan ini:
        ->when($category_id, function($query, $category_id) {
            return $query->where('category', $category_id);
        })
        */

        ->orderBy('transaction_details_count', 'desc')   // Tetap urutkan dari yang terlaris
        ->paginate(9)
        ->withQueryString(); // CRITICAL: Agar parameter filter tidak hilang saat klik pindah halaman paginasi

    // 3. Ambil semua kategori untuk ditampilkan di dropdown form filter <select>
    $categories = Category::all(); 

    // 4. Return ke view bawa serta data produk, kategori, dan inputan lama (old input)
        return view('guest.productIndex', compact('product', 'categories', 'search', 'category_id'));
    }
    public function productDetail($id)
    {
         $product = Product::withCount('transactionDetails') // Menghasilkan 'transaction_details_count'
            ->where('id',$id)->first();
            return view('guest.productDetail', compact('product'));
            
    }
    public function postIndex(Request $request)
    {
        // 1. Ambil data inputan dari form filter
        $search = $request->input('search');

        // 2. Susun query dasar beserta hitungan transaksi terlaris
        $post = Post::when($search, function($query, $search) {
                return $query->where('title', 'like', '%' . $search . '%');
            })
            
        

      
        ->latest()
        ->paginate(9)
        ->withQueryString(); // CRITICAL: Agar parameter filter tidak hilang saat klik pindah halaman paginasi

    // 4. Return ke view bawa serta data produk, kategori, dan inputan lama (old input)
        return view('guest.postIndex', compact('post', 'search'));
    }
    public function postShow($slug)
    {
        $post = Post::where('slug',$slug)->first();
        $otherPost = Post::where('slug','!=',$slug)->latest()->paginate(10);
        return view('guest.postDetail', compact('post', 'otherPost'));
    }
    public function about()
    {
        $profile = Profile::first() ?? new Profile();
        return view('guest.aboutIndex', compact('profile'));
    }
}
