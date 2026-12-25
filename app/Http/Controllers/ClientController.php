<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;
use App\Models\Personne;
use App\Models\LogActivity;

use Auth;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $page = $request->has('page')? $request->page : 1;
        $items = $request->has('rows')? $request->rows : 10;
        $data=[];
        $data['page']=$page;
        $data['items']=$items;

        if($request->has('q')){
            $q= "%". strtoupper($request->q) . "%";
            
            $data['rows'] = Client::with('personne')->whereHas('personne', function ($query) use ($q)  {
                $query->where(\DB::raw('upper(nom)'),'like',$q)->orWhere(\DB::raw('upper(prenom)'),'like',$q)
                ->orWhere(\DB::raw('upper(email)','like',$q)->orWhere(\DB::raw('upper(concat(nom," ",prenom))') , 'LIKE' , $q)
                ->orWhere(\DB::raw('upper(concat(prenom," ",nom))') , 'LIKE' , $q);
            })->orderBy('id','DESC')->paginate($items);
        }else{
            $data['rows'] = Client::with('personne')->orderBy('id','DESC')->paginate($items);
        }
        
        // load the view and pass the clients
        return view('clients.index',['data' => $data]);
    }

    public function search(Request $request)
    {
        $q= "%". strtoupper($request->q) . "%";
        
        $item = Client::where('code', 'like',$q)->with('personne')->orWhereHas('personne', function ($query) use ($q)  {
            $query->where(\DB::raw('upper(nom)'),'like',$q)->orWhere(\DB::raw('upper(prenom)'),'like',$q)
            ->orWhere(\DB::raw('upper(email)','like',$q);
        })->get();
        $count = Client::where('code', 'like',$q)->orWhereHas('personne', function ($query) use ($q)  {
            $query->where(\DB::raw('upper(nom)'),'like',$q)->orWhere(\DB::raw('upper(prenom)'),'like',$q)
            ->orWhere(\DB::raw('upper(email)','like',$q);
        })->count();
        return response()
        ->json(['items' => $item, 'total_count' => $count]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('clients.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $personne = Personne::create([
            'nom'  => $request->nom,
            'ville' => $request->city,
            'numero_piece' => $request->num_id,
            'prenom' => $request->prenom,
            'type_piece' => $request->type_id,
            'adresse' => $request->adresse,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'age' => $request->age
        ]);
        
        $client = Client::create([
            'personne_id' => $personne->id,
            'code' => $this->FormatCodeClient(uniqid('dsw'))
        ]);

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => "creation d'un nouveau client ".$personne->nom." ".$personne->prenom." (".$client->code.")",
            'objet_type' => 'clients',
            'objet_id' => $client->id
        ]);

        if($request->link)
        {
            return redirect()->route($request->link.'.create', ['client' => $client->code]);
        }
    
        return redirect()->route('clients.show', ['id' => $client->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // get  the client
        $clients = Client::with('personne')->findOrFail($id);

        // load the view and pass the client
        return view('clients.show',['clients' => $clients]);;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // get  the client
        $clients = Client::with('personne')->findOrFail($id);

        // load the view and pass the client
        return view('clients.edit',['clients' => $clients]);;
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
        $item = Client::with('personne')->findOrFail($id);
            
        $item->personne->fill([
            'nom'  => $request->nom,
            'ville' => $request->city,
            'numero_piece' => $request->num_id,
            'prenom' => $request->prenom,
            'type_piece' => $request->type_id,
            'adresse' => $request->adresse,
            'telephone' => $request->telephone,
            'email' => $request->email,
            'age' => $request->age
        ]);

        $changes = $item->personne->getDirty();
        
        $description= "modification des informations du client ".$item->personne->nom." ".$item->personne->prenom." (".$item->code.")";
       
        foreach ($changes as $key => $value)
        {
            $description.= '</br>'.$key.': '.$item->personne->getOriginal($key).' => '.$value;
        }

        $item->save();

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'objet_type' => 'clients',
            'objet_id' => $item->id
        ]);
    
        return redirect()->route('clients.show', ['id' => $item->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Client::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('clients.index');
    }

    public function FormatCodeClient($cc)
    {
        //uniqid('DSW')
        // Clean out extra data that might be in the cc
        $cc = str_replace(array('-',' '),'',$cc);
        // Get the CC Length
        $cc_length = strlen($cc);
        // Initialize the new code client to contian the last four digits
        $newCodeClient = substr($cc,-4);
        // Walk backwards through the code client number and add a dash after every fourth digit
        for($i=$cc_length-5;$i>=0;$i--){
            // If on the fourth character add a dash
            if((($i+1)-$cc_length)%4 == 0){
                $newCodeClient = '-'.$newCodeClient;
            }
            // Add the current character to the new code client
            $newCodeClient = $cc[$i].$newCodeClient;
        }
        // Return the formatted code client number
        return $newCodeClient;
    }

    public function journal(Request $request, $id)
    {

        $page = $request->has('page')? $request->page : 1;
        $items = $request->has('rows')? $request->rows : 10;
        $data=[];
        $data['clients'] = Client::with('personne')->findOrFail($id);
        $data['page']=$page;
        $data['items']=$items;

        $jour = $request->has('jour')?$request->jour:'%';
        $mois = $request->has('mois')?$request->mois:'%';
        $annee = $request->has('annee')?$request->annee:'%';

        $data['mois'] = array(
            '%' => 'Mois',
            '1' => 'Janvier',
            '2' => 'Fevrier',
            '3' => 'Mars',
            '4' => 'Avril',
            '5' => 'Mai',
            '6' => 'Juin',
            '7' => 'Juiller',
            '8' => 'Aout',
            '9' => 'Septembre',
            '10' => 'Octobre',
            '11' => 'Novembre',
            '12' => 'Decembre'
        );

        $data['rows'] = LogActivity::with(['user','user.personne','user.roles'])->where('objet_type','clients')->where('objet_id',$id)->orderBy('id','DESC')
            ->whereDay('created_at','LIKE',$jour)
            ->whereMonth('created_at','LIKE',$mois)
            ->whereYear('created_at','LIKE',$annee)
            ->paginate($items);

        // load the view and pass the LogActivitys
        return view('clients.journal',['data' => $data]);
    }
}
