<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CustomerController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim(strip_tags(
            $request->string('search')->toString()
        ));

        return Inertia::render('customers/index', [
            'customers' => Customer::query()
                ->when($search !== '', function ($query) use ($search) {
                    $query->where(function ($subQuery) use ($search) {
                        $subQuery->where(
                            'customer_name',
                            'like',
                            "%{$search}%"
                        )->orWhere(
                            'contact_number',
                            'like',
                            "%{$search}%"
                        );
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString(),

            'filters' => [
                'search' => $search,
            ],
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('customers/create');
    }

    public function store(
        StoreCustomerRequest $request
    ): RedirectResponse {
        Customer::create($request->validated());

        return to_route('customers.index')
            ->with('success', 'Customer created successfully.');
    }

    public function show(Customer $customer): Response
    {
        $customer = Customer::query()
            ->select([
                'id',
                'customer_name',
                'contact_number',
            ])
            ->with([
                'reservations' => function ($query) {
                    $query->select([
                        'id',
                        'customer_id',
                        'restaurant_table_id',
                        'reservation_time',
                        'party_size',
                        'total_amount',
                        'deposit_paid',
                    ])
                        ->with([
                            'restaurantTable:id,table_number,table_capacity',
                            'reservationItems' => function ($query) {
                                $query->select([
                                    'id',
                                    'reservation_id',
                                    'menu_item_id',
                                    'quantity',
                                ])
                                    ->with([
                                        'menuItem:id,name,price',
                                    ]);
                            },
                        ]);
                },
            ])
            ->findOrFail($customer->id);

        return Inertia::render('customers/show', [
            'customer' => $customer,
        ]);
    }

    public function edit(Customer $customer): Response
    {
        return Inertia::render('customers/edit', [
            'customer' => $customer,
        ]);
    }

    public function update(
        UpdateCustomerRequest $request,
        Customer $customer
    ): RedirectResponse {
        $customer->update($request->validated());

        return to_route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $customer = Customer::findOrFail($id);

        if ($customer->reservations()->exists()) {
            return back()->with(
                'error',
                'Cannot delete customer with existing reservations.'
            );
        }

        $customer->delete();

        return to_route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}
