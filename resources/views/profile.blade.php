@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-4" style="color: #00ff66; font-family: 'Orbitron', sans-serif;">
        ЛИЧНЫЙ КАБИНЕТ КЛИЕНТА <span style="color: #00ff66;">//</span>
    </h2>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="card h-100" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px; box-shadow: 0 0 15px rgba(0, 255, 102, 0.1);">
                <div class="card-body text-center p-4">
                    <div class="mb-3">
                        <span style="font-size: 2.5rem; color: #00ff66; font-family: 'Share Tech Mono', monospace;">
                            {{ strtoupper(substr($user->name, 0, 2)) }}
                        </span>
                    </div>
                    <h5 style="color: #ffffff;">{{ $user->name }}</h5>
                    <p style="color: #8ed1a5;">{{ $user->email }}</p>
                    <span class="badge bg-success">Аккаунт активен</span>
                </div>
            </div>
            
            <div class="card mt-4" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px;">
                <div class="card-body">
                    <h6 style="color: #00ff66; font-family: 'Orbitron', sans-serif;">СТАТИСТИКА ОБРАЩЕНИЙ</h6>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span style="color: #ffffff;">Всего заявок на ремонт:</span>
                        <span class="badge bg-primary fs-5" style="font-size: 1.2rem;">{{ $totalOrders }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card h-100" style="background: #0d111a; border: 2px solid #00ff66; border-radius: 10px;">
                <div class="card-header" style="background: rgba(0, 255, 102, 0.1); border-bottom: 1px solid #00ff66;">
                    <h5 class="mb-0" style="color: #00ff66; font-family: 'Orbitron', sans-serif;">ПОСЛЕДНИЕ ЗАЯВКИ</h5>
                </div>
                <div class="card-body p-0">
                    @if($recentOrders->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentOrders as $order)
                                <div class="list-group-item" style="background: transparent; border-color: rgba(0, 255, 102, 0.2); padding: 15px;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 style="color: #00ff66; margin: 0; font-family: 'Share Tech Mono', monospace;">ЗАЯВКА #{{ $order->id }}</h6>
                                            <small style="color: #8ed1a5;">{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }}</small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }}">
                                                {{ $order->status }}
                                            </span>
                                            <div style="color: #ffffff; font-weight: bold; margin-top: 5px;">
                                                {{ number_format($order->total_amount, 0, ',', ' ') }} ₽
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="p-3 text-center">

                             <a href="{{ route('my.orders') }}" class="btn btn-outline-light btn-sm">Посмотреть все заявки</a>
                        </div>
                    @else
                        <div class="text-center p-5">
                            <p style="color: #ffffff;">Вы еще не создавали заявок на ремонт техники.</p>
                            <a href="{{ route('catalog') }}" class="btn btn-primary">Перейти к услугам</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection