@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Управление отзывами</h2>
        <a href="{{ route('admin') }}" class="btn btn-outline-secondary">← Назад в админку</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Услуга</th>
                    <th>Оценка</th>
                    <th>Отзыв</th>
                    <th>Ответ админа</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>{{ $review->id }}</td>
                        <td>{{ $review->user->name ?? 'N/A' }}</td>
                        <td>
                            @php
                                $product = DB::table('catalog')->where('id_products', $review->product_id)->first();
                            @endphp
                            {{ $product->name ?? 'Услуга удалена' }}
                        </td>
                        <td>
                            @for($i = 1; $i <= 5; $i++)
                                <span class="{{ $i <= $review->rating ? 'text-warning' : '' }}">★</span>
                            @endfor
                        </td>
                        <td><small>{{ Str::limit($review->content, 100) }}</small></td>
                        <td>
                            @if($review->admin_response)
                                <small class="text-success">{{ Str::limit($review->admin_response, 50) }}</small>
                            @else
                                <small class="">Нет ответа</small>
                            @endif
                        </td>
                        <td>
                            @if($review->is_approved)
                                <span class="badge bg-success">Одобрен</span>
                            @else
                                <span class="badge bg-warning">На модерации</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($review->created_at)->format('d.m.Y H:i') }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#reviewModal{{ $review->id }}">
                                Ответить/Модерировать
                            </button>
                        </td>
                    </tr>

                    <div class="modal fade" id="reviewModal{{ $review->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content bg-dark text-white">
                                <form action="{{ route('review.moderate', $review->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="modal-header border-secondary">
                                        <h5 class="modal-title">Отзыв #{{ $review->id }}</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <h6>Информация:</h6>
                                            <p><strong>Пользователь:</strong> {{ $review->user->name ?? 'N/A' }}</p>
                                            <p><strong>Услуга:</strong> {{ $product->name ?? 'Удалена' }}</p>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Отзыв клиента:</label>
                                            <textarea class="form-control bg-secondary text-white" rows="3" disabled>{{ $review->content }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Ваш ответ:</label>
                                            <textarea name="admin_response" class="form-control" rows="3" placeholder="Введите ответ клиенту...">{{ $review->admin_response ?? '' }}</textarea>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label">Статус модерации:</label>
                                            <div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="is_approved" value="1" 
                                                           {{ $review->is_approved ? 'checked' : '' }}>
                                                    <label class="form-check-label text-success">Опубликован</label>
                                                </div>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="is_approved" value="0" 
                                                           {{ !$review->is_approved ? 'checked' : '' }}>
                                                    <label class="form-check-label text-warning">На модерации</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="modal-footer border-secondary">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                        <button type="submit" class="btn btn-primary">Сохранить</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <tr><td colspan="9" class="text-center">Отзывов нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $reviews->links() }}</div>
</div>
@endsection