@extends('layouts.app')

@section('content')
<div class="container py-4">

    {{-- СТРАНИЦА "О КОМПАНИИ" --}}
    @if(request()->get('page') == 'about')
        <div class="card p-4 mb-4">
            <div class="card-body">
                <h1 class="mb-4 fw-bold">О компании</h1>
                <p class="fs-5">
                    <strong>КОМПЬЮТЕР СЕРВИС</strong> — это современный сервисный центр по ремонту цифровой техники. Наша команда состоит из дипломированных специалистов с опытом работы более 5 лет.
                </p>
                <p>Мы гарантируем высокую квалификацию, использование оригинальных комплектующих и быстрое решение любых проблем с вашим оборудованием.</p>
                <p>Ремонт ноутбуков, чистка ПК от пыли, замена термопасты, сложный аппаратный ремонт и настройка программного обеспечения — всё это мы делаем качественно и с гарантией.</p>
                <a href="{{ url('/') }}" class="btn btn-outline-primary mt-3">На главную</a>
            </div>
        </div>

    {{-- СТРАНИЦА "СТАТЬИ" --}}
    @elseif(request()->get('page') == 'articles')
        <div class="card p-4 mb-4">
            <div class="card-body">
                <h1 class="mb-4 fw-bold">Полезные статьи</h1>
                <div class="row g-4">
                    <div class="col-md-12 border-bottom pb-3 mb-3">
                        <h4 class="fw-bold mb-2">🔧 Как продлить жизнь вашему ноутбуку?</h4>
                        <p>Регулярная чистка от пыли и замена термопасты раз в год спасают процессор от критического перегрева, троттлинга и последующего дорогостоящего ремонта материнской платы.</p>
                    </div>
                    <div class="col-md-12">
                        <h4 class="fw-bold mb-2">🛡️ Защита ПК от вирусов и угроз</h4>
                        <p>Базовые правила цифровой гигиены включают в себя использование актуальных версий брандмауэра, скачивание файлов только из доверенных источников и регулярное обновление операционной системы.</p>
                    </div>
                </div>
                <a href="{{ url('/') }}" class="btn btn-outline-primary mt-4">На главную</a>
            </div>
        </div>

    {{-- СТРАНИЦА "КОНТАКТЫ" --}}
    @elseif(request()->get('page') == 'contacts')
        <div class="card p-4 mb-4">
            <div class="card-body">
                <h1 class="mb-4 fw-bold">Контакты</h1>
                <div class="fs-5 mb-4">
                    <p class="mb-2"><strong>📍 Адрес сервиса:</strong> г. Москва, ул. Главная, д. 10, офис 404 (вход со двора)</p>
                    <p class="mb-2"><strong>⏰ Режим работы:</strong> Пн-Пт: 09:00 - 20:00, Сб-Вс: 10:00 - 18:00</p>
                    <p class="mb-3"><strong>📞 Телефон менеджера:</strong> +7 (999) 123-45-67</p>
                </div>
                <a href="tel:+79991234567" class="btn btn-success btn-lg mb-3 me-2">Позвонить менеджеру</a>
                <a href="{{ url('/') }}" class="btn btn-outline-primary btn-lg mb-3">На главную</a>
            </div>
        </div>

    {{-- ГЛАВНАЯ СТРАНИЦА --}}
    @else

        <div class="p-5 mb-4 border rounded-3" style="background: var(--panel-bg); border-color: var(--panel-border);">
            <div class="container-fluid py-3">
                <h1 class="display-5 fw-bold mb-3">КОМПЬЮТЕР СЕРВИС</h1>
  
                <p class="col-md-10 fs-4 mb-4">Профессиональный ремонт и техническое обслуживание ноутбуков, стационарных компьютеров и оргтехники. Быстрая диагностика и официальная гарантия на все выполненные работы.</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-lg fw-bold">Перейти к услугам</a>
            </div>
        </div>

        <h2 class="mb-4">Популярные услуги</h2>
        
        <div class="row justify-content-center g-4">
            @foreach($array ?? [] as $a)
                <div class="col-md-3">
                    <div class="card h-100">
                        <img src="{{ asset($a->image) }}" class="card-img-top" style="height: 180px; object-fit: contain;" alt="{{ $a->name }}">
                        <div class="card-body text-center">
                            <h6 class="card-title mb-2">{{ $a->name }}</h6>
                            <p class="card-text mb-3">{{ number_format($a->cost, 0, ',', ' ') }} ₽</p>
                            <a href="{{ route('catalog') }}" class="btn btn-outline-primary btn-sm w-100">Подробнее в каталоге</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection