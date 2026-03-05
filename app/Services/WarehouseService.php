<?php

namespace App\Services;

use App\Models\MaterialsMovement;
use App\Models\Nomenclature;
use App\Models\Warehouse;
use App\Models\WarehouseBalance;
use Illuminate\Support\Facades\DB;

class WarehouseService
{
    public function receipt(int $warehouseId, int $nomenclatureId, float $quantity, ?string $batchNumber = null, ?string $documentRef = null): MaterialsMovement
    {
        return DB::transaction(function () use ($warehouseId, $nomenclatureId, $quantity, $batchNumber, $documentRef) {
            $movement = MaterialsMovement::create([
                'type' => 'receipt',
                'warehouse_id' => $warehouseId,
                'nomenclature_id' => $nomenclatureId,
                'batch_number' => $batchNumber,
                'quantity' => $quantity,
                'user_id' => auth()->id(),
                'document_ref' => $documentRef,
            ]);
            $this->updateBalance($warehouseId, $nomenclatureId, $batchNumber, $quantity);
            return $movement;
        });
    }

    public function issue(int $warehouseId, int $nomenclatureId, float $quantity, ?int $productionOrderId = null, ?string $batchNumber = null): MaterialsMovement
    {
        return DB::transaction(function () use ($warehouseId, $nomenclatureId, $quantity, $productionOrderId, $batchNumber) {
            $this->ensureBalance($warehouseId, $nomenclatureId, $batchNumber, $quantity);
            $movement = MaterialsMovement::create([
                'type' => 'issue',
                'warehouse_id' => $warehouseId,
                'nomenclature_id' => $nomenclatureId,
                'batch_number' => $batchNumber,
                'quantity' => -$quantity,
                'production_order_id' => $productionOrderId,
                'user_id' => auth()->id(),
            ]);
            $this->updateBalance($warehouseId, $nomenclatureId, $batchNumber, -$quantity);
            return $movement;
        });
    }

    public function transfer(int $fromWarehouseId, int $toWarehouseId, int $nomenclatureId, float $quantity, ?string $batchNumber = null): MaterialsMovement
    {
        return DB::transaction(function () use ($fromWarehouseId, $toWarehouseId, $nomenclatureId, $quantity, $batchNumber) {
            $this->ensureBalance($fromWarehouseId, $nomenclatureId, $batchNumber, $quantity);
            $movement = MaterialsMovement::create([
                'type' => 'transfer',
                'warehouse_id' => $fromWarehouseId,
                'nomenclature_id' => $nomenclatureId,
                'batch_number' => $batchNumber,
                'quantity' => -$quantity,
                'to_warehouse_id' => $toWarehouseId,
                'user_id' => auth()->id(),
            ]);
            $this->updateBalance($fromWarehouseId, $nomenclatureId, $batchNumber, -$quantity);
            $this->updateBalance($toWarehouseId, $nomenclatureId, $batchNumber, $quantity);
            return $movement;
        });
    }

    public function shipment(int $warehouseId, int $nomenclatureId, float $quantity, ?string $batchNumber = null, ?string $documentRef = null): MaterialsMovement
    {
        return DB::transaction(function () use ($warehouseId, $nomenclatureId, $quantity, $batchNumber, $documentRef) {
            $this->ensureBalance($warehouseId, $nomenclatureId, $batchNumber, $quantity);
            $movement = MaterialsMovement::create([
                'type' => 'shipment',
                'warehouse_id' => $warehouseId,
                'nomenclature_id' => $nomenclatureId,
                'batch_number' => $batchNumber,
                'quantity' => -$quantity,
                'user_id' => auth()->id(),
                'document_ref' => $documentRef,
            ]);
            $this->updateBalance($warehouseId, $nomenclatureId, $batchNumber, -$quantity);
            return $movement;
        });
    }

    protected function updateBalance(int $warehouseId, int $nomenclatureId, ?string $batchNumber, float $delta): void
    {
        $batchNumber = $batchNumber ?? '';
        $balance = WarehouseBalance::firstOrCreate(
            [
                'warehouse_id' => $warehouseId,
                'nomenclature_id' => $nomenclatureId,
                'batch_number' => $batchNumber,
            ],
            ['quantity' => 0]
        );
        $balance->increment('quantity', $delta);
        if ($balance->quantity <= 0) {
            $balance->delete();
        }
    }

    protected function ensureBalance(int $warehouseId, int $nomenclatureId, ?string $batchNumber, float $required): void
    {
        $batchNumber = $batchNumber ?? '';
        $balance = WarehouseBalance::where('warehouse_id', $warehouseId)
            ->where('nomenclature_id', $nomenclatureId)
            ->where('batch_number', $batchNumber)
            ->first();
        if (!$balance || $balance->quantity < $required) {
            throw new \InvalidArgumentException('Недостаточно остатка на складе.');
        }
    }
}
