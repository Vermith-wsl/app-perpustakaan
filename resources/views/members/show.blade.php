@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
    <h1>Detail Anggota</h1>
    <p><a href="{{ route('members.index') }}">&larr; Kembali ke daftar anggota</a></p>

    <div style="margin-bottom: 12px;"><strong style="display:inline-block; width:120px;">Nama:</strong> {{ $member->nama }}</div>
    <div style="margin-bottom: 12px;"><strong style="display:inline-block; width:120px;">NIM:</strong> {{ $member->nim }}</div>
    <div style="margin-bottom: 12px;"><strong style="display:inline-block; width:120px;">Email:</strong> {{ $member->email }}</div>
    <div style="margin-bottom: 12px;"><strong style="display:inline-block; width:120px;">Nomor Telepon:</strong> {{ $member->nomor_telepon }}</div>
    <div style="margin-bottom: 12px;"><strong style="display:inline-block; width:120px;">Alamat:</strong> {{ $member->alamat }}</div>
    <div style="margin-bottom: 12px;"><strong style="display:inline-block; width:120px;">Status:</strong> {{ ucfirst($member->status) }}</div>

    <h2>Riwayat Peminjaman</h2>
    <p><em>Diambil lewat relasi <code>$member->loans</code> - satu anggota bisa punya banyak transaksi peminjaman.</em></p>

    <table>
        <thead>
            <tr>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Petugas</th>
                <th>Buku</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($member['loans'] as $loan)
                <tr>
                    <td>{{ $loan['tanggal_pinjam'] }}</td>
                    <td>{{ $loan['tanggal_kembali'] }}</td>
                    <td>{{ $loan['user']['name'] }}</td>
                    <td>
                        @foreach ($loan['loanItems'] as $item)
                            {{ $item['book']['judul'] }}@if (!$loop->last), @endif
                        @endforeach
                    </td>
                    <td>{{ ucfirst($loan['status']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Anggota ini belum pernah meminjam buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection