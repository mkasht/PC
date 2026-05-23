@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="mb-4">
        <a href="{{ route('catalog') }}" class="btn btn-outline-light btn-sm">
            &lt; ВЕРНУТЬСЯ В УСЛУГИ
        </a>
    </div>

    <div class="cyber-single-card">
        <div class="row g-0 align-items-center">
            <div class="col-md-5 text-center cyber-img-container">
                @if($service->image)
                    <img src="{{ asset(ltrim($service->image, '/')) }}" 
                         alt="{{ $service->name }}" 
                         class="img-fluid single-service-img">
                @else
                    <div class="cyber-placeholder-icon">
                        <span class="d-block mb-2">[ NO_GRAPHIC_DATA ]</span>
                        <small>SYS_IMAGE_EMPTY</small>
                    </div>
                @endif
            </div>

            <div class="col-md-7 cyber-info-container">
                <div class="cyber-badge">STATUS: OPERATIONAL // ID_CORE: {{ $service->id_products }}</div>
                
                <h1 class="service-main-title">{{ $service->name }}</h1>
                
                <div class="cyber-divider"></div>
                
                <p class="service-description-label">ТЕХНИЧЕСКАЯ СПЕЦИФИКАЦИЯ (ОПИСАНИЕ):</p>
                <p class="service-full-text">
                    {{ $service->description ?? 'Дополнительное техническое описание для данной архитектурной услуги еще не занесено в реестр данных ядра. Свяжитесь со специалистом для уточнения конфигурации.' }}
                </p>

                <div class="cyber-divider mt-4"></div>

                <div class="d-flex align-items-center justify-content-between flex-wrap mt-4">
                    <div class="price-block">
                        <span class="price-label">ФИКСИРОВАННЫЙ ТАРИФ:</span>
                        <div class="price-value">{{ $service->cost }} ₽</div>
                    </div>
                    
                    <div class="action-block">
                        <form action="{{ route('cart.add', $service->id_products) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-lg">
                                ОФОРМИТЬ
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="mt-5 pt-4" style="border-top: 2px solid rgba(0, 255, 102, 0.15);">
    <h3 class="cyber-badge mb-4">ОТЗЫВЫ КЛИЕНТОВ ({{ count($reviews ?? []) }})</h3>

    @if(session('success'))
        <div class="alert alert-success bg-dark text-success border-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger bg-dark text-danger border-danger">{{ session('error') }}</div>
    @endif

    <div class="reviews-list mb-4">
        @forelse($reviews ?? [] as $review)
            <div class="review-item mb-3 p-3" style="background: rgba(0, 255, 102, 0.03); border-left: 3px solid #00ff66;">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong style="color: #00ff66; font-family: 'Share Tech Mono', monospace;">{{ $review->user_name }}</strong>
                    <span style="color: #ffd700; letter-spacing: 2px;">
                        @for($i = 1; $i <= 5; $i++)
                            {{ $i <= $review->rating ? '★' : '☆' }}
                        @endfor
                    </span>
                </div>
                <p class="mb-0" style="color: #ffffff; line-height: 1.5;">{{ $review->content }}</p>
                <small style="font-family: 'Share Tech Mono', monospace; color: #555555;">
                    {{ \Carbon\Carbon::parse($review->created_at)->format('d.m.Y H:i') }}
                </small>
                
                @if($review->admin_response)
                    <div class="admin-response mt-2 p-2" style="background: rgba(0, 255, 102, 0.1); border-left: 3px solid #00ff66; margin-left: 20px;">
                        <small style="color: #00ff66; font-family: 'Share Tech Mono', monospace; display: block; margin-bottom: 5px;">
                            [ОТВЕТ АДМИНИСТРАЦИИ]
                        </small>
                        <p class="mb-0" style="color: #a0d9a0; font-size: 0.95rem;">{{ $review->admin_response }}</p>
                        @if($review->responded_at)
                            <small style="font-family: 'Share Tech Mono', monospace; color: #555555; display: block; margin-top: 5px;">
                                {{ \Carbon\Carbon::parse($review->responded_at)->format('d.m.Y H:i') }}
                            </small>
                        @endif
                    </div>
                @endif
            </div>
        @empty
            <p style="color: #8ed1a5; font-style: italic;">Отзывов пока нет. Будьте первым!</p>
        @endforelse
    </div>

    <div class="cyber-divider"></div>

    @if(Auth::check())
        <form action="{{ route('review.store', $service->id_products) }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label" style="color: #00ff66; font-family: 'Share Tech Mono', monospace;">ВАША ОЦЕНКА:</label>
                <select name="rating" class="form-select bg-dark text-white border-secondary" required>
                    <option value="5">★★★★★ (Отлично)</option>
                    <option value="4">★★★★☆ (Хорошо)</option>
                    <option value="3">★★★☆☆ (Нормально)</option>
                    <option value="2">★★☆☆☆ (Плохо)</option>
                    <option value="1">★☆☆☆☆ (Ужасно)</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label" style="color: #00ff66; font-family: 'Share Tech Mono', monospace;">ВАШ ОТЗЫВ:</label>
                <textarea name="content" class="form-control   border-secondary" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">ОТПРАВИТЬ ОТЗЫВ</button>
        </form>
    @else
        <div class="p-4 text-center" style="background: rgba(255, 255, 255, 0.03); border: 1px dashed rgba(0, 255, 102, 0.4);">
            <p style="color: #ffffff; margin-bottom: 12px;">Для оставления отзыва необходимо войти в аккаунт.</p>
            <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm me-2">ВОЙТИ</a>
            <a href="{{ route('register') }}" class="btn btn-outline-success btn-sm">РЕГИСТРАЦИЯ</a>
        </div>
    @endif
</div>

<style>
.cyber-single-card {
    background: #0d111a !important;
    border: 2px solid rgba(0, 255, 102, 0.25) !important;
    position: relative;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.8), 0 0 30px rgba(0, 255, 102, 0.05);
    overflow: hidden;
    margin-top: 2rem;
}

.cyber-single-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    right: 0;
    width: 35px;
    height: 35px;
    background: #00ff66;
    clip-path: polygon(100% 0, 100% 100%, 0 100%);
}

.cyber-img-container {
    background: #06080c;
    padding: 50px;
    min-height: 450px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 2px solid rgba(0, 255, 102, 0.15);
}

.single-service-img {
    max-height: 380px;
    object-fit: contain;
    filter: drop-shadow(0 0 20px rgba(0, 255, 102, 0.25));
    transition: transform 0.4s ease-in-out;
}

.single-service-img:hover {
    transform: scale(1.04) rotate(0.5deg);
}

.cyber-placeholder-icon {
    font-family: 'Share Tech Mono', monospace;
    font-size: 1.1rem;
    color: #00ff66;
    border: 2px dashed rgba(0, 255, 102, 0.4);
    padding: 40px 30px;
    text-shadow: 0 0 5px rgba(0, 255, 102, 0.5);
}

.cyber-info-container {
    padding: 50px 60px !important;
}

.cyber-badge {
    font-family: 'Share Tech Mono', monospace;
    color: #00ff66;
    background: rgba(0, 255, 102, 0.07);
    display: inline-block;
    padding: 6px 16px;
    font-size: 0.85rem;
    letter-spacing: 2px;
    margin-bottom: 25px;
    border: 1px solid rgba(0, 255, 102, 0.3);
}

.service-main-title {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.6rem;
    font-weight: 900;
    color: #ffffff !important;
    text-shadow: 0 0 15px rgba(0, 255, 102, 0.2);
    margin-bottom: 20px;
    line-height: 1.2;
    letter-spacing: 1px;
}

.cyber-divider {
    height: 2px;
    background: linear-gradient(90deg, #00ff66, transparent);
    margin: 25px 0;
}

.service-description-label {
    font-family: 'Orbitron', sans-serif;
    font-size: 0.85rem;
    color: #8ed1a5 !important;
    letter-spacing: 2px;
    margin-bottom: 12px;
}

.service-full-text {
    font-size: 1.2rem;
    line-height: 1.75;
    color: #ffffff !important;
    text-align: justify;
}

.price-block {
    margin-right: 25px;
}

.price-label {
    font-family: 'Share Tech Mono', monospace;
    font-size: 0.95rem;
    color: #8ed1a5;
    display: block;
    letter-spacing: 1.5px;
}

.price-value {
    font-family: 'Orbitron', sans-serif;
    font-size: 2.4rem;
    font-weight: 900;
    color: #00ff66 !important;
    text-shadow: 0 0 12px rgba(0, 255, 102, 0.4);
}

@media (max-width: 991px) {
    .cyber-img-container {
        border-right: none;
        border-bottom: 2px solid rgba(0, 255, 102, 0.15);
        min-height: 320px;
        padding: 30px;
    }
    .cyber-info-container {
        padding: 35px 30px !important;
    }
    .service-main-title {
        font-size: 2rem;
    }
}
</style>
@endsection