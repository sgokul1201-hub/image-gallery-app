<?php

namespace App\Http\Controllers;

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Image;
use Illuminate\Support\Facades\File;

class ImageController extends Controller
{
    public function index()
    {
        $images = Image::latest()->get();
        return view('gallery', compact('images'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'images.*' => 'required|mimes:jpg,jpeg,png,gif,bmp,tiff,tif,svg,webp,ico,heic,raw,psd,eps,pdf|max:256000'
        ]);

        foreach ($request->file('images') as $file) {
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads'), $filename);

            Image::create([
                'filename' => $filename
            ]);
        }

        return redirect('/')->with('success', 'Images uploaded successfully!');
    }

    public function show($id)
    {
        $image = Image::findOrFail($id);
        return view('show', compact('image'));
    }

    public function destroy($id)
    {
        $image = Image::findOrFail($id);
        $filePath = public_path('uploads/' . $image->filename);

        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        $image->delete();
        return redirect('/')->with('success', 'Image deleted successfully!');
    }
}
