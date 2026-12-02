<?php

namespace App\Http\Controllers;

use App\Models\Performance;
use App\Models\Genre;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    // Show all performances and allow searching by title
    public function index(Request $request)
    {
        $query = Performance::with('genre');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $performances = $query->orderBy('title')
            ->paginate(10)
            ->withQueryString();

        return view('performances.index', compact('performances'));
    }

    // Show the form for adding a performance
    public function create()
    {
        $genres = Genre::orderBy('name')->get();

        return view('performances.create', compact('genres'));
    }

    // Save a new performance
    public function store(Request $request)
    {
        $validated = $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'title' => 'required|string|max:255',
            'makers' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_minutes' => 'required|integer|min:10',
            'minimum_age' => 'nullable|integer|min:0',
            'ticket_price' => 'required|numeric|min:0',
        ]);

        $validated['ticket_price_cents'] =
            (int) round($validated['ticket_price'] * 100);

        unset($validated['ticket_price']);

        $performance = Performance::create($validated);

        return redirect()
            ->route('performances.show', $performance)
            ->with('success', 'Voorstelling is toegevoegd!');
    }

    // Show one performance
    public function show(Performance $performance)
    {
        $performance->load([
            'genre',
            'showDates' => function ($query) {
                $query->orderByRaw(
                    'CASE WHEN date >= ? THEN 0 ELSE 1 END',
                    [now()->toDateString()]
                )->orderBy('date')->orderBy('start_time');
            }
        ]);

        return view('performances.show', compact('performance'));
    }

    // Show the edit form
    public function edit(Performance $performance)
    {
        $genres = Genre::orderBy('name')->get();

        return view('performances.edit', compact('performance', 'genres'));
    }

    // Save changes
    public function update(Request $request, Performance $performance)
    {
        $validated = $request->validate([
            'genre_id' => 'required|exists:genres,id',
            'title' => 'required|string|max:255',
            'makers' => 'required|string|max:255',
            'description' => 'required|string',
            'duration_minutes' => 'required|integer|min:10',
            'minimum_age' => 'nullable|integer|min:0',
            'ticket_price' => 'required|numeric|min:0',
        ]);

        $validated['ticket_price_cents'] =
            (int) round($validated['ticket_price'] * 100);

        unset($validated['ticket_price']);

        $performance->update($validated);

        return redirect()
            ->route('performances.show', $performance)
            ->with('success', 'Voorstelling is aangepast!');
    }

    // Delete a performance
    public function destroy(Performance $performance)
    {
        $performance->delete();

        return redirect()
            ->route('performances.index')
            ->with('success', 'Voorstelling is verwijderd!');
    }
}