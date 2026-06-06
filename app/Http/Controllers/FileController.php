<?php

namespace App\Http\Controllers;

use App\Models\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class FileController extends Controller
{
    // Constructor remove karein - ye purana tareeqa hai
    // Naye Laravel mein middleware route mein lagate hain
    
    public function index(Request $request)
    {
        $query = File::where('user_id', Auth::id());

        if ($request->has('search') && $request->search) {
            $query->where('original_name', 'like', '%' . $request->search . '%');
        }

        $files = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('files.index', compact('files'));
    }

    public function create()
    {
        return view('files.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'files.*' => 'required|file|mimes:pdf,jpg,jpeg,png,zip,docx|max:10240'
        ], [
            'files.*.mimes' => 'Only PDF, JPG, PNG, ZIP, and DOCX files are allowed',
            'files.*.max' => 'Each file must not exceed 10MB'
        ]);

        if ($request->hasFile('files')) {
            foreach ($request->file('files') as $file) {
                $originalName = $file->getClientOriginalName();
                $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('uploads', $fileName, 'public');
                $fileSize = $file->getSize();
                $fileType = $file->getClientOriginalExtension();

                File::create([
                    'user_id' => Auth::id(),
                    'original_name' => $originalName,
                    'file_name' => $fileName,
                    'file_path' => $filePath,
                    'file_size' => $fileSize,
                    'file_type' => $fileType,
                ]);
            }

            return redirect()->route('files.index')->with('success', 'Files uploaded successfully!');
        }

        return redirect()->back()->with('error', 'No files selected.');
    }

    public function download(File $file)
    {
        if ($file->user_id !== Auth::id()) {
            abort(403);
        }

        $filePath = storage_path('app/public/' . $file->file_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->download($filePath, $file->original_name);
    }

    public function destroy(File $file)
    {
        if ($file->user_id !== Auth::id()) {
            abort(403);
        }

        Storage::disk('public')->delete($file->file_path);
        $file->delete();

        return redirect()->route('files.index')->with('success', 'File deleted successfully!');
    }

    public function preview(File $file)
    {
        if ($file->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$file->isImage()) {
            return redirect()->back()->with('error', 'Preview is only available for images.');
        }

        $filePath = storage_path('app/public/' . $file->file_path);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File not found.');
        }

        return response()->file($filePath);
    }
}