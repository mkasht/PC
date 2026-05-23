@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-5 fw-bold text-dark">МОИ ЗАЯВКИ НА РЕМОНТ</h2>

    @if(session('success'))
        <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
    @endif

    @if(count($orders) > 0)
        @foreach($orders as $order)
            <div class="card mb-4 shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                        <h5 class="mb-0 fw-bold text-primary">Заявка на ремонт #{{ $order->id }}</h5>
                        <span class="badge fs-6
                            @if($order->status == 'pending') bg-warning text-dark
                            @elseif($order->status == 'confirmed') bg-success
                            @elseif($order->status == 'shipped') bg-info
                            @else bg-secondary
                            @endif">
                            @if($order->status == 'pending') На диагностике (В обработке)
                            @elseif($order->status == 'confirmed') Мастер работает (Подтвержден)
                            @elseif($order->status == 'shipped') Ремонт окончен (Готово)
                            @else Отменена
                            @endif
                        </span>
                    </div>
                    <p class="text-muted mb-3"><i class="bi bi-clock me-1"></i> Дата оформления: {{ date('d.m.Y H:i', strtotime($order->created_at)) }}</p>
                    
                    <div class="mb-4 bg-light p-3 rounded">
                        <p class="mb-1"><strong>👤 Контактное лицо:</strong> {{ $order->customer_name }}</p>
                        <p class="mb-1"><strong>📞 Телефон для связи:</strong> {{ $order->customer_phone }}</p>
                        <p class="mb-0"><strong>📍 Адрес (выезд / доставка):</strong> {{ $order->customer_address }}</p>
                    </div>

                    <h6 class="fw-bold mb-3 text-secondary">Перечень заказываемых услуг:</h6>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Наименование услуги</th>
                                    <th class="text-center">Количество</th>
                                    <th class="text-end">Цена услуги</th>
                                    <th class="text-end">Сумма</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td><span class="fw-bold text-dark">{{ $item->product_name }}</span></td>
                                        <td class="text-center">{{ $item->quantity }}</td>
                                        <td class="text-end text-nowrap">{{ number_format($item->price, 0, ',', ' ') }} ₽</td>
                                        <td class="text-end fw-bold text-primary text-nowrap">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} ₽</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="table-secondary fs-5">
                                    <th colspan="3" class="text-end fw-bold">Итоговая стоимость работ:</th>
                                    <th class="text-end fw-bold text-primary text-nowrap">{{ number_format($order->total_amount, 0, ',', ' ') }} ₽</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="card shadow-sm border-0">
            <div class="card-body text-center py-5">
                <h5 class="text-muted mb-3">У вас пока нет активных или завершенных заявок</h5>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg">Открыть перечень услуг</a>
            </div>
        </div>
    @endif
</div>
@endsection