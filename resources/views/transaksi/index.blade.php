@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">

  {{-- CARD JUDUL / STATISTIK --}}
  <div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="card-header bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
          <h6 class="text-white text-capitalize ps-3">Dashboard Overview</h6>
        </div>
      </div>
    </div>
  </div>

  {{-- SPASI ANTARA BAGIAN --}}
  <div class="my-4"></div>

  {{-- TABLE SECTION --}}
  <div class="row">
    <div class="col-12">
      <div class="card my-4">
        <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
          <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">

            <h6 class="text-white text-capitalize ps-3">Transaction list

            </h6>
            

          </div>
        </div>
        <div class="card-body px-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Transaction Number</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Product Name</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Buyer Username</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Buyer Name</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Shipping Address</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Seller Name</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Quantity</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Total</th>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Date</th>

                  <th class="text text-uppercase text-xxs font-weight-bolder opacity-7">Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($transaksi as $t)
                <tr>
                    <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->id_transaksi}}
                    </div>
                  </td>

                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->nama_produk}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->nama_akun_buyer}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->nama_buyer}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->alamat}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->seller_username}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->jumlah}}x
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        Rp {{$t->total}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$t->tanggal}}
                    </div>
                  </td>

                  <td class="align-middle">
                    <a href="{{ route('transaksi.edit', $t->id_transaksi)}}" class="btn btn-warning font-weight-bold text-xs">Edit</a>
                   <form action="{{ route('transaksi.destroy', $t->id_transaksi) }}" method="POST" style="display:inline-block;">
  @csrf
  @method('DELETE')
  <button type="button" class="btn btn-danger font-weight-bold text-xs" id="deleteButton{{ $t->id_transaksi }}">Delete</button>
</form>

<script>
  // Inisialisasi SweetAlert2 untuk tombol Delete
  document.getElementById('deleteButton{{ $t->id_transaksi }}').addEventListener('click', function(e) {
    e.preventDefault();

    Swal.fire({
      title: 'Are you sure want delete this transaction??',
      text: 'You won\'t be able to revert this!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, delete it!',
      cancelButtonText: 'Cancel'
    }).then((result) => {
      if (result.isConfirmed) {
        // Submit the form if user confirms
        this.closest('form').submit();
      }
    });
  });
</script>

                  </td>
                </tr>

                @endforeach
              </tbody>
            </table>

          </div>
        </div>
      </div>
    </div>
  </div>
</div>
 <a href="{{ route('dashboard.index')}}" class="btn btn-primary font-weight-bold text-xs">Back</a>
 <script src=" https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.all.min.js "></script> @if (session('success')) <script> Swal.fire({ title: "Success!", text: "{{ session('success') }}", icon: "success" }); </script> @endif

@endsection
