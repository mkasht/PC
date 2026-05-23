@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Заявка на ремонт #{{ $order->id }}</h2>
        <a href="{{ route('admin.orders.list') }}" class="btn btn-outline-secondary">
            ← Назад к списку
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Клиент</h5>
                </div>
                <div class="card-body">
                    <p class="mb-2"><strong>ФИО:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-2"><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p class="mb-2"><strong>Телефон:</strong> {{ $order->customer_phone }}</p>
                    <p class="mb-0"><strong>Адрес:</strong> {{ $order->customer_address }}</p>
                    <hr>
                    <p class="mb-0 text-muted small">Аккаунт в системе:</p>
                    <p class="mb-0">{{ $user->name ?? 'Гость' }} ({{ $user->email ?? 'нет' }})</p>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card h-100">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Детали заказа</h5>
                    <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }}">
                        {{ $order->status }}
                    </span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Услуга</th>
                                    <th class="text-center">Кол-во</th>
                                    <th class="text-end">Цена</th>
                                    <th class="text-end">Сумма</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                                    <td class="text-end">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</td>
                                </tr>
                                @endforeach
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <td colspan="3" class="text-end fw-bold">Итого:</td>
                                    <td class="text-end fw-bold text-success">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Управление статусом заявки</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.order.update-status', $order->id) }}" method="POST">
                @csrf
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Текущий статус:</label>
                        <span class="badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }} fs-6 p-2">
                            {{ $order->status }}
                        </span>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Новый статус:</label>
                        <select name="status" class="form-select">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Ожидает обработки</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>В работе</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Выполнен</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Отменен</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary w-100">Обновить статус</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection