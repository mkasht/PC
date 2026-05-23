<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash; 

class WebController extends Controller
{
        public function index()
    {
        $topRated = DB::table('reviews')
            ->where('is_approved', 1)
            ->select('product_id')
            ->selectRaw('AVG(rating) as avg_rating')
            ->groupBy('product_id')
            ->orderByDesc('avg_rating')
            ->limit(4)
            ->get();

        $ids = $topRated->pluck('product_id')->toArray();
        
        $ratingsMap = $topRated->pluck('avg_rating', 'product_id')->toArray();

        if (empty($ids)) {
            $array = DB::table('catalog')->limit(4)->get();
        } else {

            $array = DB::table('catalog')
                ->whereIn('id_products', $ids)
                ->get();

            foreach ($array as $product) {
                if (isset($ratingsMap[$product->id_products])) {
                    $product->avg_rating = $ratingsMap[$product->id_products];
                }
            }

            $array = $array->sortBy(function($product) use ($ids) {
                return array_search($product->id_products, $ids);
            })->values();
        }

        return view('home', compact('array'));
    }

    public function cart($id) {
        $cart = DB::table('catalog')->where('id_products','=', $id)->first();
        return view('cart', compact('cart'));
    }

    public function admin(){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403, 'Доступ запрещен');
        }
        $products = DB::table('catalog')->get();
        $categories = DB::table('category')->get();
        return view('admin', compact('products', 'categories'));
    }

    public function addCategory(Request $request){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        DB::table('category')->insert(['name'=>$request->nameCategory]);
        return redirect()->back()->with('messageAddCategory','Категория добавлена');
    }

    public function dellCategory(Request $request){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        
        $productsCount = DB::table('catalog')->where('category_id', $request->category_id)->count();
        
        if ($productsCount > 0) {
            return redirect()->back()->with('messageDellCategory', 
                'Нельзя удалить категорию: в ней есть товары (' . $productsCount . ' шт.). Сначала удалите товары!');
        }
        
        $deleted = DB::table('category')->where('category_id', $request->category_id)->delete();
        
        if ($deleted) {
            return redirect()->back()->with('messageDellCategory', 'Категория удалена');
        } else {
            return redirect()->back()->with('messageDellCategory', 'Ошибка при удалении категории');
        }
    }

    public function addProduct(Request $request){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'category_id' => 'required|exists:category,category_id',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string|max:3000'
        ]);

        if (!$request->hasFile('image')) {
            return redirect()->back()->withErrors(['image' => 'Пожалуйста, выберите файл изображения.']);
        }

        $image = $request->file('image')->store('products', 'public');

        DB::table('catalog')->insert([
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
            'description' => $request->description,
            'image' => 'storage/' . $image,
        ]);

        return redirect()->route('admin')->with('success', 'Товар успешно добавлен!');
    }


        public function deleteProduct($id){
            if (!auth()->check() || auth()->user()->role_id !== 2) {
                abort(403);
            }
            DB::table('catalog')->where('id_products', $id)->delete();
            return redirect()->route('admin')->with('success', 'Товар удален!');
        }

    public function editProduct($id){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }
        $product = DB::table('catalog')->where('id_products', $id)->first();
        $categories = DB::table('category')->get();
        return view('admin.edit-product', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id){
        if (!auth()->check() || auth()->user()->role_id !== 2) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'cost' => 'required|numeric|min:0',
            'category_id' => 'required|exists:category,category_id',
            'description' => 'nullable|string|max:3000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'name' => $request->name,
            'cost' => $request->cost,
            'category_id' => $request->category_id,
            'description' => $request->description,
        ];

        if ($request->hasFile('image')) {
            $image = $request->file('image')->store('products', 'public');
            $data['image'] = 'storage/' . $image;
        }

        DB::table('catalog')->where('id_products', $id)->update($data);

        return redirect()->route('admin')->with('success', 'Товар обновлен!');
    }

    public function catalog(Request $request){
        $query = DB::table('catalog');
        if($request->filled('category_id') && $request->category_id != 'all') {
            $query->where('category_id', $request->category_id);
        }
        if($request->filled('filtr')) {
            if($request->filtr == 'nameFiltr') {
                $query->orderBy('name');
            } else {
                $query->orderBy('cost');
            }
        }
        $array = $query->get();
        $categories = DB::table('category')->get();
        return view('catalog', compact('array', 'categories'));
    }

    // КОРЗИНА
    
    public function showCart()
    {
        $cart = session()->get('cart', []);
        $products = [];
        $total = 0;
        
        foreach ($cart as $id => $item) {
            $product = DB::table('catalog')->where('id_products', $id)->first();
            if ($product) {
                $product->quantity = $item['quantity'];
                $product->subtotal = $product->cost * $item['quantity'];
                $total += $product->subtotal;
                $products[] = $product;
            }
        }
        
        return view('cart', compact('products', 'total'));
    }

    public function addToCart($id)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Для добавления в корзину необходимо авторизоваться!');
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $product = DB::table('catalog')->where('id_products', $id)->first();
            $cart[$id] = [
                'name' => $product->name,
                'cost' => $product->cost,
                'image' => $product->image,
                'quantity' => 1
            ];
        }
        
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Товар добавлен в корзину!');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Товар удален!');
    }

    // ПРОФИЛЬ

    public function profile()
{
    $user = auth()->user();

    $totalOrders = DB::table('orders')->where('user_id', $user->id)->count();
    
    $recentOrders = DB::table('orders')
        ->where('user_id', $user->id)
        ->orderBy('created_at', 'desc')
        ->limit(3) 
        ->get();

    return view('profile', compact('user', 'totalOrders', 'recentOrders'));
}

    public function updatePassword(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);
        
        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Неверный текущий пароль!');
        }
        
        $user->password = Hash::make($request->password);
        $user->save();
        
        return redirect()->back()->with('success', 'Пароль изменен!');
    }

    // ОФОРМЛЕНИЕ ЗАКАЗА

    public function checkout()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Корзина пуста!');
        }
        
        $products = [];
        $total = 0;
        
        foreach ($cart as $id => $item) {
            $product = DB::table('catalog')->where('id_products', $id)->first();
            if ($product) {
                $product->quantity = $item['quantity'];
                $product->subtotal = $product->cost * $item['quantity'];
                $total += $product->subtotal;
                $products[] = $product;
            }
        }
        
        return view('checkout', compact('products', 'total'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string',
            'customer_address' => 'required|string',
        ]);
        
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart')->with('error', 'Корзина пуста!');
        }
        
        $total = 0;
        $orderProducts = [];
        
        foreach ($cart as $id => $item) {
            $product = DB::table('catalog')->where('id_products', $id)->first();
            if ($product) {
                $subtotal = $product->cost * $item['quantity'];
                $total += $subtotal;
                $orderProducts[] = [
                    'name' => $product->name,
                    'quantity' => $item['quantity'],
                    'price' => $product->cost,
                ];
            }
        }
        
        $orderId = DB::table('orders')->insertGetId([
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'customer_address' => $request->customer_address,
            'total_amount' => $total,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        
        foreach ($orderProducts as $item) {
            DB::table('order_items')->insert([
                'order_id' => $orderId,
                'product_name' => $item['name'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        session()->forget('cart');
        
        return redirect()->route('orders')->with('success', 'Заказ оформлен! Номер заказа: #' . $orderId);
    }

    public function showService($id)
    {
        $service = DB::table('catalog')->where('id_products', '=', $id)->first();
        if (!$service) {
            abort(404, 'Услуга или товар не найдены.');
        }

        $reviews = DB::table('reviews')
            ->join('users', 'reviews.user_id', '=', 'users.id')
            ->where('reviews.product_id', $id)
            ->where('reviews.is_approved', 1)
            ->select('reviews.*', 'users.name as user_name')
            ->orderBy('reviews.created_at', 'desc')
            ->get();

        return view('service', compact('service', 'reviews'));
    }

    public function storeReview(Request $request, $id)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Для оставления отзыва необходимо авторизоваться!');
        }

        $request->validate([
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
        ]);

        $exists = DB::table('reviews')
            ->where('user_id', auth()->id())
            ->where('product_id', $id)
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Вы уже оставляли отзыв к этой услуге!');
        }

        DB::table('reviews')->insert([
            'user_id' => auth()->id(),
            'product_id' => $id,
            'content' => $request->content,
            'rating' => $request->rating,
            'is_approved' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Спасибо! Ваш отзыв отправлен на модерацию.');
    }


// СТАТИСТИКА
    public function getStatistics()
    {
        $stats = [
            'total_orders' => DB::table('orders')->count(),
            'pending_orders' => DB::table('orders')->where('status', 'pending')->count(),
            'completed_orders' => DB::table('orders')->where('status', 'completed')->count(),
            'total_revenue' => DB::table('orders')->where('status', 'completed')->sum('total_amount'),
            'total_products' => DB::table('catalog')->count(),
            'total_users' => DB::table('users')->count(),
            'recent_orders' => DB::table('orders')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
        ];
    
        return view('admin.statistics', compact('stats'));
    }

// УПРАВЛЕНИЕ ЗАЯВКАМИ (ЗАКАЗАМИ)
    public function ordersList()
    {
        $orders = DB::table('orders')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')
                ->where('order_id', $order->id)
                ->get();
        }
    
        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);
    
        DB::table('orders')->where('id', $id)->update([
            'status' => $request->status,
            'updated_at' => now(),
        ]);
    
        $order = DB::table('orders')->where('id', $id)->first();
    
        return redirect()->back()->with('success', 'Статус заказа обновлен!');
    }

// УПРАВЛЕНИЕ СТАТЬЯМИ И ОТЗЫВАМИ
    public function articlesList()
    {
        $articles = DB::table('articles')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.articles', compact('articles'));
    }

    public function reviewsList()
    {
        $reviews = DB::table('reviews')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
    
        foreach ($reviews as $review) {
            $review->user = DB::table('users')->where('id', $review->user_id)->first();
        }
    
        return view('admin.reviews', compact('reviews'));
    }

    public function moderateReview(Request $request, $id)
    {
        $request->validate([
            'is_approved' => 'nullable|boolean',
            'admin_response' => 'nullable|string|max:2000',
        ]);

        $data = [
            'updated_at' => now(),
        ];

        if ($request->has('is_approved')) {
            $data['is_approved'] = $request->is_approved;
        }

        if ($request->has('admin_response')) {
            $data['admin_response'] = $request->admin_response;
            if (!empty($request->admin_response)) {
                $data['responded_at'] = now();
            } else {
                $data['responded_at'] = null;
            }
        }

        DB::table('reviews')->where('id', $id)->update($data);

        return redirect()->back()->with('success', 'Отзыв обновлен!');
    }

    public function deleteReview($id)
    {
        DB::table('reviews')->where('id', $id)->delete();
        return redirect()->back()->with('success', 'Отзыв удален!');
    }

// НАСТРОЙКИ КОНТАКТНОЙ ИНФОРМАЦИИ
    public function contactSettings()
    {
        $settings = DB::table('settings')->first();
        return view('admin.contact-settings', compact('settings'));
    }

    public function updateContactSettings(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'email' => 'required|email',
            'address' => 'nullable|string',
            'work_hours' => 'nullable|string',
        ]);
    
        $data = [
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'work_hours' => $request->work_hours,
            'updated_at' => now(),
        ];
    
        if (DB::table('settings')->count() > 0) {
            DB::table('settings')->where('id', 1)->update($data);
        } else {
            DB::table('settings')->insert(array_merge($data, ['id' => 1]));
        }
    
        return redirect()->back()->with('success', 'Контактная информация обновлена!');
    }

