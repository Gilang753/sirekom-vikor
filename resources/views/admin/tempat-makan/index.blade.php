@extends('layouts.admin')

@section('title', 'Data Tempat Makan - HemEats')
@section('header_title', 'Data Tempat Makan')

@section('content')
@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-xl shadow-sm flex items-center">
    <svg class="w-6 h-6 mr-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
    <span class="font-bold text-sm md:text-base">{{ session('success') }}</span>
</div>
@endif

<div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-5 md:p-8 border-b border-gray-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Daftar Tempat Makan</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data tempat makan yang tersedia di sistem.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto mt-2 md:mt-0">
            <div class="relative w-full md:w-auto">
                <input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Cari tempat makan..." class="w-full md:w-64 pl-10 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-sm">
                
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                
                <svg id="loadingIcon" class="w-5 h-5 text-blue-500 absolute right-3 top-3 hidden animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>
            
            <a href="{{ route('admin.tempat-makan.create') }}" class="w-full sm:w-auto justify-center bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition-colors shadow-md shadow-blue-200 flex items-center text-sm whitespace-nowrap">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Tempat
            </a>
        </div>
    </div>

    <div id="tableContainer">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[600px]">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs md:text-sm uppercase tracking-wider">
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 w-16 text-center">No</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100">Nama Tempat</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100">Alamat & Operasional</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center">Total Menu</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($tempatMakans as $index => $tempat)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-4 py-3 md:px-6 md:py-4 text-center text-gray-500 font-medium text-sm md:text-base">{{ $tempatMakans->firstItem() + $index }}</td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4">
                            <p class="font-bold text-gray-900 group-hover:text-blue-600 transition text-sm md:text-base">{{ $tempat->nama_tempat }}</p>
                            @if($tempat->rating_tempat)
                                <div class="flex items-center mt-1 text-yellow-500 text-[10px] md:text-xs font-bold">
                                    <svg class="w-3.5 h-3.5 md:w-4 md:h-4 mr-1 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    {{ $tempat->rating_tempat }} ({{ $tempat->jumlah_rating }} ulasan)
                                </div>
                            @endif
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4">
                            <p class="text-gray-600 text-xs md:text-sm line-clamp-2">{{ $tempat->alamat ?? 'Alamat tidak tersedia' }}</p>
                            @if($tempat->jam_buka)
                            <div class="flex items-center mt-1 text-[10px] md:text-xs text-blue-600 font-medium">
                                <svg class="w-3 h-3 md:w-3.5 md:h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                {{ $tempat->jam_buka }}
                            </div>
                            @endif
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                            <span class="bg-blue-100 text-blue-700 py-1 px-2 md:px-3 rounded-full text-[10px] md:text-xs font-bold whitespace-nowrap">{{ $tempat->menus_count }} Menu</span>
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4 flex justify-center gap-1 md:gap-2">
                            <a href="{{ route('admin.tempat-makan.edit', $tempat->id) }}" class="p-1.5 md:p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition" title="Edit">
                                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.tempat-makan.destroy', $tempat->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 md:p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus" onclick="return confirm('Yakin ingin menghapus warung ini beserta semua menunya?')">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p class="font-bold text-gray-400 text-sm md:text-base">Belum ada data tempat makan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($tempatMakans->hasPages())
    <div class="p-4 md:p-6 border-t border-gray-100">
        {{ $tempatMakans->links() }}
    </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const tableContainer = document.getElementById('tableContainer');
        const loadingIcon = document.getElementById('loadingIcon');
        let timer;

        if(searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(timer);
                loadingIcon.classList.remove('hidden');
                const query = this.value;

                timer = setTimeout(() => {
                    fetch(`{{ route('admin.tempat-makan.index') }}?search=${encodeURIComponent(query)}`)
                        .then(response => response.text())
                        .then(html => {
                            const parser = new DOMParser();
                            const doc = parser.parseFromString(html, 'text/html');
                            
                            const newTableContent = doc.getElementById('tableContainer').innerHTML;
                            tableContainer.innerHTML = newTableContent;
                            
                            loadingIcon.classList.add('hidden');
                            window.history.pushState(null, '', `?search=${encodeURIComponent(query)}`);
                        })
                        .catch(error => {
                            console.error('Error fetching data:', error);
                            loadingIcon.classList.add('hidden');
                        });
                }, 500);
            });
        }
    });
</script>
@endsection