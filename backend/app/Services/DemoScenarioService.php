<?php

namespace App\Services;

use App\Data\OrderData;
use App\Enums\Scenario;
use App\Models\Order;
use Illuminate\Contracts\Session\Session;

final readonly class DemoScenarioService
{
    private const KEY = 'scenario';

    public function __construct(
        private Session $session,
        private OrderService $orders,
    ) {}

    public function current(Order $order): OrderData
    {
        $scenario = Scenario::from($this->session->get(self::KEY, Scenario::Matching->value));

        return $this->orders->details($order, $scenario);
    }

    public function change(Scenario $scenario): OrderData
    {
        $order = $this->demoOrder($scenario);
        $this->session->put(self::KEY, $scenario->value);

        return $order;
    }

    public function reset(): OrderData
    {
        $order = $this->demoOrder(Scenario::Matching);
        $this->session->forget(self::KEY);

        return $order;
    }

    private function demoOrder(Scenario $scenario): OrderData
    {
        $order = Order::where('number', config('demo.order_number'))->firstOrFail();

        return $this->orders->details($order, $scenario);
    }
}
