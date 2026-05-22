<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Http\Requests\UpdateEventRequest;
use GuzzleHttp\Psr7\Request;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request as FacadesRequest;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function allEvents()
    {
        $events = DB::table('events')
        ->join('categories', 'events.kategoria_id','=', 'categories.id')
        ->select(
            'events.id as esemeny_id',
            'events.esemeny_nev as esemeny_nev',
            'events.kategoria_id as kategoria_id',
            'categories.kategoria_nev as kategoria_nev',
            'events.leiras as leiras',
            'events.datum as datum',
            'events.resztvevok as resztvevok',
            'events.ar as ar',
            'events.kepUrl as kepUrl'
        )
        ->groupBy(
            'events.id',
            'events.esemeny_nev', 
            'events.kategoria_id',
            'categories.kategoria_nev',
            'events.leiras',
            'events.datum',
            'events.resztvevok',
            'events.ar',
            'events.kepUrl')
        ->get();
        return $events;
    }

    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEventRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCategoryRequest $request, $id)
    {
        $request->validate([
            'resztvevok' => 'required|integer'
        ]);

        $event = Event::findOrFail($id);
        $event->update(['resztvevok' => $request->resztvevok]);

        return response()->json(['message' => 'Frissítve']);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $event = Event::find($id);
        if (!$event){
            return response()->json([
                'message' => 'Nincs ilyen esemény.'
            ], 404);
        }
    }
}
