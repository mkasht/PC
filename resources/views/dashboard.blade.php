@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4" style="color: #00ff66; font-family: 'Orbitron', sans-serif;">
        ЛИЧНЫЙ КАБИНЕТ КЛИЕНТА <span style="color: #00ff66;">//</span>
    </h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px;">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <div style="width: 80px; height: 80px; background: rgba(0, 255, 102, 0.1); border: 2px solid #00ff66; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                            <span style="font-size: 2rem; color: #00ff66; font-weight: bold;">
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            </span>
                        </div>
                    </div>
                    <h4 style="color: #ffffff;">{{ $user->name }}</h4>
                    <p style="color: #8ed1a5;">{{ $user->email }}</p>
                    <span class="badge bg-success">Аккаунт активен</span>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="card text-center" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px;">
                        <div class="card-body p-3">
                            <h6 style="color: #8ed1a5; font-size: 0.9rem;">ВСЕГО ЗАЯВОК</h6>
                            <h2 style="color: #00ff66; font-size: 2.5rem;">{{ $totalOrders }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center" style="background: #0d111a; border: 2px solid #ffc107; border-radius: 10px;">
                        <div class="card-body p-3">
                            <h6 style="color: #8ed1a5; font-size: 0.9rem;">В РАБОТЕ</h6>
                            <h2 style="color: #ffc107; font-size: 2.5rem;">{{ $pendingOrders }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card text-center" style="background: #0d111a; border: 2px solid #28a745; border-radius: 10px;">
                        <div class="card-body p-3">
                            <h6 style="color: #8ed1a5; font-size: 0.9rem;">ВЫПОЛНЕНО</h6>
                            <h2 style="color: #28a745; font-size: 2.5rem;">{{ $completedOrders }}</h2>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px;">
                <div class="card-header" style="background: rgba(0, 255, 102, 0.1); border-bottom: 1px solid #00ff66;">
                    <h5 style="color: #00ff66; margin: 0;">ПОСЛЕДНИЕ ЗАЯВКИ</h5>
                </div>
                <div class="card-body p-0">
                    @if(count($recentOrders) > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentOrders as $order)
                                <div class="list-group-item" style="background: transparent; border-color: rgba(0, 255, 102, 0.2);">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 style="color: #00ff66; margin: 0;">Заявка #{{ $order->id }}</h6>
                                            <small style="color: #8ed1a5;">{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}</small>
                                        </div>
                                        <div>
                                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }}">
                                                {{ $order->status }}
                                            </span>
                                            <span style="color: #ffffff; margin-left: 10px;">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="card-footer" style="background: transparent; border-top: 1px solid #00ff66;">
                            <a href="{{ route('my.orders') }}" class="btn btn-outline-light btn-sm">Все заявки →</a>
                        </div>
                    @else
                        <div class="text-center p-4">
                            <p style="color: #8ed1a5;">У вас пока нет заявок</p>
                            <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти к услугам</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection