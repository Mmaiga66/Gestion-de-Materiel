<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Auth\Events\Validated;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    
    public function index()
    {
        $utilsateur = Auth::User();
        // $user = User::all();
        $user = User::paginate(10);
        // $user = User::paginate(10);
        return view('partials.user', compact('user', 'utilsateur'));
    }

    public function create()
    {
        $utilsateur = Auth::User();
        $user = Auth::User();
        $rol = Role::all();
        return view('partials.user_ajout', compact('rol', 'user', 'utilsateur'));
    }

    public function store(Request $request)
    {

        $messages = [
            'email.email' => 'L’adresse email doit être valide (ex: exemple@gmail.com).',
            'email.dns' => 'Le domaine de l’email est invalide ou n’existe pas.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'email.required' => 'L’email est obligatoire.',
            'name.required' => 'Le nom est obligatoire.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.confirmed' => 'Les mots de passe ne correspondent pas.',
            'password.min' => 'Le mot de passe doit faire au moins 6 caractères.',
        ];

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'password' => 'required|confirmed|min:6',
            'Num'=>'nullable',
            'Service'=>'nullable',
            'genre'=>'nullable',
            'matricule'=>'nullable|unique:users,matricule',
        ], $messages);
       
         do {
            $nombre = random_int(0, 999999);
            $numero = str_pad($nombre, 6, '0', STR_PAD_LEFT);
            $matricule = 'MAT' . $numero . $request->genre;
        } while (User::where('matricule', $matricule)->exists());
        
       
        $validated['password'] = Hash::make($validated['password']);
        
        $user = User::create([
            'name' =>$request->name,
            'email'=>$request->email,
            'password'=>$request->password,
            'Num'=>$request->Num,
            'Service'=>$request->Service,
            'genre'=>$request->genre,
            'matricule'=>$matricule,
        ]);
       
        $role = Role::find($request->role);
        if ($role) {
            $user->assignRole($role->name);
        }
        return redirect()->route('partials.index')->with('Status', 'Utilisateur ajouter avec succes');
    }




    public function connecter(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required'],
            'password' => ['required'],
        ]);

       
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
           
            if ($user->hasRole('admin|gestionnaire|employer')) {
                return redirect()->route('dashboard');
            }
        }
        return back()->withErrors([
            'email' => 'Email ou mot de passe incorrect.',
        ]);
    } 

    public function show($id)
    {
        $utilsateur = Auth::User();
        $rol = Role::all();
        $user = User::findOrFail($id);
        // $user = User::with('Role')->findOrFail($id);
        return view('partials.edit_user', compact('user', 'rol', 'utilsateur'));
    }


// Modifier mots de passe
    public function passe(Request $request, $id)
    {
        $validated = $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);
        $validated['password'] = Hash::make($validated['password']);
        $user = User::findOrFail($id);
        $user->password = $validated["password"];
        $user->save();
        // dd($validated, $user);
        return redirect('/users')->with('Status', 'Modifier avce succes');
    }


    // Modifier Utilisateur
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email:rfc,dns',
            'Num'=>'nullable',
            'Service'=>'nullable',
            'genre'=>'nullable',
            'matricule'=>'nullable|unique:users,matricule',
            // 'password' => 'required|confirmed|min:6',
        ]);
        

        if ($request->genre !== $user->genre) {
        // Générer un nouveau matricule basé sur le nouveau genre
        do {
            $nombre = random_int(0, 999999);
            $numero = str_pad($nombre, 6, '0', STR_PAD_LEFT);
            $matricule = 'MAT' . $numero . $request->genre;
        } while (User::where('matricule', $matricule)->exists());

        $user->matricule = $matricule;
    }
        // dd($request->all());
        $user->update($request->all());

        if ($request->has('role')) {
            $role = Role::find($request->role);
            if ($role) {
                $user->syncRoles([$role->name]);
            }
        }

         $user->name = $request->name;
        $user->email = $request->email;
        $user->Num = $request->Num;
        $user->Service = $request->Service;
        $user->genre = $request->genre;
        

        $user->Save();
        return redirect('/users')->with('Status', 'Modifier avec succes');
    }

    // Supprimer
    public function destroy(User $user, $id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('partials.index')->with('Status', 'Supprimer avec succes');
    }
}