// АКТИВНОСТЬ ПОЛЬЗОВАТЕЛЕЙ
    public function userActivity()
    {
        $activities = DB::table('users')
            ->select('users.*', 
                DB::raw('(SELECT COUNT(*) FROM orders WHERE orders.user_id = users.id) as orders_count'),
                DB::raw('(SELECT SUM(total_amount) FROM orders WHERE orders.user_id = users.id AND status = "completed") as total_spent')
            )
            ->orderBy('orders_count', 'desc')
            ->paginate(20);
    
        return view('admin.user-activity', compact('activities'));
    }

// ЛИЧНЫЙ КАБИНЕТ
    public function dashboard()
    {
        $user = auth()->user();
    
        $totalOrders = DB::table('orders')->where('user_id', $user->id)->count();
        $pendingOrders = DB::table('orders')->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])->count();
        $completedOrders = DB::table('orders')->where('user_id', $user->id)
            ->where('status', 'completed')->count();
    
        $recentOrders = DB::table('orders')
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
    
        foreach ($recentOrders as $order) {
            $order->items = DB::table('order_items')
                ->where('order_id', $order->id)
                ->get();
        }
    
        return view('dashboard', compact('user', 'totalOrders', 'pendingOrders', 'completedOrders', 'recentOrders'));
    }

