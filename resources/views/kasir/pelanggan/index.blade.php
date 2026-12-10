@extends('layouts.app')

@section('title', 'Reset Password Pelanggan')
@section('page-title', 'Reset Password Pelanggan')

@section('content')
<div class="page-header">
    <div>
        <h2>Reset Password Pelanggan</h2>
        <p>Cari akun pelanggan dan atur ulang password sementara.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<form method="GET" action="{{ route('kasir.pelanggan.index') }}"
      style="display:flex; gap:10px; margin-bottom:20px;">
    <input type="text" name="search"
           value="{{ request('search') }}"
           placeholder="Cari nama atau nomor HP..."
           class="form-control">
    <button type="submit" class="btn btn-primary">Cari</button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>Nomor HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td>{{ $customer->name }}</td>
                        <td>{{ $customer->phone }}</td>
                        <td>
                            <form method="POST"
                                  action="{{ route('kasir.pelanggan.reset-password', $customer) }}"
                                  onsubmit="return confirm('Reset password pelanggan ini?')">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    Reset Password
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align:center;">
                            Pelanggan tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="padding:15px;">
        {{ $customers->links() }}
    </div>
</div>
@endsection
