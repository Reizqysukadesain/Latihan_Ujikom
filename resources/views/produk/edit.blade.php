@extends('layouts.master')
@section('content')

 <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
          <h6 class="text-white text-capitalize ps-3">Edit product form</h6>
        </div>
      </div>
    </div>
  </div>

  {{-- SPASI ANTARA BAGIAN --}}
  <div class="my-4"></div>

<div class="card my-4">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
      <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
        <h6 class="text-white text-capitalize ps-3">Please input the product</h6>
      </div>
    </div>
    <div class="card-body px-0 pb-2">
      <div class="container">
        <form action="{{ route('produk.update', $produk->id)}}" method="POST" enctype="multipart/form-data" >
          @csrf
          @method('PUT')
          <div class="row">
            <div class="col-md-3">
                  <label for="gambar" class="form-label">Picture</label>
                   <div class="input-group input-group-outline my-3">

                  <input type="file" class="form-control" name="gambar" id="gambar">
                  <small class="text-muted">Leave empty if you don't want to change the image.</small>
                  @error('gambar')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
                </div>
                </div>
            <div class="col-md-12">
                <label class="form-label">Product Name</label>
              <div class="input-group input-group-outline my-3">

                <input type="text" class="form-control" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk)}}">
                @error('nama_produk')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>
            </div>

            <div class="col-md-12">
    <label for="id_jenis" class="form-label">Type of product</label>
    <div class="input-group input-group-outline my-3">
        <select name="id_jenis" id="id_jenis" class="form-control" required>
            <option disabled selected>Choose product type</option>
            @foreach ($jenis as $j)
                <option value="{{ $j->id }}"
                    {{ old('id_jenis', $produk->id_jenis) == $j->id ? 'selected' : '' }}>
                    {{ $j->nama_jenis }}
                </option>
            @endforeach
        </select>
    </div>
    @error('id_jenis')
    <div class="alert alert-danger mt-2">{{ $message }}</div>
    @enderror
</div>


                <div class="col-md-12">
                <label class="form-label">Price</label>
              <div class="input-group input-group-outline my-3">
                <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga', $produk->harga)}}">
                @error('harga')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>
            </div>

            <div class="col-md-12">
                <label class="form-label">Discount (optional)</label>
              <div class="input-group input-group-outline my-3">

                <input type="text" class="form-control" name="diskon" id="diskon" value="{{ old('diskon', $produk->diskon)}}">
                @error('diskon')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>
            </div>

            <div class="col-md-12">
                <label class="form-label">Price after discount</label>
              <div class="input-group input-group-outline my-3">

                <input type="text" class="form-control" name="harga_setelah_diskon" id="harga_setelah_diskon" value="{{ old('harga_setelah_diskon', $produk->harga_setelah_diskon)}}">
                @error('harga_setelah_diskon')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>
            </div>

            <div class="col-md-12">
                <label class="form-label">Stock</label>
              <div class="input-group input-group-outline my-3">

                <input type="text" class="form-control" name="stok" value="{{ old('stok', $produk->stok)}}">
                @error('stok')
                    <div class="alert alert-danger mt-2">{{ $message }}</div>
                  @enderror
              </div>
            </div>

              div class="col-md-12">
                        <div class="input-group input-group-outline my-3">
                            <label class="form-label">Added by</label>
                            <input type="text" class="form-control" name="ditambahkan_oleh" value="{{ session('user')->username ?? '' }}" readonly>
                        </div>
                    </div>

          <button type="submit" class="btn btn-primary">Submit</button>
        </form>
         <script>
    const hargaInput = document.getElementById('harga');
    const diskonInput = document.getElementById('diskon');
    const hargaSetelahDiskonInput = document.getElementById('harga_setelah_diskon');

    function hitungHargaSetelahDiskon() {
        const harga = parseFloat(hargaInput.value) || 0;
        const diskon = parseFloat(diskonInput.value) || 0;

        if (diskon >= 0 && diskon <= 100) {
            const hasil = harga - (harga * diskon / 100);
            hargaSetelahDiskonInput.value = Math.round(hasil); // bisa pakai .toFixed(2) kalau mau desimal
        } else {
            hargaSetelahDiskonInput.value = harga;
        }
    }

    hargaInput.addEventListener('input', hitungHargaSetelahDiskon);
    diskonInput.addEventListener('input', hitungHargaSetelahDiskon);
</script>
      </div>
    </div>
  </div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
</div>
<a href="{{ route('produk.index')}}" class="btn btn-primary font-weight-bold text-xs">Back</a>
@endsection
