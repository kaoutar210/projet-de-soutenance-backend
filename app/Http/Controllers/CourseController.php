<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class CourseController extends Controller
{
    public function index()
    {
        return response()->json([
            'courses' => Course::with('language')->get()
        ]);
    }

    public function byLanguage($languageId)
    {
        $courses = Course::where('language_id', $languageId)->get();
        return response()->json(['courses' => $courses]);
    }

    public function show($id)
    {
        $course = Course::find($id);
        if (!$course) {
            return response()->json(['message' => 'Course not found'], 404);
        }
        return response()->json($course);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'language_id' => 'required|exists:languages,id',
            'level' => 'required|string',
            'file' => 'required|mimes:pdf|max:20480',
        ]);

        $uploaded = Cloudinary::uploadFile(
            $request->file('file')->getRealPath(),
            ['folder' => 'courses', 'resource_type' => 'raw']
        );

        $course = Course::create([
            'title' => $request->title,
            'language_id' => $request->language_id,
            'level' => $request->level,
            'description' => $request->description,
            'file_path' => $uploaded->getSecurePath(),
            'category' => $request->category,
        ]);

        return response()->json([
            'message' => 'Course created successfully',
            'course' => $course
        ]);
    }

    public function destroy($id)
    {
        $course = Course::findOrFail($id);
        $course->delete();
        return response()->json(['message' => 'Course deleted successfully']);
    }
}