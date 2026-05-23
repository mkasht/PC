@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin') }}" class="btn btn-secondary">← Назад в админ панель</a>
        </div>
    </div>

    <h2 class="mb-4">Настройки контактной информации</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.contact.settings.update') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Телефон</label>
                    <input type="text" name="phone" class="form-control" value="{{ $settings->phone ?? '' }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $settings->email ?? '' }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Адрес</label>
                    <textarea name="address" class="form-control" rows="3">{{ $settings->address ?? '' }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Часы работы</label>
                    <input type="text" name="work_hours" class="form-control" value="{{ $settings->work_hours ?? '' }}" placeholder="Например: Пн-Пт 9:00-18:00">
                </div>
                <button type="submit" class="btn btn-primary">Сохранить настройки</button>
            </form>
        </div>
    </div>
</div>
@endsection