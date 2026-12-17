<?php

namespace App\Http\Controllers;

use App\Enums\MovementType;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;

class StockMovementController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $validated = $request->validate([
            'warehouse_id' => ['required', 'exists:warehouses,id'],
            'type' => ['required', Rule::in(array_column(MovementType::standardCases(), 'value'))],
            'quantity' => ['required', 'integer', 'not_in:0'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $type = MovementType::from($validated['type']);
        $qty = (int) $validated['quantity'];

        // Received must be positive; Sold & Damaged must be positive inputs that subtract; Adjustment can be + or -
        if ($type !== MovementType::Adjustment && $qty < 1) {
            return back()
                ->withErrors(['quantity' => 'Quantity must be at least 1 for ' . $type->value . '.'])
                ->withInput();
        }

        $delta = match ($type) {
            MovementType::Received => $qty,
            MovementType::Sold, MovementType::Damaged => -$qty,
            MovementType::Adjustment => $qty,
        };

        $pivot = $product->warehouses()->where('warehouse_id', $validated['warehouse_id'])->first();
        $currentQty = $pivot ? $pivot->pivot->quantity : 0;
        $newQty = $currentQty + $delta;

        if ($newQty < 0) {
            return back()
                ->withErrors(['quantity' => "Insufficient stock in that warehouse (current stock: {$currentQty})."])
                ->withInput();
        }

        DB::transaction(function () use ($request, $product, $validated, $type, $delta, $newQty, $pivot) {
            StockMovement::create([
                'product_id' => $product->id,
                'warehouse_id' => $validated['warehouse_id'],
                'user_id' =>$request->user()->id,
                'type' => $type,
                'quantity' => $delta,
                'note' => $validated['note'] ?? null,
            ]);

            if ($pivot) {
                $product->warehouses()->updateExistingPivot($validated['warehouse_id'], [
                    'quantity' => $newQty,
                ]);
            } else {
                $product->warehouses()->attach($validated['warehouse_id'], [
                    'quantity' => $newQty,
                ]);
            }
        });

        return back()->with('success', 'Stock movement recorded.');
    }

    public function transfer(Request $request, Product $product)
    {
        $validated = $request->validate([
            'from_warehouse_id' => ['required', 'exists:warehouses,id'],
            'to_warehouse_id' => ['required', 'exists:warehouses,id', 'different:from_warehouse_id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:500'],
        ], [
            'to_warehouse_id.different' => 'The destination warehouse must be different from the source warehouse.',
        ]);

        $qty = (int) $validated['quantity'];

        $fromPivot = $product->warehouses()->where('warehouse_id', $validated['from_warehouse_id'])->first();
        $fromCurrentQty = $fromPivot ? $fromPivot->pivot->quantity : 0;

        if ($fromCurrentQty - $qty < 0) {
            return back()
                ->withErrors(['transfer_quantity' => "Insufficient stock to transfer (available: {$fromCurrentQty})."])
                ->withInput();
        }

        $toPivot = $product->warehouses()->where('warehouse_id', $validated['to_warehouse_id'])->first();
        $toCurrentQty = $toPivot ? $toPivot->pivot->quantity : 0;

        DB::transaction(function () use ($product, $validated, $qty, $fromCurrentQty, $toPivot, $toCurrentQty) {
            $note = $validated['note'] ?? null;

            // recirds transferOut and deducts from source warehouse
            StockMovement::create([
                'product_id' => $product->id,
                'warehouse_id' => $validated['from_warehouse_id'],
                'user_id' => Auth::id(),

                'type' => MovementType::TransferOut,
                'quantity' => -$qty,
                'note' => $note,
            ]);

            $product->warehouses()->updateExistingPivot($validated['from_warehouse_id'], [
                'quantity' => $fromCurrentQty - $qty,
            ]);

            // records transferIn and adds destination to warehouse
            StockMovement::create([
                'product_id' => $product->id,
                'warehouse_id' => $validated['to_warehouse_id'],
                'user_id' => Auth::id(),
                'type' => MovementType::TransferIn,
                'quantity' => $qty,
                'note' => $note,
            ]);

            if ($toPivot) {
                $product->warehouses()->updateExistingPivot($validated['to_warehouse_id'], [
                    'quantity' => $toCurrentQty + $qty,
                ]);
            } else {
                $product->warehouses()->attach($validated['to_warehouse_id'], [
                    'quantity' => $qty,
                ]);
            }
        });

        return back()->with('success', 'Stock transferred successfully.');
    }

    public function exportCsv(Request $request, Product $product)
{
    $movements = $product->stockMovements()
        ->with(['warehouse', 'user'])
        ->when($request->warehouse_id, fn ($q, $id) => $q->where('warehouse_id', $id))
        ->latest()
        ->get();

    $filename = "{$product->sku}-movements.csv";

    return response()->streamDownload(function () use ($movements) {
        $handle = fopen('php://output', 'w');
        fputcsv($handle, ['Date', 'Warehouse', 'Code', 'Type', 'Quantity', 'Recorded By', 'Note']);

        foreach ($movements as $m) {
            fputcsv($handle, [
                $m->created_at->format('Y-m-d H:i:s'),
                $m->warehouse->name,
                $m->warehouse->code,
                $m->type->value,
                $m->quantity,
                $m->user->name,
                $m->note ?? '',
            ]);
        }

        fclose($handle);
    }, $filename, ['Content-Type' => 'text/csv']);
}
}

