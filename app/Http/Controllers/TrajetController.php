<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trajet;

use Auth;

class TrajetController extends Controller
{
     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // get all the trajets
        $trajets = Trajet::all();

        // load the view and pass the trajets
        return view('trajets.index',['trajets' => $trajets]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('trajets.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'place' => 'required',
            'type' => 'required',
            'depart' => 'required',
            'arrivee' => 'required',
            'prix' => 'required',
            'date' => 'required',
        ]);
            
        $trajet = Trajet::create([
            'user' => Auth::id(),
            'place' => $request->place,
            'type' => $request->type,
            'depart' => $request->depart,
            'arrivee' => $request->arrivee,
            'prix' => $request->prix,
            'date' => $request->date,
        ]);
    
        return redirect()->route('trajets.show', ['id' => $trajet->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // get  the trajet
        $trajets = Trajet::findOrFail($id);

        // load the view and pass the trajet
        return view('trajets.show',['trajets' => $trajets]);;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // get  the trajet
        $trajets = Trajet::findOrFail($id);

        // load the view and pass the trajet
        return view('trajets.edit',['trajets' => $trajets]);;
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $item = Trajet::findOrFail($id);

        $this->validate($request, [
            'place' => 'required',
            'type' => 'required',
            'depart' => 'required',
            'arrivee' => 'required',
            'prix' => 'required',
            'date' => 'required',
        ]);
            
        $item->fill([
            'user' => Auth::id(),
            'place' => $request->place,
            'type' => $request->type,
            'depart' => $request->depart,
            'arrivee' => $request->arrivee,
            'prix' => $request->prix,
            'date' => $request->date,
        ])->save();

        return redirect()->route('trajets.show', ['id' => $item->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Trajet::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('trajets.index');
    }

}
