<?php

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Univpancasila\StorageUp\Facades\StorageUp;
use Univpancasila\StorageUp\Models\StorageFile;

Route::get('/', function () {
    $user = User::first();

    $files = StorageUp::getFile($user, 'test-uploads');
    return view('welcome', compact('files'));
});
Route::post('/test-upload', function (Request $request) {
    $user = User::first(); // or auth()->user()

    if (!$request->hasFile('file')) {
        return response()->json(['error' => 'No file uploaded'], 400);
    }

    try {
        $file = StorageUp::apiKey(config('storageup.api_keys.default'))
            ->for($user)
            ->collection('test-uploads')
            ->upload($request->file('file'));


        $result = json_encode([
            'success' => true,
            'file' => [
                'id' => $file->id,
                'original_name' => $file->original_name,
                'filename' => $file->filename,
                'url' => $file->url,
                'collection' => $file->collection_name,
            ]
        ]);
        return redirect()->back()->with('success', $result);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ], 500);
    }
});


Route::delete('/test-delete/{id}', function ($id) {
    $file = StorageFile::findOrFail($id);
    try {
        $deleted = StorageUp::deleteFile($file);
        return redirect()->back()->with('success', 'File deleted successfully');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', $e->getMessage());
    }
});
