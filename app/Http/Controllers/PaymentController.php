<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User;

class PaymentController extends Controller
{
    public function createForm() {
        $user = auth()->user();

        return view("product/createPayment", ["id" => $user->id]);
    }
    public function create(Request $request)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
        ], [
            'amount.required' => 'Сумма обязательна для заполнения',
            'amount.numeric' => 'Сумма должна быть числом',
            'amount.min' => 'Сумма должна быть положительной'
        ]);

        $user = auth()->user();
        $amount = $request->input('amount');
        
        $amountKopecks = $amount * 100;

        $idempotenceKey = uniqid('', true);

        $response = Http::withBasicAuth(config('services.yookassa.shop_id'), config('services.yookassa.secret_key'))
            ->withHeaders(['Idempotence-Key' => $idempotenceKey])
            ->post('https://api.yookassa.ru/v3/payments', [
                'amount' => [
                    'value' => number_format($amount, 2, '.', ''),
                    'currency' => 'RUB',
                ],
                'capture' => true,
                'confirmation' => [
                    'type' => 'redirect',
                    'return_url' => config('services.yookassa.return_url'),
                ],
                'description' => 'Пополнение баланса пользователя #' . $user->id,
                'metadata' => [
                    'user_id' => $user->id,
                ],
            ]);

        if ($response->failed()) {
            return back()->with('error', 'Ошибка создания платежа');
        }

        $payment = $response->json();
        
        return redirect($payment['confirmation']['confirmation_url']);
    }

    public function webhook(Request $request)
    {
        $payload = $request->all();
        
        if ($payload['event'] !== 'payment.succeeded') {
            return response()->json(['status' => 'ignored']);
        }

        $payment = $payload['object'];
        $userId = $payment['metadata']['user_id'];
        $amountRub = $payment['amount']['value'];
        $amountKopecks = (int) round($amountRub * 100);

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        $user->deposit($amountKopecks, [
            'description' => 'Пополнение через ЮKassa (тест)',
            'yookassa_payment_id' => $payment['id'],
        ]);

        return response()->json(['status' => 'success']);
    }
}
