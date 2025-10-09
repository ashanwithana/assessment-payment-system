<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Jobs\ProcessPaymentFile;
use Illuminate\Support\Facades\Storage;

class PaymentUploadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:20480',
        ]);

        try {
            $file = $request->file('file');
            $folder = env('S3_BUCKET_FOLDER', '');

            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

            $extension = $file->getClientOriginalExtension();

            $fileName = $originalName . '_' . now()->format('Ymd_His') . '.' . $extension;

            $filePath = $file->storeAs($folder, $fileName, 's3');

            ProcessPaymentFile::dispatch($filePath);

            return redirect()->back()->with('success', 'File uploaded and processing queued successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Upload failed: ' . $e->getMessage());
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
