<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Models\MenuItem;
use App\Services\MenuItemService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MenuItemController extends Controller
{
    public function __construct(
        protected MenuItemService $menuItemService
    ) {}

    // READ: Display all menu items
    public function index(Request $request): Response
    {
        $search = $request->query('search');

        return Inertia::render('menu-items/index', [
            'menuItems' => $this->menuItemService->paginate($search, 10),
            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    // CREATE: Display creation form
    public function create(): Response
    {
        return Inertia::render('menu-items/create');
    }

    // CREATE: Save new menu item
    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $this->menuItemService->createMenuItem($request->validated());

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item created successfully.');
    }

    // READ: Display individual menu item
    public function show(MenuItem $menuItem): Response
    {
        return Inertia::render('menu-items/show', [
            'menuItem' => $this->menuItemService
                ->findMenuItem($menuItem->id),
        ]);
    }

    // UPDATE: Display editing form
    public function edit(MenuItem $menuItem): Response
    {
        return Inertia::render('menu-items/edit', [
            'menuItem' => $menuItem,
        ]);
    }

    // UPDATE: Save changes
    public function update(
        UpdateMenuItemRequest $request,
        MenuItem $menuItem
    ): RedirectResponse {
        $this->menuItemService->updateMenuItem(
            $request->validated(),
            $menuItem->id
        );

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item updated successfully.');
    }

    // DELETE: Remove menu item
    public function destroy(MenuItem $menuItem): RedirectResponse
    {
        $this->menuItemService->deleteMenuItem($menuItem->id);

        return redirect()->route('menu-items.index')
            ->with('success', 'Menu item deleted successfully.');
    }
}
