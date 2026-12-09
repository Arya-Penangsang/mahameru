<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::with('user')->latest('id');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%$q%")
                    ->orWhere('excerpt', 'like', "%$q%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $posts = $query->paginate(10)->withQueryString();
        $categories = ['Berita Kearsipan', 'Kegiatan Alih Media', 'Edukasi Sejarah', 'Pengumuman'];

        return view('admin.post.index', compact('posts', 'categories'));
    }

    public function create()
    {
        $categories = ['Berita Kearsipan', 'Kegiatan Alih Media', 'Edukasi Sejarah', 'Pengumuman'];
        return view('admin.post.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:50',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:300',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $filename = 'post_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/posts');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['thumbnail'] = 'uploads/posts/' . $filename;
        }

        $validated['user_id'] = $request->user()->id;
        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);

        Post::create($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Berita/Artikel berhasil dipublikasikan.');
    }

    public function edit(Post $post)
    {
        $categories = ['Berita Kearsipan', 'Kegiatan Alih Media', 'Edukasi Sejarah', 'Pengumuman'];
        return view('admin.post.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'category' => 'required|string|max:50',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:300',
            'status' => 'required|in:draft,published',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        if ($request->hasFile('thumbnail')) {
            // Hapus file lama jika ada
            if ($post->thumbnail && File::exists(public_path($post->thumbnail))) {
                File::delete(public_path($post->thumbnail));
            }
            $file = $request->file('thumbnail');
            $filename = 'post_' . time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $destination = public_path('uploads/posts');
            if (!File::exists($destination)) {
                File::makeDirectory($destination, 0755, true);
            }
            $file->move($destination, $filename);
            $validated['thumbnail'] = 'uploads/posts/' . $filename;
        }

        $post->update($validated);

        return redirect()->route('admin.posts.index')->with('success', 'Berita/Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post)
    {
        if ($post->thumbnail && File::exists(public_path($post->thumbnail))) {
            File::delete(public_path($post->thumbnail));
        }

        $post->delete();

        return redirect()->route('admin.posts.index')->with('success', 'Berita berhasil dihapus.');
    }
}
