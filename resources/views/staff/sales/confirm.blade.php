@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">Konfirmasi Pembayaran Member</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('staff.sales.process') }}" method="POST">
                @csrf
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Informasi Member</h5>
                        <p>Nama: {{ $customer->name ?? 'Member Baru' }}</p>
                        <p>Telepon: {{ $tempSale['phone'] }}</p>
                        <p>Poin Tersedia: {{ $points }}</p>
                    </div>
                </div>

                @if($points > 0)
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" id="use_points" name="use_points" value="1">
                    <label class="form-check-label" for="use_points">
                        Gunakan {{ $points }} poin (Potongan: Rp {{ number_format($points * 100, 0, ',', '.') }})
                    </label>
                </div>
                @endif

                <div class="table-responsive mb-4">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $item)
                            <tr>
                                <td>{{ $item['product']->name }}</td>
                                <td class="text-end">Rp {{ number_format($item['product']->price, 0, ',', '.') }}</td>
                                <td class="text-center">{{ $item['quantity'] }}</td>
                                <td class="text-end">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td class="text-end"><strong>Rp {{ number_format($totalPrice, 0, ',', '.') }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <input type="hidden" name="member_name" value="{{ $customer->name ?? '' }}">
                <input type="hidden" name="phone" value="{{ $tempSale['phone'] }}">

                <div class="text-end">
                    <a href="{{ route('staff.sales.create') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Proses Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
