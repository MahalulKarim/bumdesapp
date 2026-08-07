<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    //
public function index(Request $request)
{
    $query = Post::with('user');
    
    // Filter berdasarkan Tanggal (dibuat mulai dari tanggal tersebut)
    if ($request->filled('start_date')) {
        $query->whereDate('created_at', '>=', $request->start_date);
    }
    
    // Filter berdasarkan User
    if ($request->filled('user_id')) {
        $query->where('user_id', $request->user_id);
    }

    $posts = $query->latest()->where('user_id',auth()->id())->paginate(25)->withQueryString(); // withQueryString agar filter tidak hilang saat ganti halaman
    $users = User::all();
    
    return view('kasir.posts.index', compact('posts', 'users'));
}

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required', 'content' => 'required', 'image' => 'image|max:2048']);
        
        $data['image'] = null;

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                
                // Bersihkan nama file dari spasi agar aman di URL
                $namaOriginal = str_replace(' ', '_', $image->getClientOriginalName());
                $nameimage = time() . '_' . $namaOriginal;
                
                // Pindahkan file langsung ke folder public/image_pegawai
                $image->move(public_path('post'), $nameimage);
                $data['image']=$nameimage;
            }

       
        
        $data['user_id'] = auth()->id();
        $data['slug'] = Str::slug($request->title);
        
        Post::create($data);
        return back()->with('success', 'Berita berhasil diterbitkan!');
    }
    public function update(Request $request, $id)
    {
        // 1. Validasi
        $request->validate([
            'title' => 'required|max:255',
            'content' => 'required',
            'image' => 'nullable|image|max:2048' // max 2MB
        ]);

        $post = Post::findOrFail($id);

        // 2. Persiapkan data
        $data = [
            'title' => $request->title,
            'slug'  => Str::slug($request->title),
            'content' => $request->content,
        ];

        if ($request->hasFile('image')) {
                
                $imagePath = public_path('post/' . $post->image);
                if ($post->image && File::exists($imagePath)) {
                    File::delete($imagePath);
                }

                $image = $request->file('image');
                
                // Bersihkan nama file dari spasi agar aman di URL
                $namaOriginal = str_replace(' ', '_', $image->getClientOriginalName());
                $nameimage = time() . '_' . $namaOriginal;
                
                // Pindahkan file langsung ke folder public/image_pegawai
                $image->move(public_path('post'), $nameimage);
                $data['image']=$nameimage;
            }

        // 4. Update data
        $post->update($data);

        return redirect()->back()->with('success', 'Berita berhasil diupdate!');
    }
    public function destroy($id)
    {
        $post = Post::findOrFail($id);

        // Hapus file gambar dari folder public/posts
        if ($post->image && Storage::disk('public')->exists($post->image)) {
            Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return redirect()->back()->with('success', 'Berita berhasil dihapus!');
    }
}
