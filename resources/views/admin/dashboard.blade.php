@extends('layouts.admin')
@section('title', 'Ringkasan')
@section('content')
    <h1>Ringkasan Operasional</h1>

    <div class="grid" style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:20px;">
        <div class="card">
            <p class="muted">Total Produk Aktif</p>
            <h2>{{ $totalProducts ?? \App\Models\Product::where('is_active', true)->count() }}</h2>
        </div>
        <div class="card">
            <p class="muted">Pesanan Pending</p>
            <h2>{{ $pendingOrders ?? \App\Models\Order::where('status', 'pending')->count() }}</h2>
        </div>
        <div class="card">
            <p class="muted">Total Transaksi</p>
            <h2>{{ $totalOrders ?? \App\Models\Order::count() }}</h2>
        </div>
        <div class="card">
            <p class="muted">Total Pendapatan (Selesai)</p>
            <h2>Rp{{ number_format($revenue ?? \App\Models\Order::where('status', 'completed')->sum('grand_total'), 2, ',', '.') }}</h2>
        </div>
    </div>

    <div class="card">
        <div class="row" style="justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h3 style="margin:0;">Pesanan Terbaru</h3>
            <a class="btn" href="{{ route('admin.orders.index') }}">Kelola Semua Pesanan</a>
        </div>
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pelanggan</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(($recentOrders ?? \App\Models\Order::with('user')->latest('ordered_at')->take(5)->get()) as $order)
                        <tr>
                            <td>{{ $order->code }}</td>
                            <td>{{ $order->user->name }}</td>
                            <td>{{ $order->ordered_at->format('d-m-Y H:i') }}</td>
                            <td>Rp{{ number_format($order->grand_total, 2, ',', '.') }}</td>
                            <td>{{ strtoupper($order->status) }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show', $order) }}">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">Belum ada transaksi masuk.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection