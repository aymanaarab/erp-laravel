<?php

namespace App\Services;

use App\Models\Document;
use Illuminate\Support\Facades\Storage;

class DocumentService extends BaseService
{
    public function __construct()
    {
        parent::__construct(new Document());
    }

    public function uploadDocument(array $data): Document
    {
        if (isset($data['file']) && $data['file']->isValid()) {
            $path = $data['file']->store('documents', 'public');
            $data['file_path'] = $path;
            $data['file_size'] = $data['file']->getSize();
            $data['file_type'] = $data['file']->getClientMimeType();
            $data['uploaded_by'] = auth()->id();
            unset($data['file']);
        }

        return Document::create($data);
    }

    public function deleteDocument(int $id): bool
    {
        $document = Document::findOrFail($id);
        if ($document->file_path) {
            Storage::disk('public')->delete($document->file_path);
        }
        return $document->delete();
    }
}
