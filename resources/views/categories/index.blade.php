@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
        <h1 style="font-size:32px;font-weight:700;color:var(--g)">Kategori</h1>
        <a href="{{ route('categories.create') }}" class="btn">Tambah</a>
    </div>

    <div class="wide">
        <table>
            @forelse ($categories as $c)
                <tr>
                    <td><b>{{ $c->name }}</b></td>
                    <td style="text-align:right">
                        <a href="{{ route('categories.edit', $c) }}" class="btn o sm">Ubah</a>
                        <form action="{{ route('categories.destroy', $c) }}" method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td style="color:var(--mute)">Belum ada kategori.</td></tr>
            @endforelse
        </table>
    </div>

    <div style="margin-top:16px">{{ $categories->links() }}</div>
@endsection