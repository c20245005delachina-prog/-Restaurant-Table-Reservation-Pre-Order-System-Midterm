<?php

namespace App\Services;

use App\Models\MenuItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class MenuItemService
{
    private function sanitizeText(?string $value): string
    {
        $value = strip_tags($value ?? '');
        $value = trim($value);

        return preg_replace('/\s+/', ' ', $value) ?? '';
    }

    private function sanitizePrice(mixed $value): string
    {
        if (
            (! is_string($value) && ! is_int($value) && ! is_float($value)) ||
            ! preg_match('/^\d+(\.\d{1,2})?$/', (string) $value) ||
            ! is_finite((float) $value)
        ) {
            throw ValidationException::withMessages([
                'price' => 'The price must contain numbers only and have up to two decimal places.',
            ]);
        }

        return number_format((float) $value, 2, '.', '');
    }

    private function sanitizeMenuItemData(array $data): array
    {
        $name = $this->sanitizeText($data['name'] ?? '');
        $category = $this->sanitizeText($data['category'] ?? '');

        if ($name === '') {
            throw ValidationException::withMessages([
                'name' => 'The menu item name is required.',
            ]);
        }

        if ($category === '') {
            throw ValidationException::withMessages([
                'category' => 'The menu item category is required.',
            ]);
        }

        return [
            'name' => $name,
            'category' => $category,
            'price' => $this->sanitizePrice($data['price'] ?? null),
        ];
    }

    // READ: Search and paginate menu items
    public function paginate(
        ?string $search = null,
        int $perPage = 10
    ): LengthAwarePaginator {
        $search = $search !== null
            ? $this->sanitizeText($search)
            : null;

        return MenuItem::query()
            ->when($search !== null && $search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('price', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    // READ: Find individual menu item
    public function findMenuItem(int $id): MenuItem
    {
        return MenuItem::findOrFail($id);
    }

    // CREATE: Save new menu item
    public function createMenuItem(array $data): MenuItem
    {
        $cleanData = $this->sanitizeMenuItemData($data);

        return DB::transaction(function () use ($cleanData) {
            return MenuItem::create($cleanData);
        });
    }

    // UPDATE: Modify existing menu item
    public function updateMenuItem(
        array $data,
        int $id
    ): MenuItem {
        $cleanData = $this->sanitizeMenuItemData($data);

        return DB::transaction(function () use ($cleanData, $id) {
            $menuItem = MenuItem::findOrFail($id);

            $menuItem->update($cleanData);

            return $menuItem->refresh();
        });
    }

    // DELETE: Remove menu item
    public function deleteMenuItem(int $id): void
    {
        DB::transaction(function () use ($id) {
            $menuItem = MenuItem::findOrFail($id);

            if ($menuItem->reservationItems()->exists()) {
                throw ValidationException::withMessages([
                    'menuItem' => 'This menu item cannot be deleted because it is used in existing reservations.',
                ]);
            }

            $menuItem->delete();
        });
    }
}
