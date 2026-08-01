<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Notifications\NewOrder;
use App\Notifications\NewProductReviw;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class SiteController extends Controller
{
    public function index()
    {
        $slider_products = Product::orderByDesc('id')->take(3)->get();
        $categories = Category::orderByDesc('id')->get();
        $products = Product::orderByDesc('id')->take(6)->get();

        return view('site.index', ['slider_products' => $slider_products, 'categories' => $categories, 'products' => $products]);
    }

    public function askai()
    {
        return view('site.ai.askai');
    }

    public function askairesponse(Request $request)
    {
        $response = ai()->agent(AssistantAgent::class)->chat($request->message);

        return view('site.askai', compact('response'));
    }

    public function product($id)
    {
        $product = Product::findOrFail($id);
        $related = Product::where('category_id', $product->category_id)->orderByDesc('id')->limit(4)->get();
        $next = Product::where('id', '>', $product->id)->orderBy('id', 'asc')->first();
        $prev = Product::where('id', '<', $product->id)->orderBy('id', 'desc')->first();

        return view('site.product', compact('product', 'related', 'next', 'prev'));
    }

    public function about()
    {
        return view('site.about');
    }

    public function contact()
    {
        return view('site.contact');
    }

    public function shop()
    {
        $products = Product::orderByDesc('id')->paginate(2);

        return view('site.shop', compact('products'));
    }

    public function category($id)
    {
        $products = Category::find($id)->products()->paginate(2);

        return view('site.shop', compact('products'));
    }

    public function search()
    {
        $products = Product::orderByDesc('id')->where('name', 'like', '%'.request()->s.'%')->get();

        return view('site.search', compact('products'));
    }

    public function product_review(Request $request, $id)
    {
        $request->validate([
            'star' => 'required',
        ]);
        $review = Review::create(
            [
                'comment' => $request->comment,
                'star' => $request->star,
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
            ]
        );
        $admins = User::where('type', 'admin')->get();
        Notification::send($admins,
            new NewProductReviw($review)
        );

        return redirect()->back();
    }

    public function add_to_cart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        Cart::updateOrCreate([
            'user_id' => Auth::id(),
            'product_id' => $id,
        ], [
            'price' => $product->sale_price ? $product->sale_price : $product->price,
            'quantity' => DB::raw('quantity + '.$request->quantity),
        ]);

        return redirect()->back()->with('msg', 'prodcut successfuly add cart');
    }

    public function send_notification()
    {
        $user = User::where('type', 'admin')->first();
        $order = ['msg' => 'new messages '];
        $user->notify(new NewOrder($order));
    }

    public function user_notification()
    {
        $user = User::where('type', 'admin')->first();

        return view('site.notification', compact('user'));
    }

    public function read_notification($id)
    {
        // 1. جلب الإشعار وتحديد أنه تم قراءته
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();
        // 2. التوجيه لرابط المنتج المرفق في بيانات الإشعار
        $url = $notification->data['url'] ?? route('admin.index');

        return redirect($url);
    }
}
