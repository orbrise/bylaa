<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ad;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AdminAdController extends Controller
{
    /**
     * Display a listing of ads.
     */
    public function index(Request $request): Response
    {
        $ads = Ad::query()
            ->with(['user', 'category'])
            ->when($request->search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('admin/Ads/Index', [
            'ads' => $ads,
            'filters' => $request->only(['search', 'status', 'category_id']),
        ]);
    }
}

