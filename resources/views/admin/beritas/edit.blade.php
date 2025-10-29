@extends('layouts.argon')

@section('title', 'Edit Berita')

@section('content')
<div class="flex flex-wrap -mx-3">
  <div class="flex-none w-full max-w-full px-3">
    <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">

      {{-- Card Header --}}
      <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent">
        <h6 class="dark:text-white">Formulir Edit Berita</h6>
      </div>

      {{-- Card Body --}}
      <div class="flex-auto px-6 py-3 pt-0">
        <form action="{{ route('berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')
          <div class="flex flex-wrap -mx-3">

            {{-- Kolom Kiri --}}
            <div class="w-full max-w-full px-3 shrink-0 md:w-7/12 md:flex-0">
              <div class="mb-4">
                <label for="judul" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Judul Berita</label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $berita->judul) }}" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-white text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding px-3 py-2 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none" />
                @error('judul') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              <div class="mb-4">
                <label for="penulis" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Penulis (Opsional)</label>
                <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $berita->penulis) }}" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-white text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding px-3 py-2 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none" />
              </div>

              <div class="mb-4">
                <label for="konten" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Konten</label>
                <textarea name="konten" id="konten" rows="5" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-white text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding px-3 py-2 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none">{{ old('konten', $berita->konten) }}</textarea>
                @error('konten') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>
            </div>

            {{-- Kolom Kanan --}}
            <div class="w-full max-w-full px-3 shrink-0 md:w-5/12 md:flex-0">
              <div class="mb-4">
                <label for="url_gambar" class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Ganti Gambar (Kosongkan jika tidak ingin ganti)</label>
                <input type="file" name="url_gambar" id="url_gambar" class="focus:shadow-primary-outline dark:bg-slate-850 dark:text-white text-sm leading-5.6 ease block w-full appearance-none rounded-lg border border-solid border-gray-300 bg-white bg-clip-padding px-3 py-2 font-normal text-gray-700 outline-none transition-all placeholder:text-gray-500 focus:border-blue-500 focus:outline-none" onchange="previewImage()" />
                @error('url_gambar') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
              </div>

              {{-- Image Preview --}}
              <div class="mb-4">
                <label class="inline-block mb-2 ml-1 font-bold text-xs text-slate-700 dark:text-white/80">Gambar Saat Ini</label>
                <img id="image-preview" src="{{ $berita->url_gambar }}" alt="Image Preview" class="w-full h-auto mt-2 rounded-lg shadow-md max-h-60 object-cover">
              </div>
            </div>

          </div>

          {{-- Tombol Aksi --}}
          <div class="flex justify-end mt-4">
            <a href="{{ route('berita.index') }}" class="px-6 py-3 mr-3 font-bold text-center uppercase align-middle transition-all bg-transparent border-0 rounded-lg cursor-pointer shadow-none text-xs ease-soft-in bg-150 active:opacity-85 hover:scale-102 tracking-tight-soft bg-x-25 text-slate-400"> Batal </a>
            <button type="submit" class="inline-block px-6 py-3 font-bold text-center text-white uppercase align-middle transition-all bg-transparent border-0 rounded-lg cursor-pointer shadow-soft-md text-xs ease-soft-in tracking-tight-soft bg-gradient-to-tl from-blue-500 to-violet-500 hover:scale-102 hover:shadow-soft-xs active:opacity-85">Update Berita</button>
          </div>

        </form>
      </div>
    </div>
  </div>
</div>

<script>
  function previewImage() {
    const image = document.querySelector('#url_gambar');
    const imgPreview = document.querySelector('#image-preview');

    imgPreview.style.display = 'block';

    const oFReader = new FileReader();
    oFReader.readAsDataURL(image.files[0]);

    oFReader.onload = function(oFREvent) {
      imgPreview.src = oFREvent.target.result;
    }
}
</script>
@endsection
