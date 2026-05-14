<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TP;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class TPController extends Controller
{
    public function index(Request $request)
    {
        $query = Tp::query();
        if ($request->category) {
            $query->where('category', $request->category);
        }
        $tps = $query->latest()->get();
        return response()->json([
            'tps' => $tps,
            'stats' => [
                'total' => Tp::count(),
                'averageDifficulty' => 'Intermédiaire',
                'activeStudents' => 120
            ]
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'tp_file' => 'nullable|mimes:pdf|max:20480',
            'thumbnail' => 'nullable|image',
        ]);

        $filePath = null;
        $thumbnailPath = null;

        if ($request->hasFile('tp_file')) {
            $uploaded = Cloudinary::uploadFile(
                $request->file('tp_file')->getRealPath(),
                ['folder' => 'tp', 'resource_type' => 'raw']
            );
            $filePath = $uploaded->getSecurePath();
        }

        if ($request->hasFile('thumbnail')) {
            $uploaded = Cloudinary::upload(
                $request->file('thumbnail')->getRealPath(),
                ['folder' => 'thumbnails']
            );
            $thumbnailPath = $uploaded->getSecurePath();
        }

        $tp = Tp::create([
            'title' => $request->title,
            'category' => $request->category,
            'difficulty' => $request->difficulty,
            'description' => $request->description,
            'instructions' => $request->instructions,
            'estimated_time' => $request->estimated_time,
            'is_published' => $request->is_published,
            'auto_correction' => $request->auto_correction,
            'file_path' => $filePath,
            'thumbnail' => $thumbnailPath,
        ]);

        return response()->json([
            'message' => 'TP créé avec succès',
            'tp' => $tp
        ]);
    }

    public function destroy($id)
    {
        $tp = Tp::findOrFail($id);
        $tp->delete();
        return response()->json(['message' => 'TP deleted successfully']);
    }

    public function show($id)
    {
        return TP::findOrFail($id);
    }
}