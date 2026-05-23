@extends('layouts.app')
@section('content')
<div class="container py-5">
    <h2 class="mb-5 fw-bold text-dark text-uppercase">Оформление заявки на ремонт</h2>

    @if(session('error'))
        <div class="alert alert-danger shadow-sm">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4 fw-bold text-primary">ДАННЫЕ КЛИЕНТА</h5>
                    <form action="{{ route('checkout.place') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-bold">ФИО клиента *</label>
                            <input type="text" name="customer_name" class="form-control form-control-lg" value="{{ Auth::user()->name }}" required placeholder="Иванов Иван Иванович">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Контактный Email *</label>
                            <input type="email" name="customer_email" class="form-control form-control-lg" value="{{ Auth::user()->email }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Номер телефона для связи *</label>
                            <input type="tel" name="customer_phone" class="form-control form-control-lg" placeholder="+7 (999) 123-45-67" required>
                            <div class="form-text text-muted">На этот номер позвонит мастер для подтверждения времени выезда.</div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-bold">Адрес проведения работ (выезд мастера) *</label>
                            <textarea name="customer_address" class="form-control form-control-lg" rows="3" placeholder="Город, улица, дом, квартира" required></textarea>
                            <div class="form-text text-muted">Укажите точный адрес, куда должен приехать наш специалист.</div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 btn-lg fw-bold">ОТПРАВИТЬ ЗАЯВКУ В СЕРВИС</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h5 class="card-title mb-4 fw-bold text-secondary">ВЫБРАННЫЕ УСЛУГИ</h5>
                    @foreach($products as $p)
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div style="max-width: 70%;">
                                <h6 class="mb-1 fw-bold text-dark">{{ $p->name }}</h6>
                                <small class="text-muted">{{ $p->quantity }} шт. × {{ number_format($p->cost, 0, ',', ' ') }} ₽</small>
                            </div>
                            <span class="fw-bold text-primary text-nowrap">{{ number_format($p->subtotal, 0, ',', ' ') }} ₽</span>
                        </div>
                    @endforeach
                    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                        <h5 class="mb-0 fw-bold">Предварительная стоимость:</h5>
                        <h3 class="text-success mb-0 fw-bold text-nowrap">{{ number_format($total, 0, ',', ' ') }} ₽</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection