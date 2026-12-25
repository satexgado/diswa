<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transport;
use App\Models\Client;
use App\Models\Personne;
use App\Models\MailingList;
use App\Models\LogActivity;
use Carbon\Carbon;

use Auth;
use Illuminate\Support\Facades\Storage;

class TransportController extends Controller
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

        if(!$request->client&&!$request->type)
        {
            $data['rows'] = Transport::withTrashed()->with(['client','client.personne'])
            ->whereDay('date','LIKE',$jour)
            ->whereMonth('date','LIKE',$mois)
            ->whereYear('date','LIKE',$annee)
            ->orderBy('id','DESC')->paginate($items); 
        }else
        {
            if($request->client)
            {
                $data['client'] = Client::findOrFail($request->client);
                $query = $data['client']->transports()->with(['client','client.personne'])
                ->whereDay('date','LIKE',$jour)
                ->whereMonth('date','LIKE',$mois)
                ->whereYear('date','LIKE',$annee);
            }
            else
            {
                $query = Transport::with(['client','client.personne'])
                ->whereDay('date','LIKE',$jour)
                ->whereMonth('date','LIKE',$mois)
                ->whereYear('date','LIKE',$annee);
            }

            if($request->type)
            { 
                switch($request->type)
                {
                    case 'annuler':
                    $data['rows'] = $query->onlyTrashed()->orderBy('id','DESC')->paginate($items);
                    break;
                    case 'confirmer':
                    $data['rows'] = $query->where('confirmer',1)->orderBy('id','DESC')->paginate($items);
                    break;
                    case 'attente':
                    $data['rows'] = $query->where('confirmer',0)->orderBy('id','DESC')->paginate($items);
                    break;
                    default:
                        $data['rows'] = $query->withTrashed()->orderBy('id','DESC')->paginate($items);
                    break;
                }
            } else
            {
                $data['rows'] = $query->withTrashed()->orderBy('id','DESC')->paginate($items);
            }
        }
        $parameters = request( )->input( );
        $parameters['page'] = 1;
        $parameters['type'] = 'tous';
        $data['tous']  = $parameters;
        
        $parameters['type'] = 'confirmer';
        $data['confirmer']  = $parameters;
        $parameters['type'] = 'annuler';
        $data['annuler']  = $parameters;
        $parameters['type'] = 'attente';
        $data['attente']  = $parameters;
       // load the view and pass the transports
        return view('transports.index',['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $client = null;

        if($request->client)
        {
            $client = Client::with('personne')->where('code', $request->client)->first();
        }

        if(Storage::disk('public')->exists('lieu.json'))
        {
            $data = json_decode(Storage::get('lieu.json'),true);
        }
        else{
            $data = [] ;

            $data['depart'] = array(
                'Dakar' => 'Dakar'
            );

            $data['arrivee'] = array(
                'Aéroport Blaise Diagne' => 'Aéroport Blaise Diagne',
                'Mbour' => 'Mbour',
                'Thies' => 'Thiès',
            );

            $data['region'] = array(
                'Dakar' => 'Dakar',
                'St Louis' => 'St Louis',
                'Thiès' => 'Thiès',
                'Tombacounda' => 'Tombacounda',
                'Matam' => 'Matam',
                'Louga' => 'Louga',
            );  
        }
        
        return view('transports.create', ['client' => $client,'data' => $data]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $client = Client::findOrFail($request->code);
        
        if (!$client) {
            return response()->json([
                'result' => 'error',
                'msg' => "<strong>Note:</strong> ce code client n'existe pas!"
            ]);  
        }

        /*$this->validate($request, [
            'place' => 'required',
            'type' => 'required',
            'depart' => 'required',
            'arrivee' => 'required',
            'date' => 'required',
        ]);*/
            
        $transport = Transport::create([
            'user_id' => Auth::id(),
            'place' => $request->place,
            'type' => $request->type,
            'depart' => $request->depart,
            'arrivee' => $request->arrivee,
            'date' => Carbon::createFromFormat('d/m/Y H:00', $request->date),
            'client_id' => $client->id,
            'prix' => $request->prix,
            'confirmer' => 0
        ]);

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => "creation d'un nouveau transport ",
            'objet_type' => 'transports',
            'objet_id' => $transport->id
        ]);
    
        return redirect()->route('transports.show', ['id' => $transport->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // get  the transport
        $transports = Transport::withTrashed()->with(['client','client.personne'])->findOrFail($id);

        // load the view and pass the transport
        return view('transports.show',['transports' => $transports]);;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // get  the transport
        $transports = Transport::withTrashed()->with(['client','client.personne'])->findOrFail($id);

        if(Storage::disk('public')->exists('lieu.json'))
        {
            $data = json_decode(Storage::get('lieu.json'),true);
        }
        else{
            $data = [] ;

            $data['depart'] = array(
                'Dakar' => 'Dakar'
            );

            $data['arrivee'] = array(
                'Aéroport Blaise Diagne' => 'Aéroport Blaise Diagne',
                'Mbour' => 'Mbour',
                'Thies' => 'Thiès',
            );

            $data['region'] = array(
                'Dakar' => 'Dakar',
                'St Louis' => 'St Louis',
                'Thiès' => 'Thiès',
                'Tombacounda' => 'Tombacounda',
                'Matam' => 'Matam',
                'Louga' => 'Louga',
            );  
        }
        // load the view and pass the transport
        return view('transports.edit',['transports' => $transports,'data' => $data]);;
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
        $item = Transport::withTrashed()->findOrFail($id);
          
        $client = Client::findOrFail($request->code);
        
        if (!$client) {
            return response()->json([
                'result' => 'error',
                'msg' => "<strong>Note:</strong> ce code client n'existe pas!"
            ]);  
        }
        
        $item->fill([
            'place' => $request->place,
            'type' => $request->type,
            'depart' => $request->depart,
            'arrivee' => $request->arrivee,
            'date' => Carbon::createFromFormat('d/m/Y H:00', $request->date),
            'client_id' => $client->id,
            'prix' => $request->prix
           //'confirmer' => 0
        ]);

        $changes = $item->getDirty();
        
        $description= "modification des informations du transport ";
       
        foreach ($changes as $key => $value)
        {
            if($key != 'client_id')
            {
                $description.= '</br>'.$key.': '.$item->getOriginal($key).' => '.$value;
            }
        }

        $item->save();

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'objet_type' => 'transports',
            'objet_id' => $item->id
        ]);

        return redirect()->route('transports.show', ['id' => $item->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = Transport::findOrFail($id);

        $log = LogActivity::create([
                'user_id' => Auth::id(),
                'description' => 'Annulation du transport',
                'objet_type' => 'transports',
                'objet_id' => $item->id
            ]);

        $item->delete();

        
    
        return back();
    }

    public function reservation(Request $request)
    { 
        if($request->deja_2_client == 'oui')
        {
            $client = Client::where(\DB::raw('upper(code)'), $request->code_name)
            ->whereHas('personne', function ($query) use ($q)  {
                $query->where(\DB::raw('upper(email)'),'like',$q);
            })->first();
            if (!$client) {
                return response()->json([
                    'result' => 'error',
                    'msg' => "<strong>Note:</strong> ce code client n'existe pas!"
                ]);  
            }
        }
        else
        {
            $personne = Personne::create([
                'nom'  => $request->first_name,
                'ville' => $request->city,
                'numero_piece' => $request->num_id,
                'prenom' => $request->last_name,
                'type_piece' => $request->type_id,
                'adresse' => $request->address,
                'telephone' => $request->phone_number,
                'email' => $request->email_address,
                'age' => $request->age
            ]);
            
            $client = Client::create([
                'personne_id' => $personne->id,
		        'code' => $this->FormatCodeClient(uniqid('dsw'))
            ]);

            if($request->newsletter)
            {
                MailingList::create([
                    'email' => $request->email_address, 
                ]);
            }
        }

       /* $this->validate($request, [
            'nombre-location' => 'required',
            'type-location' => 'required',
            'pickup-2-location' => 'required',
            'dropoff-2-location' => 'required',
            'pick-up-2' => 'required',
        ]);
          */  
        $transport = Transport::create([
            'place' => $request->nombre_location,
            'type' => $request->type_location,
            'depart' => $request->pickup_2_location,
            'arrivee' => $request->dropoff_2_location,
            'date' => Carbon::parse($request->pick_up_2),
            'client_id' => $client->id,
            'confirmer' => 0,
            'prix' => $request->prix_transport
        ]);

        return response()->json([
            'result' => 'success',
            'msg' => "<strong>Note:</strong> Votre  code client <strong>".$client->code."</strong>. veuillez consulter vos mails!"
        ]);  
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

    public function confirmer(Request $request)
    {
        $item = Transport::withTrashed()->findOrFail($request->id);
        
        $item->fill([
            'confirmer' => $request->confirmation,
        ]);        

        if($request->confirmation)
        {
            $description = "Confirmation du transport";
        }
        else{
            $description = "Mise en attente du transport";
        }
                

        $item->save();
        $item->restore();

        $log = LogActivity::create([
            'user_id' => Auth::id(),
            'description' => $description,
            'objet_type' => 'transports',
            'objet_id' => $item->id
        ]);

        return back();
        
    }

    public function journal(Request $request, $id)
    {

        $page = $request->has('page')? $request->page : 1;
        $items = $request->has('rows')? $request->rows : 10;
        $data=[];
        $data['transports'] = Transport::withTrashed()->with(['client','client.personne'])->findOrFail($id);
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

        $data['rows'] = LogActivity::with(['user','user.personne','user.roles'])->where('objet_type','transports')->where('objet_id',$id)->orderBy('id','DESC')
            ->whereDay('created_at','LIKE',$jour)
            ->whereMonth('created_at','LIKE',$mois)
            ->whereYear('created_at','LIKE',$annee)
            ->paginate($items);

        // load the view and pass the LogActivitys
        return view('transports.journal',['data' => $data]);
    }
}
