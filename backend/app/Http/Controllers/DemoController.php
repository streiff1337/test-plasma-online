<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateScenarioRequest;
use App\Http\Resources\OrderResource;
use App\Services\DemoScenarioService;

final readonly class DemoController
{
    public function __construct(private DemoScenarioService $scenarios) {}

    public function update(UpdateScenarioRequest $request): OrderResource
    {
        return new OrderResource($this->scenarios->change($request->scenario()));
    }

    public function reset(): OrderResource
    {
        return new OrderResource($this->scenarios->reset());
    }
}
