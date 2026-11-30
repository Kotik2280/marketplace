<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\User; // Ваша модель User, предполагается использование bavix/laravel-wallet

class PaymentController extends Controller
{
    public function createForm() {
        $user = auth()->user();

        return view("product/createPayment", ["id" => $user->id]);
    }
    // 1. Создание платежа, перенаправление пользователя на страницу оплаты ЮKassa
    public function create(Request $request)
    {
        $user = auth()->user();
        $amount = $request->input('amount'); // Сумма в рублях, например 500
        
        // ЮKassa требует сумму в копейках, поэтому умножаем на 100
        $amountKopecks = $amount * 100;

        // Идемпотентный ключ: предотвращает повторное создание платежа при двойном клике
        $idempotenceKey = uniqid('', true);

        $response = Http::withBasicAuth(config('services.yookassa.shop_id'), config('services.yookassa.secret_key'))
            ->withHeaders(['Idempotence-Key' => $idempotenceKey])
            ->post('https://api.yookassa.ru/v3/payments', [
                'amount' => [
                    'value' => number_format($amount, 2, '.', ''),
                    'currency' => 'RUB',
                ],
                'capture' => true, // Автоматическое подтверждение (одностадийный платёж)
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
            dd($response->body(), $response->status());
            return back()->with('error', 'Ошибка создания платежа');
        }

        $payment = $response->json();
        
        // Перенаправляем на страницу оплаты ЮKassa
        return redirect($payment['confirmation']['confirmation_url']);
    }

    // 2. Приём асинхронного уведомления (Webhook)
    public function webhook(Request $request)
    {
        $payload = $request->all();
        
        // Проверяем, что это событие успешного платежа
        if ($payload['event'] !== 'payment.succeeded') {
            return response()->json(['status' => 'ignored']);
        }

        $payment = $payload['object'];
        $userId = $payment['metadata']['user_id'];
        $amountRub = $payment['amount']['value']; // Строка, например "500.00"
        $amountKopecks = (int) round($amountRub * 100);

        $user = User::find($userId);
        if (!$user) {
            return response()->json(['error' => 'User not found'], 404);
        }

        // Идемпотентность: проверяем, не обработан ли этот платёж (используя uuid из bavix wallet)
        // Здесь упрощённая версия, на практике можно проверить по payment_id в meta транзакции
        // $user->transactions()->where('meta->yookassa_payment_id', $payment['id'])->exists()

        // Пополняем баланс через пакет кошелька
        $user->deposit($amountKopecks, [
            'description' => 'Пополнение через ЮKassa (тест)',
            'yookassa_payment_id' => $payment['id'],
        ]);

        return response()->json(['status' => 'success']);
    }
}
