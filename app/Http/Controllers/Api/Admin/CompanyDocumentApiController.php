<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Api\ApiController;
use App\Models\CompanyDocument;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompanyDocumentApiController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $query = CompanyDocument::with('uploader')->orderBy('expiry_date', 'asc')->latest();

        if ($request->filled('document_type')) {
            $query->where('document_type', $request->document_type);
        }

        return $this->success($query->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'document_type' => 'required|in:trade_license,wakala,ejari,establishment_card,mulkiya,other',
            'title' => 'required|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'organization_id' => 'nullable|integer',
            'company_id' => 'nullable|integer',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        unset($data['file']);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('company-documents', 'public');
        }
        $data['uploaded_by'] = auth('api')->id();

        $doc = CompanyDocument::create($data);

        return $this->success($doc->load('uploader'), 'Company document added successfully.', 201);
    }

    public function update(Request $request, CompanyDocument $companyDocument): JsonResponse
    {
        $data = $request->validate([
            'document_type' => 'sometimes|required|in:trade_license,wakala,ejari,establishment_card,mulkiya,other',
            'title' => 'sometimes|required|string|max:255',
            'document_number' => 'nullable|string|max:255',
            'issue_date' => 'nullable|date',
            'expiry_date' => 'nullable|date',
            'notes' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        unset($data['file']);
        if ($request->hasFile('file')) {
            if ($companyDocument->file_path) {
                Storage::disk('public')->delete($companyDocument->file_path);
            }
            $data['file_path'] = $request->file('file')->store('company-documents', 'public');
        }

        $companyDocument->update($data);

        return $this->success($companyDocument->load('uploader'), 'Company document updated successfully.');
    }

    public function destroy(CompanyDocument $companyDocument): JsonResponse
    {
        $companyDocument->delete();
        return $this->success(null, 'Company document deleted successfully.');
    }
}
