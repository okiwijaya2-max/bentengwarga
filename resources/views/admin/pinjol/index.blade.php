<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Database Pinjol') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                @if(session('success'))
                    <div class="mb-4 bg-green-100 text-green-700 p-4 rounded">{{ session('success') }}</div>
                @endif
                <div class="flex justify-between mb-4">
                    <h3 class="text-lg font-bold">Daftar Aplikasi Pinjol</h3>
                    <a href="{{ route('admin.pinjol.create') }}" class="bg-teal-600 text-white px-4 py-2 rounded hover:bg-teal-700">Tambah Pinjol</a>
                </div>
                
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="border-b py-2">Nama Aplikasi</th>
                            <th class="border-b py-2">Status</th>
                            <th class="border-b py-2">No. Izin OJK</th>
                            <th class="border-b py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($directories as $dir)
                        <tr>
                            <td class="border-b py-2">{{ $dir->name }}</td>
                            <td class="border-b py-2">
                                <span class="px-2 py-1 rounded text-xs text-white {{ $dir->status == 'legal' ? 'bg-teal-500' : 'bg-red-500' }}">
                                    {{ ucfirst($dir->status) }}
                                </span>
                            </td>
                            <td class="border-b py-2">{{ $dir->ojk_license_number ?? '-' }}</td>
                            <td class="border-b py-2">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.pinjol.edit', $dir->id) }}" class="text-blue-500 hover:underline">Edit</a>
                                    <form action="{{ route('admin.pinjol.destroy', $dir->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">{{ $directories->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
