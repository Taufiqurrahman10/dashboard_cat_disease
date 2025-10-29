@extends('layouts.argon')

@section('title', 'Manajemen Berita')

@section('content')
<div class="flex flex-wrap -mx-3">
  <div class="flex-none w-full max-w-full px-3">
    <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">

      {{-- Card Header --}}
      <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent">
        <div class="flex justify-between">
            <h6 class="dark:text-white">Tabel Berita</h6>
            <a href="{{ route('berita.create') }}" class="inline-block px-6 py-3 font-bold text-center text-white uppercase align-middle transition-all bg-transparent border-0 rounded-lg cursor-pointer shadow-soft-md text-xs leading-pro ease-soft-in tracking-tight-soft bg-gradient-to-tl from-blue-500 to-violet-500 hover:scale-102 hover:shadow-soft-xs active:opacity-85">
                Tambah Berita
            </a>
        </div>
      </div>

      {{-- Card Body & Table --}}
      <div class="flex-auto px-0 pt-0 pb-2">
        <div class="p-0 overflow-x-auto">
          <table class="items-center w-full mb-0 align-top border-collapse dark:border-white/40 text-slate-500">
            <thead class="align-bottom">
              <tr>
                <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-400 opacity-70">Judul & Penulis</th>
                <th class="px-6 py-3 font-bold text-center uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-400 opacity-70">Tanggal Dibuat</th>
                <th class="px-6 py-3 font-semibold capitalize align-middle bg-transparent border-b border-collapse border-solid shadow-none dark:border-white/40 dark:text-white tracking-none whitespace-nowrap text-slate-400 opacity-70">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($beritas as $berita)
              <tr>
                {{-- Kolom Judul & Penulis --}}
                <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                  <div class="flex px-2 py-1">
                    <div>
                      <img src="{{ $berita->url_gambar }}" class="inline-flex items-center justify-center mr-4 text-sm text-white transition-all duration-200 ease-in-out h-9 w-9 rounded-xl" alt="Gambar Berita" />
                    </div>
                    <div class="flex flex-col justify-center">
                      <h6 class="mb-0 text-sm leading-normal dark:text-white">{{ Str::limit($berita->judul, 40) }}</h6>
                      <p class="mb-0 text-xs leading-tight dark:text-white dark:opacity-80 text-slate-400">{{ $berita->penulis ?? 'Tanpa Penulis' }}</p>
                    </div>
                  </div>
                </td>

                {{-- Kolom Tanggal --}}
                <td class="p-2 text-center align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                  <span class="text-xs font-semibold leading-tight dark:text-white dark:opacity-80 text-slate-400">{{ $berita->created_at->format('d/m/Y') }}</span>
                </td>

                {{-- Kolom Aksi --}}
<td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
    <div class="flex items-center justify-center">
        <a href="{{ route('berita.edit', $berita) }}" class="mr-4 text-xs font-semibold leading-tight text-slate-400 dark:text-white dark:opacity-80 hover:text-slate-500">
            Edit
        </a>
        <form action="{{ route('berita.destroy', $berita) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-xs font-semibold leading-tight text-red-500 hover:text-red-700">
                Hapus
            </button>
        </form>
    </div>
</td>
              </tr>
              @empty
              <tr>
                <td colspan="3" class="p-4 text-center text-sm leading-normal dark:text-white">Tidak ada data berita.</td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      {{-- Pagination --}}
      <div class="p-4">
        {{ $beritas->links() }}
      </div>

    </div>
  </div>
</div>
@endsection
