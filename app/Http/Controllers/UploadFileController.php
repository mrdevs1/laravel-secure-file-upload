
<?php

namespace App\Http\Controllers;

use App\Http\Requests\UploadFileRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class UploadFileController extends Controller
{
    public function store(
        UploadFileRequest $request
    ): JsonResponse {
        $file = $request->file('file');

        $path = $file->store(
            'documents',
            'private_uploads'
        );

        if ($path === false) {
            return response()->json([
                'message' => 'File upload failed.',
            ], 500);
        }

        return response()->json([
            'message' => 'File uploaded successfully.',
            'path' => $path,
        ], 201);
    }
}
