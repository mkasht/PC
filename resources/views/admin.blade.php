@extends('layouts.app')
@section('content')
<div class="container py-5">
<h2 class="mb-4">Админ панель</h2>
@if(session('success'))
     <div class= "alert alert-success " >{{ session('success') }} </div >
@endif

 <div class= "row mb-4 " >
     <div class= "col-md-3 " >
         <div class= "card bg-primary text-white " >
             <div class= "card-body " >
                 <h5 class= "card-title " >Всего заказов </h5 >
                 <h2 >{{ DB::table('orders')->count() }} </h2 >
             </div >
         </div >
     </div >
     <div class= "col-md-3 " >
         <div class= "card bg-warning text-white " >
             <div class= "card-body " >
                 <h5 class= "card-title " >В обработке </h5 >
                 <h2 >{{ DB::table('orders')->where('status', 'pending')->count() }} </h2 >
             </div >
         </div >
     </div >
     <div class= "col-md-3 " >
         <div class= "card bg-success text-white " >
             <div class= "card-body " >
                 <h5 class= "card-title " >Выполнено </h5 >
                 <h2 >{{ DB::table('orders')->where('status', 'completed')->count() }} </h2 >
             </div >
         </div >
     </div >
     <div class= "col-md-3 " >
         <div class= "card bg-info text-white " >
             <div class= "card-body " >
                 <h5 class= "card-title " >Выручка </h5 >
                 <h2 >{{ number_format(DB::table('orders')->where('status', 'completed')->sum('total_amount'), 0, ',', ' ') }} ₽ </h2 >
             </div >
         </div >
     </div >
 </div >

 <div class= "row mb-4 " >
     <div class= "col-12 " >
         <div class= "btn-group w-100 " role= "group " >
             <a href= "{{ route('admin.orders.list') }} " class= "btn btn-outline-primary " >📦 Заявки </a >
             <a href= "{{ route('admin.reviews') }} " class= "btn btn-outline-success " >⭐ Отзывы </a >
             <a href= "{{ route('admin.contact.settings') }} " class= "btn btn-outline-info " >⚙️ Настройки </a >
             <a href= "{{ route('admin.user.activity') }} " class= "btn btn-outline-warning " >👥 Пользователи </a >
         </div >
     </div >
 </div >

 <div class= "card mb-4 " >
     <div class= "card-body " >
         <h5 class= "card-title mb-3 " >Последние заявки </h5 >
         <div class= "table-responsive " >
             <table class= "table table-striped " >
                 <thead >
                     <tr >
                         <th >№ </th >
                         <th >Клиент </th >
                         <th >Сумма </th >
                         <th >Статус </th >
                         <th >Дата </th >
                         <th >Действия </th >
                     </tr >
                 </thead >
                 <tbody >
                    @foreach(DB::table('orders')->orderBy('created_at', 'desc')->limit(5)->get() as $order)
                     <tr >
                         <td >#{{ $order->id }} </td >
                         <td >{{ $order->customer_name }} </td >
                         <td >{{ number_format($order->total_amount, 0, ',', ' ') }} ₽ </td >
                         <td >
                             <span class= "badge bg-{{ $order->status == 'completed' ? 'success' : ($order->status == 'pending' ? 'warning' : 'info') }} " >
                                {{ $order->status }}
                             </span >
                         </td >
                         <td >{{ \Carbon\Carbon::parse($order->created_at)->format('d.m.Y H:i') }} </td >
                         <td >
                             <a href= "{{ route('admin.order.view', $order->id) }} " class= "btn btn-sm btn-primary " >Просмотр </a >
                         </td >
                     </tr >
                    @endforeach
                 </tbody >
             </table >
         </div >
     </div >
 </div >

<!-- Добавление товара -->
<div class="card mb-4">
    <div class="card-body">
        <h5 class="card-title mb-3">Добавить товар/услугу</h5>
        <form method="POST" action="{{ route('admin.product.add') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small">Название</label>
                    <input type="text" name="name" class="form-control" placeholder="Название" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Цена (₽)</label>
                    <input type="number" name="cost" class="form-control" placeholder="Цена" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Категория</label>
                    <select name="category_id" class="form-select" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small">Изображение</label>
                    <input type="file" name="image" class="form-control" required>
                </div>

                <div class="col-12">
                    <label class="form-label small">Описание услуги</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Введите техническое описание или детали услуги..."></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100 mt-3">Добавить</button>
        </form>
    </div>
</div>

 <div class= "card mb-4 " >
     <div class= "card-body " >
         <h5 class= "card-title mb-3 " >Все товары/услуги </h5 >
         <div class= "row " >
            @foreach($products as $p)
             <div class= "col-md-3 mb-3 " >
                 <div class= "card " >
                     <img src= "{{ asset($p->image) }} " class= "card-img-top " style= "height: 180px; object-fit: contain; padding: 15px; " >
                     <div class= "card-body " >
                         <h6 class= "card-title small mb-2 " >{{ Str::limit($p->name, 35) }} </h6 >
                         <p class= "card-text fw-bold text-primary mb-2 " >{{ number_format($p->cost, 0, ',', ' ') }} ₽ </p >
                         <div class= "d-flex gap-2 " >
                             <a href= "{{ route('admin.product.edit', $p->id_products) }} " class= "btn btn-warning btn-sm flex-fill " >РЕД </a >
                            <form action="{{ route('admin.product.delete', $p->id_products) }}" method="POST">
                                @csrf

                                <button type="submit" class="btn btn-danger btn-sm w-100" onclick="return confirm('Удалить?')">УДЛ</button>
                            </form>
                         </div >
                     </div >
                 </div >
             </div >
            @endforeach
         </div >
     </div >
 </div >

 <div class= "row " >
     <div class= "col-md-6 mb-4 " >
         <div class= "card " >
             <div class= "card-body " >
                 <h6 class= "card-title mb-3 " >Добавить категорию </h6 >
                 <form method="POST" action="{{ route('addCategory') }}">
                    @csrf
                    <input type="text" name="nameCategory" class="form-control mb-2" placeholder="Название" required>
                    <button type="submit" class="btn btn-success w-100">Добавить</button>
                </form>>
                @if(session('messageAddCategory'))
                     <p class= "text-success mt-2 mb-0 small " >{{ session('messageAddCategory') }} </p >
                @endif
             </div >
         </div >
     </div >
     <div class= "col-md-6 mb-4 " >
         <div class= "card " >
             <div class= "card-body " >
                 <h6 class= "card-title mb-3 " >Удалить категорию </h6 >
                <form method="POST" action="{{ route('dellCategory') }}">
                    @csrf
                    <select name="category_id" class="form-select mb-2">
                        @foreach($categories as $cat)
                            <option value="{{ $cat->category_id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-danger btn-100" onclick="return confirm('Удалить?')">Удалить</button>
                </form>
                @if(session('messageDellCategory'))
                     <p class= "text-warning mt-2 mb-0 small " >{{ session('messageDellCategory') }} </p >
                @endif
             </div >
         </div >
     </div >
 </div >
</div>
@endsection