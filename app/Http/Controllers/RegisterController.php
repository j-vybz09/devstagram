<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;

class RegisterController extends Controller
{
    public function index() {
        return view('auth.register');
    }

    public function store(Request $request){
        //Leemos los datos
        // dd($request);
        // dd($request->get('username'));

        //Modificamos el Request
        $request->request->add(['username' => Str::slug($request->username)]);

        //Validacion
        $request->validate([
            'name' => 'required|max:30',
            'username' => 'required|unique:users|min:3|max:20',
            'email' => 'required|unique:users|email|max:60',
            'password' => 'required|confirmed|min:6'
        ]);

        //Con esto registramos lo que se hizo en el formulario
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        //Autenticar un usuario
        // auth()->attempt([
        //     'email' => $request->email,
        //     'password' => $request->password,
        // ]);
        //Otra forma de autenticar
        // auth()->attempt($request->only('email', 'password'));//helper
        Auth::attempt($request->only('email', 'password'));//Facade

        //Redireccionar al usuario
        return redirect()->route('posts.index', auth()->user()->username);

    }

}
