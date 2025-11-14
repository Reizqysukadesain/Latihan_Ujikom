@extends('layouts.master')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                <h6 class="text-white text-capitalize ps-3">Edit Transaction Form</h6>
            </div>
        </div>
    </div>
</div>

<div class="my-4"></div>

<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
            <h6 class="text-white text-capitalize ps-3">Please input the transaction</h6>
        </div>
    </div>

    <div class="card-body px-0 pb-2">
        <div class="container">
            <form action="{{ route('transaksi.update', $transaksi->id_transaksi) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">

                    {{-- Transaction Number --}}
                    <div class="col-md-12">
                        <label class="form-label">Transaction Number</label>
                        <div class="input-group input-group-outline my-3">
                            <input type="text" class="form-control" name="id_transaksi" value="{{ old('id_transaksi', $transaksi->id_transaksi) }}" disabled>
                            @error('id_transaksi')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Product --}}
                    <div class="col-md-12">
                        <label class="form-label">Product Name</label>
                        <div class="input-group input-group-outline my-3">
                            <select name="id_produk" id="id_produk" class="form-control">
                                @foreach ($produk as $p)
                                    <option value="{{ $p->id }}" {{ old('id_produk', $transaksi->id_produk) == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_produk }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_produk')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Buyer Username --}}
                   <div class="col-md-12">
                        <label class="form-label">Buyer Username</label>
                      <div class="input-group input-group-outline my-3">
                     
                    <input type="text" class="form-control" value="{{ $nama_akun_buyer }}" readonly>
                   </div>
                    </div>


                    {{-- Buyer Name --}}
                    <div class="col-md-12">
                        <label class="form-label">Buyer Name</label>
                        <div class="input-group input-group-outline my-3">
                            <input type="text" class="form-control" name="nama_buyer" value="{{ old('nama_buyer', $transaksi->nama_buyer) }}">
                            @error('nama_buyer')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Buyer Address --}}
                    <div class="col-md-12">
                        <label class="form-label">Buyer Address</label>
                        <div class="input-group input-group-outline my-3">
                            <input type="text" class="form-control" name="alamat" value="{{ old('alamat', $transaksi->alamat) }}">
                            @error('alamat')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Seller --}}
                    <div class="col-md-12">
                        <label class="form-label">Seller Name</label>
                      <div class="input-group input-group-outline my-3">
                     
                    <input type="text" class="form-control" value="{{ $sellerName }}" readonly>
                   </div>
                    </div>

                    {{-- Quantity --}}
                    <div class="col-md-12">
                        <label class="form-label">Quantity</label>
                        <div class="input-group input-group-outline my-3">
                            <input type="text" class="form-control" name="jumlah" id="jumlah" value="{{ old('jumlah', $transaksi->jumlah) }}">
                            @error('jumlah')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Total --}}
                    <div class="col-md-12">
                        <label class="form-label">Total</label>
                        <div class="input-group input-group-outline my-3">
                            <input type="text" class="form-control" name="total" id="total" value="{{ old('total', $transaksi->total) }}">
                            @error('total')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Date --}}
                    <div class="col-md-12">
                        <label class="form-label">Date</label>
                        <div class="input-group input-group-outline my-3">
                            <input type="text" class="form-control" name="tanggal" value="{{ old('tanggal', $transaksi->tanggal) }}">
                            @error('tanggal')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Buttons --}}
                    <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-primary">Update Transaction</button>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

@endsection
