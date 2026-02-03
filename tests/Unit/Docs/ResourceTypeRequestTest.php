<?php

namespace CTApi\Test\Unit\Docs;

use CTApi\Models\Calendars\Resource\ResourceTypeRequest;
use CTApi\Test\Unit\TestCaseHttpMocked;

class ResourceTypeRequestTest extends TestCaseHttpMocked
{
    public function testGetAllResourceTypes(): void
    {
        $resourceTypes = ResourceTypeRequest::all();

        $this->assertCount(3, $resourceTypes);

        $firstResourceType = $resourceTypes[0];
        $this->assertEquals("1", $firstResourceType->getId());
        $this->assertEquals("Room", $firstResourceType->getName());
        $this->assertEquals("Rooms", $firstResourceType->getNamePlural());
        $this->assertEquals("Room", $firstResourceType->getNameTranslated());
        $this->assertEquals("Rooms", $firstResourceType->getNamePluralTranslated());
        $this->assertEquals("1", $firstResourceType->getSortKey());
        $this->assertNull($firstResourceType->getCampusId());

        $secondResourceType = $resourceTypes[1];
        $this->assertEquals("2", $secondResourceType->getId());
        $this->assertEquals("Vehicle", $secondResourceType->getName());
        $this->assertEquals("Vehicles", $secondResourceType->getNamePlural());
        $this->assertEquals("5", $secondResourceType->getCampusId());
    }

    public function testOrderByResourceTypes(): void
    {
        $resourceTypes = ResourceTypeRequest::orderBy('sortKey')->get();

        $this->assertCount(3, $resourceTypes);
        $this->assertRequestCallExists("GET", "/api/resourcetypes");
    }
}
