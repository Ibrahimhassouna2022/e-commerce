<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
class AdminController extends Controller
{

  public function index() {
    $c_count = Category::count();
    $p_count = Product::count();
    $u_count = User::where('type','user')->count();
    $m_earning = Payment::whereMonth('created_at',date('m'))->whereYear('created_at',date('Y'))->sum('total');
    $y_earning = Payment::whereYear('created_at',date('Y'))->sum('total');
    $orders = Order::all();
    $lastOrders = Order::query()->where('status','!=','pending')->latest()->take(5)->get();
    // $totleRevenu = Revenue::sum('amount');

        return view('admin.index' , [ 'c_count' => $c_count,
                    'p_count' => $p_count,
                    'u_count' => $u_count,
                    'orders' => $orders,
                    'lastOrders' => $lastOrders,
                    'm_earning' => $m_earning,
                    'y_earning' => $y_earning
                ]);
    }
    
}
