@extends('layouts.app')

@section('titulo')
    Editar Perfil: {{ auth()->user()->username }}
@endsection

@section('contenido')
    <div class="flex md:justify-center">
        <div class="md:w-1/2 bg-white shadow p-6">
            <form action="{{ route('perfil.store') }}" class="mt-10 md:mt-0" method="POST" enctype="multipart/form-data">
                @csrf
                <div class=" mb-5">
                    <label for="username" class="mb-2 block uppercase text-gray-500 font-bold">Username</label>
                    <input 
                        class="@error('username') border-red-500 @enderror border p-3 w-full rounded-lg" 
                        id="username" 
                        type="text" 
                        name="username" 
                        placeholder="Tu Nombre de Usuario"
                        value="{{ auth()->user()->username }}"
                    />
                    @error('username')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class=" mb-5">
                    <label for="imagen" class="mb-2 block uppercase text-gray-500 font-bold">Imagen Perfil</label>
                    <input 
                        class="border p-3 w-full rounded-lg" 
                        id="imagen" 
                        type="file" 
                        name="imagen"
                        value=""
                        accept=".jpg, .jpeg, .png"
                    />
                </div>

                <input class="bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full text-white rounded-lg p-3" type="submit" value="Guardar Cambios">
            </form>
        </div>
    </div>
@endsection

