<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Success</title>
    <link rel="stylesheet" href="{{ asset('components/confetti.css') }}">

    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

 <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="success-container">
        <div class="success-card">
            <div class="checkmark-animation">
                <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
                    <circle class="checkmark-circle" cx="26" cy="26" r="25" fill="none"/>
                    <path class="checkmark-check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
                </svg>
            </div>
            <div class="success-content">
                <h1 class="success-title">Transaction Successful!</h1>
                <p class="success-message">Your transaction is success please wait at your address.</p>
                <div class="success-details">
                    @if(session('transaksi'))
    @php $transaksi = (object) session('transaksi'); @endphp
    <div class="detail-item">
        <span>Reference:</span>
        <span>{{ $transaksi->id_transaksi }}</span>
    </div>
    <div class="detail-item">
        <span>Amount:</span>
        <span>Rp {{($transaksi->total) }}</span>
    </div>
    <div class="detail-item">
        <span>Date:</span>
        <span>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('F d, Y') }}</span>
    </div>

    <div class="detail-item">
        <span>Buyer Name:</span>
        <span>{{ $transaksi->nama_buyer }}</span>
    </div>
    <div class="detail-item">
        <span>Product Name:</span>
        <span>{{ $transaksi->nama_produk }}</span>
    </div>
    <div class="detail-item">
        <span>Quantity:</span>
        <span>{{ $transaksi->jumlah }}</span>
    </div>
    <div class="detail-item">
        <span>Address:</span>
        <span>{{ $transaksi->alamat }}</span>
    </div>

</div>
@endif

                <a href="{{ route('beranda.index')}}">
                <button class="success-button">
                    <i data-feather="check-circle"></i>
                    <span>Done</span>
                </button>
                </a>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/script.js') }}"></script>

<script>
    feather.replace();
</script>


</body>
</html>
