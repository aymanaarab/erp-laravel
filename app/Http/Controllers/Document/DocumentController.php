<?php

namespace App\Http\Controllers\Document;

use App\Http\Controllers\Controller;
use App\Services\DocumentService;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    protected DocumentService $documentService;

    public function __construct(DocumentService $documentService)
    {
        $this->documentService = $documentService;
    }

    public function index(Request $request)
    {
        $documents = $this->documentService->getAll($request->all());
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
            'file_type' => 'nullable|string|max:100',
            'category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
        ]);

        $document = $this->documentService->uploadDocument($validated);
        $this->logActivity('created', 'documents', $document->id, null, $validated);

        return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
    }

    public function destroy(int $id)
    {
        $old = $this->documentService->findById($id)->toArray();
        $this->documentService->deleteDocument($id);
        $this->logActivity('deleted', 'documents', $id, $old);

        return redirect()->route('documents.index')->with('success', 'Document deleted successfully.');
    }
}