// МОИ ЗАЯВКИ
    public function myOrders()
    {
        $orders = DB::table('orders')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    
        foreach ($orders as $order) {
            $order->items = DB::table('order_items')
                ->where('order_id', $order->id)
                ->get();
        }
    
        return view('my-orders', compact('orders'));
    }

// ПОВТОРНЫЙ ЗАКАЗ
    public function repeatOrder($orderId)
    {
        $order = DB::table('orders')
            ->where('id', $orderId)
            ->where('user_id', auth()->id())
            ->first();
    
        if (!$order) {
            return redirect()->back()->with('error', 'Заказ не найден!');
        }
    
        $items = DB::table('order_items')->where('order_id', $orderId)->get();
    
        foreach ($items as $item) {
            $product = DB::table('catalog')
                ->where('name', $item->product_name)
                ->first();
        
            if ($product) {
                $cart = session()->get('cart', []);
                $cart[$product->id_products] = [
                    'name' => $product->name,
                    'cost' => $product->cost,
                    'image' => $product->image,
                '   quantity' => $item->quantity
                ];
                session()->put('cart', $cart);
            }
        }
    
        return redirect()->route('checkout')->with('success', 'Товары добавлены в корзину для повторного заказа!');
    }

// ПРОСМОТР ДЕТАЛЕЙ ЗАЯВКИ
        public function viewOrder($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        $order->items = DB::table('order_items')
            ->where('order_id', $id)
            ->get();
        $user = DB::table('users')->where('id', $order->user_id)->first();
        
        return view('admin.view-order', compact('order', 'user'));
    }
}