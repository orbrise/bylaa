<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminCustomerController extends Controller
{
    /**
     * Display a listing of customers (website users).
     */
    public function index(Request $request): Response
    {
        $customers = User::query()
            ->withCount('ads')
            ->when($request->search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Customers/Index', [
            'customers' => $customers,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * Display the specified customer.
     */
    public function show(User $customer): Response
    {
        $customer->loadCount('ads');
        $ads = $customer->ads()
            ->with('category')
            ->latest()
            ->paginate(10);

        return Inertia::render('admin/Customers/Show', [
            'customer' => $customer,
            'ads' => $ads,
        ]);
    }
}

