<?php

namespace App\Http\Controllers;

use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Services\DemoScenarioService;

final class OrderController
{
    public function show(Order $order, DemoScenarioService $scenarios): OrderResource
    {
        return new OrderResource($scenarios->current($order));
    }
}
