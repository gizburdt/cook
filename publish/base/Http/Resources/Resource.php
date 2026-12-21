<?php

namespace App\Http\Resources;

use Illuminate\Container\Container;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

abstract class Resource extends JsonResource
{
    /**
     * @var array<int, string>
     */
    protected array $only = [];

    /**
     * @param  array<int, string>  $fields
     */
    public function only(array $fields): self
    {
        $this->only = $fields;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function resolve($request = null): array
    {
        $data = $this->toCollection(
            $request ?? Container::getInstance()->make('request')
        )->when($this->only, function ($collect) {
            return $collect->only($this->only);
        });

        return $this->filter($data->toArray());
    }

    /**
     * @return Collection<string, mixed>
     */
    protected function toCollection(Request $payload): Collection
    {
        return collect(Arr::from($this->toArray($payload)));
    }
}
