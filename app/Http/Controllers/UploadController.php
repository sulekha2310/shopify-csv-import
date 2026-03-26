<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Upload;
use App\Jobs\ProcessCsvImport;

class UploadController extends Controller
{
    public function index()
    {
        $uploads = Upload::latest()->get();
        return view('upload.index', compact('uploads'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('csv_file');
        $path = $file->store('csv_uploads');

        $upload = Upload::create([
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'status' => 'pending',
        ]);

        ProcessCsvImport::dispatch($upload);   // async job

        return redirect()->route('upload.index')
            ->with('success', 'CSV uploaded! Processing started in background.');
    }

    public function show(Upload $upload)
    {
        $importRecords = $upload->importRecords()->latest()->get();
        return view('upload.show', compact('upload', 'importRecords'));
    }
}