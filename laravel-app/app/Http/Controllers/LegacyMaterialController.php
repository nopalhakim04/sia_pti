<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class LegacyMaterialController extends Controller
{
    public function download(Request $request): BinaryFileResponse
    {
        $materialId = $request->query('id');
        abort_unless(
            is_string($materialId) && preg_match('/\A[a-f0-9]{32}\z/', $materialId),
            Response::HTTP_NOT_FOUND
        );

        require_once base_path('legacy/backend/includes/lecturer_materials.php');

        $material = null;
        foreach (lecturerMaterialRecords() as $record) {
            if (isset($record['id']) && is_string($record['id']) && hash_equals($record['id'], $materialId)) {
                $material = $record;
                break;
            }
        }

        abort_unless(
            is_array($material)
            && ! empty($material['stored_name'])
            && ! empty($material['file_name'])
            && preg_match('/\A[a-f0-9]{32}\.(pdf|doc|docx|ppt|pptx|xls|xlsx|png|jpg|jpeg)\z/', $material['stored_name']),
            Response::HTTP_NOT_FOUND
        );

        $path = lecturerMaterialStoragePath().'/'.$material['stored_name'];
        abort_unless(is_file($path) && is_readable($path), Response::HTTP_NOT_FOUND);

        $mimeTypes = [
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'ppt' => 'application/vnd.ms-powerpoint',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'xls' => 'application/vnd.ms-excel',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'png' => 'image/png',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
        ];
        $extension = strtolower(pathinfo($material['stored_name'], PATHINFO_EXTENSION));
        $downloadName = basename($material['file_name']);

        return response()->download($path, $downloadName, [
            'Content-Type' => $mimeTypes[$extension],
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
