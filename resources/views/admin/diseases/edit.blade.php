@extends('layouts.argon')

@section('title', 'Edit Penyakit')

@section('content')
<div class="flex flex-wrap -mx-3">
  <div class="flex-none w-full max-w-full px-3">
    <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">

      <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent">
        <h6 class="dark:text-white">Formulir Edit Penyakit</h6>
      </div>

      <div class="flex-auto px-6 py-3 pt-0">
        <form action="{{ route('diseases.update', $disease) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="mb-4">
            <label for="disease_name" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Nama Penyakit</label>
            <input type="text" name="disease_name" value="{{ old('disease_name', $disease->disease_name) }}" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-white text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding px-3 py-2 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none" />
            @error('disease_name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div class="mb-4">
            <label for="description" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Deskripsi</label>
            <textarea name="description" rows="5" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-white text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding px-3 py-2 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none">{{ old('description', $disease->description) }}</textarea>
            @error('description') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div class="mb-4">
            <label for="temporary_treatment" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Penanganan Sementara</label>
            <textarea name="temporary_treatment" rows="5" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-white text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding px-3 py-2 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none">{{ old('temporary_treatment', $disease->temporary_treatment) }}</textarea>
            @error('temporary_treatment') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
          </div>

          <div class="flex justify-end mt-4">
            <a href="{{ route('diseases.index') }}" class="px-6 py-3 mr-3 font-bold text-center uppercase align-middle transition-all bg-transparent border-0 rounded-lg cursor-pointer shadow-none text-xs ease-soft-in bg-150 active:opacity-85 hover:scale-102 tracking-tight-soft bg-x-25 text-slate-400"> Batal </a>
            <button type="submit" class="inline-block px-6 py-3 font-bold text-center text-white uppercase align-middle transition-all bg-transparent border-0 rounded-lg cursor-pointer shadow-soft-md text-xs ease-soft-in tracking-tight-soft bg-gradient-to-tl from-blue-500 to-violet-500 hover:scale-102 hover:shadow-soft-xs active:opacity-85">Update Penyakit</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
