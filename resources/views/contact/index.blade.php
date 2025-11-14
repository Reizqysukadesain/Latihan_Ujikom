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

            <h6 class="text-white text-capitalize ps-3">Message list

            </h6>
            

          </div>
        </div>
        <div class="card-body px-0 pb-2">
          <div class="table-responsive p-0">
            <table class="table align-items-center mb-0">
              <thead>
                <tr>
                  <th class="text-uppercase text-xxs font-weight-bolder opacity-7">Name</th>

                  <th class="text text-uppercase text-xxs font-weight-bolder opacity-7">Email</th>
                  <th class="text text-uppercase text-xxs font-weight-bolder opacity-7">Message</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($contact as $c)
                <tr>

                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$c->name}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$c->email}}
                    </div>
                  </td>
                  <td>
                    <div class="d-flex px-2 py-1">
                      <div>
                        {{$c->message}}
                    </div>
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
