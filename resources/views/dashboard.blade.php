@extends('layouts.master')

@section('content')
<div class="container-fluid py-4">

  <!-- ROW 1: Admin, Buyer, Seller, Product -->
  <div class="row">
    <!-- Admin -->
     @if(session('role') === 'admin')
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <a href="{{ route('admin.index') }}" class="text-decoration-none">
        <div class="card">
          <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
              <i class="material-icons opacity-10">person</i>
            </div>
            <div class="text-end pt-1">
              <p class="text-sm mb-0 text-capitalize">Admin account data</p>
              <h4 class="mb-0">{{ $adminCount }}</h4>
            </div>
          </div>
          <hr class="dark horizontal my-0">
          <div class="card-footer p-3">
            <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Click </span>if you wanna see it</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Buyer -->
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <a href="{{ route('buyer.index') }}" class="text-decoration-none">
        <div class="card">
          <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
              <i class="material-icons opacity-10">person</i>
            </div>
            <div class="text-end pt-1">
              <p class="text-sm mb-0 text-capitalize">Buyer account data</p>
              <h4 class="mb-0">{{ $buyerCount }}</h4>
            </div>
          </div>
          <hr class="dark horizontal my-0">
          <div class="card-footer p-3">
            <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Click </span>if you wanna see it</p>
          </div>
        </div>
      </a>
    </div>

    <!-- Seller -->
    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <a href="{{ route('seller.index') }}" class="text-decoration-none">
        <div class="card">
          <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
              <i class="material-icons opacity-10">person</i>
            </div>
            <div class="text-end pt-1">
              <p class="text-sm mb-0 text-capitalize">Seller account data</p>
              <h4 class="mb-0">{{ $sellerCount }}</h4>
            </div>
          </div>
          <hr class="dark horizontal my-0">
          <div class="card-footer p-3">
           <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Click </span>if you wanna see it</p>
          </div>
        </div>
      </a>
    </div>
    @endif

    <!-- Product -->
    <div class="col-xl-3 col-sm-6">
      <a href="{{ route('produk.index') }}" class="text-decoration-none">
        <div class="card">
          <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
              <i class="material-icons opacity-10">weekend</i>
            </div>
            <div class="text-end pt-1">
              <p class="text-sm mb-0 text-capitalize">Product data</p>
              <h4 class="mb-0">{{ $produkCount }}</h4>
            </div>
          </div>
          <hr class="dark horizontal my-0">
          <div class="card-footer p-3">
            <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Click </span>if you wanna see it</p>
          </div>
        </div>
      </a>
    </div>


  <!-- ROW 2: Type, Transaction -->

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <a href="{{ route('jenis.index') }}" class="text-decoration-none">
        <div class="card">
          <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-dark shadow-dark text-center border-radius-xl mt-n4 position-absolute">
              <i class="material-icons opacity-10">category</i>
            </div>
            <div class="text-end pt-1">
              <p class="text-sm mb-0 text-capitalize">Type product data</p>
              <h4 class="mb-0">{{ $jenisCount }}</h4>
            </div>
          </div>
          <hr class="dark horizontal my-0">
          <div class="card-footer p-3">
            <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Click </span>if you wanna see it</p>
          </div>
        </div>
      </a>
    </div>

    <div class="col-xl-3 col-sm-6 mb-xl-0 mb-4">
      <a href="{{ route('transaksi.index') }}" class="text-decoration-none">
        <div class="card">
          <div class="card-header p-3 pt-2">
            <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
              <i class="material-icons opacity-10">shopping_cart</i>
            </div>
            <div class="text-end pt-1">
              <p class="text-sm mb-0 text-capitalize">Transaction data</p>
              <h4 class="mb-0">{{ $transaksiCount }}</h4>
            </div>
          </div>
          <hr class="dark horizontal my-0">
          <div class="card-footer p-3">
           <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Click </span>if you wanna see it</p>
          </div>
        </div>
      </a>
    </div>

  </div>

  <!-- TABLE & FORM -->
  <!-- ...tabel dan form tetap sama seperti sebelumnya... -->

</div>
@endsection

<script>
@if (session('success'))
Swal.fire({
icon: "success",
title: "Success !",
text: "{{ session('success') }}",
showConfirmButton: true
});
@elseif (session('error'))
Swal.fire({
icon: "error",
title: "Failed !",
text: "{{ session('error') }}",
showConfirmButton: true
});
@endif
</script>
</body>
</html>
<script src="
https://cdn.jsdelivr.net/npm/sweetalert2@11.22.2/dist/sweetalert2.all.min.js
"></script>
@if (session('success'))
<script>
    Swal.fire({
        title: "Success !",
        text: "{{ session('success') }}",
        icon: "success"
    });
</script>
@endif
