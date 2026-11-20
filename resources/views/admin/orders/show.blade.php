@extends('layouts.admin')
@section('title',$order->code)
@section('content')
    <h1>Order {{ $order->code }}</h1>
    <div class="card">
        <p>Pelanggan: {{ $order->user->name }} ({{ $order->user->email }})</p>
        <p>Penerima: {{ $order->recipient_name }} | {{ $order->phone }}</p>
        <p>Alamat: {{ $order->address }}</p>
        <p>Ekspedisi: {{ $order->shipping_courier }} {{ $order->shipping_service }} ({{ $order->shipping_eta }})</p>
        <p>Status saat ini: <strong>{{ strtoupper($order->status) }}</strong></p>
        <form class="row" method="POST" action="{{ route('admin.orders.status',$order) }}">
            @csrf
            @method('PATCH')
            <select name="status">
                @foreach(\App\Models\Order::STATUSES as $status)
                    <option value="{{ $status }}" @selected($order->status===$status)>{{ $status }}</option>
                @endforeach
            </select>
            <button class="btn">Ubah Status</button>
        </form>
    </div>
    <div class="card">
        <div class="table-scroll">
            <table>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td>Rp{{ number_format($item->price,2,',','.') }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>Rp{{ number_format($item->subtotal,2,',','.') }}</td>
                    </tr>
                @endforeach
            </table>
        </div>
        <p>Subtotal: Rp{{ number_format($order->subtotal,2,',','.') }} | Ongkir: Rp{{ number_format($order->shipping_cost,2,',','.') }} | <strong>Total: Rp{{ number_format($order->grand_total,2,',','.') }}</strong></p>
    </div>
@endsection