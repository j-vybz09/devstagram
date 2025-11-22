@extends('layouts.app')

@section('titulo')
    Crea una nueva publicación
@endsection

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/dropzone@5/dist/min/dropzone.min.css" type="text/css" />
@endpush

@section('contenido')
    <div class=" md:flex md:items-center">
        <div class=" md:w-1/2 px-10">
            <form action="{{route('imagenes.store')}}" method="POST" enctype="multipart/form-data" id="dropzone" class=" dropzone border-dashed border-2 w-full h-96 rounded-lg flex flex-col justify-center items-center">
                @csrf
            </form>
        </div>

        <div class=" md:w-1/2 p-5 bg-white rounded-lg shadow-xl mt-10 md:mt-0">
            <form action="{{ route('posts.store') }}" method="POST" novalidate>
                @csrf
                <div class=" mb-5">
                    <label for="titulo" class="mb-2 block uppercase text-gray-500 font-bold">Titulo</label>
                    <input 
                        class="@error('name') border-red-500 @enderror border p-3 w-full rounded-lg" 
                        id="titulo" 
                        type="text" 
                        name="titulo" 
                        placeholder="Titulo de la Publicación"
                        value="{{old('titulo')}}"
                    />
                    @error('titulo')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class=" mb-5">
                    <label for="descripcion" class="mb-2 block uppercase text-gray-500 font-bold">Descripción</label>
                    <textarea 
                        class="@error('name') border-red-500 @enderror border p-3 w-full rounded-lg" 
                        id="descripcion" 
                        name="descripcion" 
                        placeholder="Descripción de la Publicación"
                    >{{old('descripcion')}}</textarea>
                    @error('descripcion')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <div class=" mb-5">
                    <input name="imagen" type="hidden" value="{{ old('imagen') }}">
                    @error('imagen')
                        <p class=" bg-red-500 text-white my-2 text-center p-2 rounded-lg text-sm">{{ $message }}</p>
                    @enderror
                </div>

                <input class=" bg-sky-600 hover:bg-sky-700 transition-colors cursor-pointer uppercase font-bold w-full text-white rounded-lg p-3" type="submit" value="Crear Publicación">
            </form>
        </div>
    </div>
@endsection

