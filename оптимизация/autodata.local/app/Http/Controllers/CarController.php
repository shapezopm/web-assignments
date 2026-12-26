<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CarController extends Controller
{
    // Главная страница
    public function index()
    {
        return view('analytics');
    }

    // 1. Покупатели и количество заказов
    public function customers()
    {
        $rows = DB::select("
            SELECT
                customers.id,
                customers.name,
                customers.email,
                COUNT(orders.id) AS orders_count
            FROM customers
            LEFT JOIN orders
                ON customers.id = orders.customer_id
            GROUP BY
                customers.id,
                customers.name,
                customers.email
            ORDER BY orders_count DESC
        ");

        $title = 'Покупатели';
        $description = 'Количество заказов каждого покупателя';

        $columns = [
            'id' => 'ID',
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'orders_count' => 'Количество заказов'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 2. Сумма каждого заказа
    public function orders()
    {
        $rows = DB::select("
            SELECT
                orders.id,
                customers.name AS customer_name,
                orders.total_amount
            FROM orders
            INNER JOIN customers
                ON orders.customer_id = customers.id
            ORDER BY orders.id DESC
        ");

        $title = 'Заказы';
        $description = 'Сумма каждой покупки в автосалоне';

        $columns = [
            'id' => 'Номер заказа',
            'customer_name' => 'Покупатель',
            'total_amount' => 'Сумма заказа'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 3. Три клиента, потративших больше всех
    public function topCustomers()
    {
        $rows = DB::select("
            SELECT
                customers.id,
                customers.name,
                customers.email,
                COUNT(orders.id) AS orders_count,
                SUM(orders.total_amount) AS total_spent
            FROM customers
            INNER JOIN orders
                ON customers.id = orders.customer_id
            GROUP BY
                customers.id,
                customers.name,
                customers.email
            ORDER BY total_spent DESC
            LIMIT 3
        ");

        $title = 'Топ-3 клиента';
        $description = 'Покупатели, потратившие больше всего денег';

        $columns = [
            'id' => 'ID',
            'name' => 'Имя',
            'email' => 'Электронная почта',
            'orders_count' => 'Заказов',
            'total_spent' => 'Всего потрачено'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 4. Средний чек
    public function averageCheck()
    {
        $rows = DB::select("
            SELECT
                AVG(total_amount) AS average_check
            FROM orders
        ");

        $title = 'Средний чек';
        $description = 'Средняя сумма одного заказа';

        $columns = [
            'average_check' => 'Средняя сумма заказа'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }

    // 5. Самый дорогой автомобиль
    public function mostExpensiveCar()
    {
        $rows = DB::select("
            SELECT
                id,
                name,
                price
            FROM cars
            ORDER BY price DESC
            LIMIT 1
        ");

        $title = 'Самый дорогой автомобиль';
        $description = 'Автомобиль с максимальной стоимостью';

        $columns = [
            'id' => 'ID',
            'name' => 'Модель автомобиля',
            'price' => 'Стоимость'
        ];

        return view('analytics.result', compact(
            'rows', 'title', 'description', 'columns'
        ));
    }
}