@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4" style="color: #00ff66; font-family: 'Orbitron', sans-serif;">
        МОИ ЗАЯВКИ НА РЕМОНТ <span style="color: #00ff66;">//</span>
    </h2>

    @if(session('success'))
        <div class="alert alert-success" style="background: rgba(0, 255, 102, 0.1); border: 1px solid #00ff66; color: #00ff66;">
            {{ session('success') }}
        </div>
    @endif

    @if(count($orders) > 0)
        @foreach($orders as $order)
            <div class="card mb-4" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px;">
                <div class="card-header d-flex justify-content-between align-items-center" 
                     style="background: rgba(0, 255, 102, 0.1); border-bottom: 1px solid #00ff66;">
                    <h5 style="color: #00ff66; margin: 0;">ЗАЯВКА НА РЕМОНТ #{{ $order->id }}</h5>
                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : ($order->status == 'cancelled' ? 'danger' : 'info')) }}">
                        {{ $order->status }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p style="color: #8ed1a5; margin: 0;">
                                <small>Дата оформления: {{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}</small>
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p style="color: #ffffff; margin: 0;">
                                <strong>Итого: {{ number_format($order->total_amount, 0, ',', ' ') }} ₽</strong>
                            </p>
                        </div>
                    </div>

                    <div class="card mb-3" style="background: rgba(0, 0, 0, 0.3); border: 1px solid rgba(0, 255, 102, 0.2);">
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <small style="color: #8ed1a5;">
                                        <i class="bi bi-person"></i> {{ $order->customer_name }}
                                    </small>
                                </div>
                                <div class="col-md-4">
                                    <small style="color: #8ed1a5;">
                                        <i class="bi bi-telephone"></i> {{ $order->customer_phone }}
                                    </small>
                                </div>
                                <div class="col-md-4">
                                    <small style="color: #8ed1a5;">
                                        <i class="bi bi-geo-alt"></i> {{ $order->customer_address }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <h6 style="color: #00ff66;">Перечень заказываемых услуг:</h6>
                    <div class="table-responsive">
                        <table class="table table-dark table-sm">
                            <thead>
                                <tr>
                                    <th>Наименование услуги</th>
                                    <th>Количество</th>
                                    <th>Цена услуги</th>
                                    <th>Сумма</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                                        <td>{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Итоговая стоимость работ:</strong></td>
                                    <td><strong style="color: #00ff66;">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-3 d-flex gap-2">
                         @if(auth()->user()->role_id === 2)
                        <a href="{{ route('order.view', $order->id) }}" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-eye"></i> Подробнее
                        </a>
                        @endif
                        <a href="{{ route('order.repeat', $order->id) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-arrow-clockwise"></i> Повторить заказ
                        </a>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="card" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px;">
            <div class="card-body text-center p-5">
                <h5 style="color: #8ed1a5;">У вас пока нет заявок на ремонт</h5>
                <p style="color: #555;">Оформите свою первую заявку на наши услуги</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-cart-plus"></i> Перейти к услугам
                </a>
            </div>
        </div>
    @endif
</div>
@endsection