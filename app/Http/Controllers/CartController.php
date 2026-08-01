<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Order_Item;
use App\Models\Payment;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function cart()
    {
        return view('site.cart');
    }

    public function checkout()
    {
        $total = Cart::where('user_id', Auth::id())->sum(DB::raw('price * quantity'));
        $url = 'https://eu-test.oppwa.com/v1/checkouts';
        $data = 'entityId=8a8294174d0595bb014d05d829cb01cd'.
            "&amount=$total".
            '&currency=USD'.
            '&paymentType=DB'.
            '&integrity=true';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization:Bearer OGE4Mjk0MTc0ZDA1OTViYjAxNGQwNWQ4MjllNzAxZDF8bk49a3NvQ3ROZjJacW9nOWYla0o=',
        ]);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // this should be set to true in production
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $responseData = curl_exec($ch);
        if (curl_errno($ch)) {
            return curl_error($ch);
        }
        curl_close($ch);
        $responseData = json_decode($responseData, true);

        $id = $responseData['id'];

        return view('site.checkout', compact('id'));
    }

    public function payment(Request $request)
    {
        $resourcePath = $request->resourcePath;
        $url = 'https://eu-test.oppwa.com'.$resourcePath;
        $url .= '?entityId=8a8294174d0595bb014d05d829cb01cd';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization:Bearer OGE4Mjk0MTc0ZDA1OTViYjAxNGQwNWQ4MjllNzAxZDF8bk49a3NvQ3ROZjJacW9nOWYla0o=',
        ]);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Set to true in production
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $responseData = curl_exec($ch);
        if (curl_errno($ch)) {
            $error = curl_error($ch);
            curl_close($ch);

            return $error;
        }
        curl_close($ch);

        $responseData = json_decode($responseData, true);
        $code = $responseData['result']['code'] ?? null;
        $transaction_id = $responseData['id'] ?? null;
        $total = $responseData['amount'] ?? 0;

        // Check for OPPWA successful transaction code (e.g., 000.000.000 or 000.100.110)
        // Adjust this condition based on the exact success code format you expect
        if ($code && preg_match('/^(000\.000\.000|000\.100\.1|000\.3|200\.300\.4)/', $code)) {
            try {
                DB::transaction(function () use ($total, $transaction_id) {
                    $order = Order::create([
                        'user_id' => Auth::id(),
                        'total' => $total,
                        'status' => 1,
                    ]);

                    foreach (Auth::user()->carts as $cart) {
                        Order_Item::create([
                            'user_id' => Auth::id(),
                            'order_id' => $order->id,
                            'product_id' => $cart->product_id,
                            'quantity' => $cart->quantity,
                            'price' => $cart->price,
                        ]);
                        $cart->delete();
                    }

                    Payment::create([
                        'user_id' => Auth::id(),
                        'order_id' => $order->id,
                        'total' => $total,
                        'transaction_id' => $transaction_id,
                    ]);
                });
            } catch (Exception $exc) {
                DB::rollBack();
                throw $exc;
            }

            return redirect()->route('site.payment_success');
        } else {
            return redirect()->route('site.payment_fail');
        }
    }

    public function update_cart(Request $request)
    {
        foreach ($request->qyt as $product_id => $q) {
            Cart::where('user_id', Auth::user()->id)->where('product_id', $product_id)->update(['quantity' => $q]);

            return redirect()->back();
        }
    }

    public function remove_cart($id)
    {
        Cart::destroy($id);

        return redirect()->back();
    }

    public function payment_success()
    {
        return view('site.payment_success');
    }

    public function payment_fail()
    {
        return view('site.payment_fail');
    }
}
