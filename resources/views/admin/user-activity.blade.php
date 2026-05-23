@extends('layouts.app')
@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <a href="{{ route('admin') }}" class="btn btn-secondary">← Назад в админ панель</a>
        </div>
    </div>

    <h2 class="mb-4">Активность пользователей</h2>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Имя</th>
                            <th>Email</th>
                            <th>Количество заказов</th>
                            <th>Общая сумма</th>
                            <th>Дата регистрации</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activities as $activity)
                        <tr>
                            <td>{{ $activity->id }}</td>
                            <td>{{ $activity->name }}</td>
                            <td>{{ $activity->email }}</td>
                            <td>{{ $activity->orders_count }}</td>
                            <td>{{ number_format($activity->total_spent ?? 0, 0, ',', ' ') }} ₽</td>
                            <td>{{ \Carbon\Carbon::parse($activity->created_at)->format('d.m.Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            {{ $activities->links() }}
        </div>
    </div>
</div>
@endsection