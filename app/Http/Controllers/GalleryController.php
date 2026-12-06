<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Rent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = array(
            'id' => "posts",
            'menu' => 'Gallery',
            'galleries' => Post::where('picture', '!=',
                '')->whereNotNull('picture')->orderBy('created_at', 'desc')->paginate(30)
        );
        return view('gallery.index')->with($data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $rents = Rent::all();

        return view('gallery.create', compact('rents'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required|max:255',
            'description' => 'required',
            'picture' => 'image|nullable|max:1999',
            'rent_id' => 'nullable|exists:rents,id',
        ]);

        if ($request->hasFile('picture')) {
            $extension = $request->file('picture')->getClientOriginalExtension();
            $basename = uniqid() . time();
            $filenameSimpan = "{$basename}.{$extension}";
            $request->file('picture')->storeAs('posts_image', $filenameSimpan, 'public');
        } else {
            $filenameSimpan = 'noimage.png';
        }

        $post = new Post;
        $post->picture = $filenameSimpan;
        $post->title = $request->input('title');
        $post->description = $request->input('description');
        $post->rent_id = $request->input('rent_id');
        $post->save();

        return redirect()->route('gallery.index')->with('success', 'Berhasil menambahkan data baru');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gallery = Post::findOrFail($id);
        $rents = Rent::all();

        return view('gallery.edit', compact('gallery', 'rents'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'title' => 'required|max:255',
            'description' => 'required',
            'picture' => 'image|nullable|max:1999',
            'rent_id' => 'nullable|exists:rents,id',
        ]);

        $post = Post::findOrFail($id);

        if ($request->hasFile('picture')) {
            if ($post->picture && $post->picture !== 'noimage.png') {
                Storage::disk('public')->delete('posts_image/' . $post->picture);
            }

            $extension = $request->file('picture')->getClientOriginalExtension();
            $basename = uniqid() . time();
            $filenameSimpan = "{$basename}.{$extension}";
            $request->file('picture')->storeAs('posts_image', $filenameSimpan, 'public');
            $post->picture = $filenameSimpan;
        }

        $post->title = $request->input('title');
        $post->description = $request->input('description');
        $post->rent_id = $request->input('rent_id');
        $post->save();

        return redirect()->route('gallery.index')->with('success', 'Berhasil memperbarui data');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);

        if ($post->picture && $post->picture !== 'noimage.png') {
            Storage::disk('public')->delete('posts_image/' . $post->picture);
        }

        $post->delete();

        return redirect()->route('gallery.index')->with('success', 'Berhasil menghapus data');
    }
}
