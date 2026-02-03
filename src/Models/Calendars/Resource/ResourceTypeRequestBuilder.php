<?php

namespace CTApi\Models\Calendars\Resource;

use CTApi\Models\AbstractRequestBuilder;

class ResourceTypeRequestBuilder extends AbstractRequestBuilder
{
    protected function getApiEndpoint(): string
    {
        return "/api/resourcetypes";
    }

    protected function getModelClass(): string
    {
        return ResourceType::class;
    }
}
