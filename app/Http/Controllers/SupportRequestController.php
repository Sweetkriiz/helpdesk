<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\SupportRequest;
use Illuminate\Http\Request;

class SupportRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = SupportRequest::with('category');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $supportRequests = $query->get();

        return view('requests.index', compact('supportRequests'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('requests.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        SupportRequest::create($validated);

        return redirect()
            ->route('requests.index')
            ->with('success', 'Solicitud creada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SupportRequest $supportRequest)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SupportRequest $supportRequest)
    {
        $categories = Category::all();

        return view(
            'requests.edit',
            compact('supportRequest', 'categories')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SupportRequest $supportRequest)
    {
        $validated = $request->validate([
            'title' => 'required',
            'description' => 'required',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:pending,in_progress,resolved',
        ]);

        $supportRequest->update($validated);

        return redirect()
            ->route('requests.index')
            ->with('success', 'Solicitud actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SupportRequest $supportRequest)
    {
        $supportRequest->delete();

        return redirect()
            ->route('requests.index')
            ->with('success', 'Solicitud eliminada correctamente.');
    }
}
