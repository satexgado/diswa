<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Personne;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

use Auth;


class UserController extends Controller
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
            $q= "%" .$request->q . "%";
            
            $data['rows'] = User::with('personne')->whereHas('personne', function ($query) use ($q)  {
                $query->where('nom','like',$q)->orWhere('prenom', 'like',$q)->orWhere('email', 'like',$q)
                ->orWhere(\DB::raw('concat(nom," ",prenom)') , 'LIKE' , $q)->orWhere(\DB::raw('concat(prenom," ",nom)') , 'LIKE' , $q);
            });

            if(Auth::user()->checkRoles(['Super administrateur']))
            {
                $data['rows'] = $data['rows']->whereHas('roles', function ($query){
                    $query->where('name','!=','Super administrateur');
                });
            } else {
                $data['rows'] = $data['rows']->whereHas('roles', function ($query){
                    $query->where('name','!=','Super administrateur')->orWhere('name','!=','Administrateur');
                });
            }

            $data['rows'] = $data['rows']->orderBy('id','DESC')->paginate($items);
        }else{
            $data['rows'] = User::with('personne');

            if(Auth::user()->checkRoles(['Super administrateur']))
            {
                $data['rows'] = $data['rows']->whereHas('roles', function ($query){
                    $query->where('name','!=','Super administrateur');
                });
            } else {
                $data['rows'] = $data['rows']->whereHas('roles', function ($query){
                    $query->where('name','!=','Super administrateur')->orWhere('name','!=','Administrateur');
                });
            }

            $data['rows'] = $data['rows']->paginate($items);
        }

        // load the view and pass the users
        return view('users.index',['data' => $data]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(Auth::user()->checkRoles(['Super administrateur']))
        {
            $type = Role::where('name','!=','Super administrateur')->pluck('name','name');
        } else {
            $type = Role::where('name','!=','Super administrateur')->orWhere('name','!=','Administrateur')->pluck('name','name');
        }
        return view('users.create',['type' => $type]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $path_logo = null;
        
        if($request->hasFile('photo'))
        {
            $path_logo = $request->file('photo')->store('img/'.date('Y').'/'.date('F'));
        }
        
        $user = User::create([
            'name' => $path_logo,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $role = Role::where('name', $request->role)->first();
        $user->roles()->attach($role);

        Personne::create([
            'user_id' => $user->id,
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'adresse' => $request->adresse,
            'telephone' => $request->telephone,
            'email' => $request->email,
        ]);
    
        return redirect()->route('agents.show', ['id' => $user->id]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        // get  the user
        $agents = User::with('personne')->findOrFail($id);
        
        if($agents->checkRoles(['Super administrateur']))
        {
            return redirect()->route('agents.index');
        }

        if($agents->checkRoles(['Administrateur']) && !Auth::user()->checkRoles(['Super administrateur']))
        {
            return redirect()->route('agents.index');
        }

        // load the view and pass the user
        return view('users.show',['agents' => $agents]);;
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        // get  the user
        $agents = User::with('personne')->findOrFail($id);

        if($agents->checkRoles(['Super administrateur']))
        {
            return redirect()->route('agents.index');
        }

        if($agents->checkRoles(['Administrateur']) && !Auth::user()->checkRoles(['Super administrateur']))
        {
            return redirect()->route('agents.index');
        }

        if(Auth::user()->checkRoles(['Super administrateur']) )
        {
            $type = Role::where('name','!=','Super administrateur')->pluck('name','name');
        } else  {
            $type = Role::where('name','!=','Super administrateur')->orWhere('name','!=','Administrateur')->pluck('name','name');
        }

        // load the view and pass the user
        return view('users.edit',['agents' => $agents,'type' => $type]);;
    }

    public function editPassword($id)
    {
        // get  the user
        $agents = User::with('personne')->findOrFail($id);

        if($agents->checkRoles(['Super administrateur']))
        {
            return redirect()->route('agents.index');
        }

        if($agents->checkRoles(['Administrateur']) && !Auth::user()->checkRoles(['Super administrateur']))
        {
            return redirect()->route('agents.index');
        }

        // load the view and pass the user
        return view('users.password',['agents' => $agents]);;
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
        $item = User::with('personne')->findOrFail($id);

        //dd($request);
        if( $item->checkRoles(['Super administrateur']) && $item->id != Auth::id())
        {
            return redirect()->route('agents.index');
        }

        if( $item->checkRoles(['Administrateur']) && ($item->id != Auth::id() || !Auth::user()->checkRoles(['Super administrateur'])))
        {
            return redirect()->route('agents.index');
        }

        $path_logo = null;
            
        $item->personne->fill([
            'nom' => $request->nom,
            'prenom' => $request->prenom,
            'adresse' => $request->adresse,
            'telephone' => $request->telephone,
            'email' => $request->email,
        ])->save();

        if($request->hasFile('photo'))
        {
            $path_logo = $request->file('photo')->store('img/'.date('Y').'/'.date('F'));
            $item->name = $path_logo;
        }
        
        $item->save();

        if($item->id == Auth::id())
        {
            return back()->withSuccess('Modification effectuer');
        }
    
        return redirect()->route('agents.show', ['id' => $item->id]);
    }

    public function updatePass(Request $request, $id)
    {
        $item = User::with('personne')->findOrFail($id);

        //dd($request);
        if( $item->checkRoles(['Super administrateur']) && $item->id != Auth::id())
        {
            return redirect()->route('agents.index');
        }

        if( $item->checkRoles(['Administrateur']) && ($item->id != Auth::id() || !Auth::user()->checkRoles(['Super administrateur'])))
        {
            return redirect()->route('agents.index');
        }

        if($request->old_password && !Hash::check($request->old_password, Auth::user()->password))
        {
            return back()->withErrors('Mot de pass incorrect');
        }
            
        $item->fill([
            'password' => Hash::make($request->password),
        ])->save();

        

        if($item->id == Auth::id())
        {
            return back()->withSuccess('Modification effectuer');
        }
    
        return redirect()->route('agents.show', ['id' => $item->id]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $item = User::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('agents.index');
    }
}
