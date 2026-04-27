<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class PostController extends Controller
{
    // public function setCookie(Request $request)
    // {
    //     $cookie = Cookie::make('test_cookie', 'hello_world', 60);

    //     return response('Куки установлен!')
    //                 ->withCookie($cookie);
    // }

    // public function getCookie(Request $request)
    // {
    //     // Получаем значение куки из запроса
    //     $value = $request->cookie('test_cookie');
        
    //     if ($value) {
    //         return response("Значение куки: {$value}");
    //     }
        
    //     return response('Куки не найден');
    // }

    public function index(Request $request)
    {
        // 1. Проверяем наличие куки
        $exists = $request->hasCookie('test_cookie');
        
        // 2. Читаем значение (если куки нет, вернётся дефолтное сообщение)
        $value = $request->cookie('test_cookie', '❌ Кука не найдена');

        // 3. Если куки ещё нет → ставим её в очередь
        if (!$exists) {
            Cookie::queue('test_cookie', '✅ Привет, это тестовая кука!', 60);
            $status = '🟡 Кука только что отправлена в ответе. Обновите страницу, чтобы браузер её передал обратно.';
        } else {
            $status = '🟢 Кука успешно получена от браузера.';
        }

        // 4. Дополнительно: счётчик посещений (демонстрация задания №2)
        $visits = (int) $request->cookie('visit_counter', 0);
        $visits++;
        Cookie::queue('visit_counter', $visits, 1440); // 24 часа

        return view('cookie-test', [
            'status'     => $status,
            'exists'     => $exists,
            'value'      => $value,
            'visits'     => $visits,
        ]);
    }

    // public function queueMultipleCookies(Request $request)
    // {
    //     // Создаём три куки
    //     $cookie1 = Cookie::make('cookie_one', 'value_1', 60);
    //     $cookie2 = Cookie::make('cookie_two', 'value_2', 120);
    //     $cookie3 = Cookie::make('cookie_three', 'value_3', 180);
        
    //     // Возвращаем ответ с тремя куками в очереди отправки
    //     return response('Три куки добавлены в очередь')
    //         ->withCookie($cookie1)
    //         ->withCookie($cookie2)
    //         ->withCookie($cookie3);
    // }
}
