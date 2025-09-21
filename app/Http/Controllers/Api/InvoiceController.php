<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Http\Requests\InvoiceRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource with pagination and search.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Invoice::query()->latest();

        // Wyszukiwanie
        if ($search = $request->get('q')) {
            $query->search($search);
        }

        // Paginacja
        $perPage = $request->get('per_page', 10);
        $invoices = $query->paginate($perPage);

        return response()->json([
            'data' => $invoices->items(),
            'total' => $invoices->total(),
            'current_page' => $invoices->currentPage(),
            'per_page' => $invoices->perPage(),
            'last_page' => $invoices->lastPage(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(InvoiceRequest $request): JsonResponse
    {
        $invoice = Invoice::create($request->validated());

        return response()->json([
            'message' => 'Faktura została utworzona pomyślnie',
            'data' => $invoice
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Invoice $invoice): JsonResponse
    {
        return response()->json([
            'data' => $invoice
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(InvoiceRequest $request, Invoice $invoice): JsonResponse
    {
        $invoice->update($request->validated());

        return response()->json([
            'message' => 'Faktura została zaktualizowana pomyślnie',
            'data' => $invoice->fresh()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice): JsonResponse
    {
        $invoiceNumber = $invoice->invoice_number;
        $invoice->delete();

        return response()->json([
            'message' => "Faktura {$invoiceNumber} została usunięta pomyślnie"
        ]);
    }
}
