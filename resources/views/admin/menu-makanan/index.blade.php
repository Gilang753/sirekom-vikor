@extends('layouts.admin')

@section('title', 'Data Menu Makanan - HemEats')
@section('header_title', 'Data Menu Makanan')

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
            <h2 class="text-xl md:text-2xl font-bold text-gray-900">Daftar Semua Menu</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola data menu makanan yang tersedia di sistem.</p>
        </div>
        
        <div class="flex flex-col sm:flex-row items-center gap-3 w-full md:w-auto mt-2 md:mt-0">
            <div class="relative w-full md:w-auto">
                <input type="text" id="searchInput" value="{{ request('search') }}" placeholder="Cari Menu Makanan...." class="w-full md:w-64 pl-10 pr-10 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-100 focus:border-blue-500 outline-none transition-all text-sm">
                
                <svg class="w-5 h-5 text-gray-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                
                <svg id="loadingIcon" class="w-5 h-5 text-blue-500 absolute right-3 top-3 hidden animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </div>
            
            <a href="{{ route('admin.menu-makanan.create') }}" class="w-full sm:w-auto justify-center bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-md shadow-blue-200 flex items-center text-sm whitespace-nowrap">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Tambah Menu
            </a>
        </div>
    </div>
    
    <div id="tableContainer">
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left border-collapse min-w-[800px]">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-500 text-xs md:text-sm uppercase tracking-wider">
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center w-16">No</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100">Nama Menu</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center">Kategori</th> 
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100">Tempat Makan</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100">Harga</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center">Terjual</th>
                        <th class="px-4 py-3 md:px-6 md:py-4 font-semibold border-b border-gray-100 text-center w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($menus as $index => $menu)
                    <tr class="hover:bg-blue-50/30 transition-colors group">
                        <td class="px-4 py-3 md:px-6 md:py-4 text-center text-gray-500 font-medium text-sm md:text-base">
                            {{ $menus->firstItem() + $index }}
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4">
                            <div class="flex items-center gap-3 md:gap-4">
                                @if($menu->gambar)
                                    <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama_menu }}" class="w-10 h-10 md:w-12 md:h-12 rounded-xl object-cover shadow-sm border border-gray-100 shrink-0">
                                @else
                                    <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-center text-gray-400 shrink-0 shadow-sm">
                                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                                
                                <p class="font-bold text-gray-900 group-hover:text-blue-600 transition truncate text-sm md:text-base">{{ $menu->nama_menu }}</p>
                            </div>
                        </td>

                        <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                            @if($menu->kategori == 'Makanan Berat')
                                <span class="bg-orange-100 text-orange-700 px-2 py-1 md:px-3 rounded-lg text-[9px] md:text-[10px] font-black uppercase tracking-widest shadow-sm inline-block whitespace-nowrap">Makanan Berat</span>
                            @elseif($menu->kategori == 'Makanan Ringan')
                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 md:px-3 rounded-lg text-[9px] md:text-[10px] font-black uppercase tracking-widest shadow-sm inline-block whitespace-nowrap">Makanan Ringan</span>
                            @else
                                <span class="bg-gray-100 text-gray-500 px-2 py-1 md:px-3 rounded-lg text-[9px] md:text-[10px] font-black uppercase tracking-widest shadow-sm inline-block whitespace-nowrap">Belum Diatur</span>
                            @endif
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4 text-gray-600 text-xs md:text-sm">
                            {{ $menu->tempatMakan->nama_tempat ?? 'Tempat Makan Dihapus' }}
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4 font-bold text-blue-600 text-sm md:text-base whitespace-nowrap">
                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4 text-center">
                            <span class="font-semibold text-gray-700 bg-gray-100 px-2 py-1 md:px-3 rounded-full text-[10px] md:text-xs">{{ number_format($menu->jumlah_terjual, 0, ',', '.') }}</span>
                        </td>
                        
                        <td class="px-4 py-3 md:px-6 md:py-4 flex justify-center gap-1 md:gap-2">
                            <a href="{{ route('admin.menu-makanan.edit', $menu->id) }}" class="p-1.5 md:p-2 text-yellow-500 hover:bg-yellow-50 rounded-lg transition" title="Edit">
                                <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </a>
                            <form action="{{ route('admin.menu-makanan.destroy', $menu->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 md:p-2 text-red-500 hover:bg-red-50 rounded-lg transition" title="Hapus" onclick="return confirm('Yakin ingin menghapus menu ini?')">
                                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-gray-500">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                                <p class="font-bold text-gray-400 text-sm md:text-base">Belum ada data menu makanan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($menus->hasPages())
    <div class="p-4 md:p-6 border-t border-gray-100">
        {{ $menus->links() }}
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
                    fetch(`{{ route('admin.menu-makanan.index') }}?search=${encodeURIComponent(query)}`)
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