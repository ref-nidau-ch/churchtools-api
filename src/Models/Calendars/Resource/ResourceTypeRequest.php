<?php

namespace CTApi\Models\Calendars\Resource;

class ResourceTypeRequest
{
    public static function all(): array
    {
        return (new ResourceTypeRequestBuilder())->all();
    }

    public static function find(int $id): ?ResourceType
    {
        return (new ResourceTypeRequestBuilder())->find($id);
    }

    public static function where(string $key, $value): ResourceTypeRequestBuilder
    {
        return (new ResourceTypeRequestBuilder())->where($key, $value);
    }

    public static function orderBy(string $key, $orderAscending = true): ResourceTypeRequestBuilder
    {
        return (new ResourceTypeRequestBuilder())->orderBy($key, $orderAscending);
    }
}
