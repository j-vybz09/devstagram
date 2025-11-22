@extends('layouts.app')

@section('titulo')
    Registrate en DevStagram
@endsection

@section('contenido')
    <div class="md:flex md:justify-center md:gap-10 md:items-center">
        <div class="md:w-6/12 p-5">
            <img src="{{ asset('img/registrar.jpg') }}" alt="Imagen registro usuarios">
        </div>

        <div class="md:w-4/12 bg-white p-6 rounded-lg shadow-xl">
            <form action="{{ route('register') }}" method="POST" novalidate>
                @csrf
                <div class=" mb-5">
                    <label for="name" class="mb-2 block uppercase text-gray-500 font-bold">Nombre</label>
                    <input 
                        class="@error('name') border-red-500 @enderror border p-3 w-full rounded-lg" 
                        id="name" 
                        type="text" 
                        name="name" 
                        placeholder="Tu Nombre"
                        value="{{old('name')}}"
                    />
                    @error('name')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div class=" mb-5">
                    <label for="username" class="mb-2 block uppercase text-gray-500 font-bold">Username</label>
                    <input 
                        class="@error('username') border-red-500 @enderror border p-3 w-full rounded-lg"
                        id="username" 
                        type="text" 
                        name="username" 
                        placeholder="Tu Nombre de Usuario"
                        value="{{old('username')}}"
                    />
                    @error('username')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div class=" mb-5">
                    <label for="email" class="mb-2 block uppercase text-gray-500 font-bold">Email</label>
                    <input 
                        class="@error('email') border-red-500 @enderror border p-3 w-full rounded-lg"
                        id="email" 
                        type="email" 
                        name="email" 
                        placeholder="Tu Email de Usuario"
                        value="{{old('email')}}"
                    />
                    @error('email')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div class=" mb-5">
                    <label for="password" class="mb-2 block uppercase text-gray-500 font-bold">Password</label>
                    <input 
                        class="@error('password') border-red-500 @enderror border p-3 w-full rounded-lg"
                        id="password" 
                        type="password" 
                        name="password" 
                        placeholder="Tu Password de Usuario"
                    />
                    @error('password')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>
                <div class=" mb-5">
                    <label for="password_confirmation" class="mb-2 block uppercase text-gray-500 font-bold">Repetir Password</label>
                    <input 
                        class="border p-3 w-full rounded-lg" 
                        id="password_confirmation" 
                        type="password" 
                        name="password_confirmation" 
                        placeholder="Repite Tu Password"
                    />
                </div>

                <input class=" bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full text-white rounded-lg p-3" type="submit" value="Crear Cuenta">
            </form>
        </div>
    </div>
@endsection