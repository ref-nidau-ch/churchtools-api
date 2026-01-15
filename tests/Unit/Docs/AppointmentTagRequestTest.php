<?php

namespace CTApi\Test\Unit\Docs;

use CTApi\Models\Calendars\Appointment\Appointment;
use CTApi\Models\Calendars\Appointment\AppointmentTagRequestBuilder;
use CTApi\Models\Common\Tag\Tag;
use CTApi\Test\Unit\TestCaseHttpMocked;

class AppointmentTagRequestTest extends TestCaseHttpMocked
{
    public function testRequestTagsViaBuilder()
    {
        $tags = (new AppointmentTagRequestBuilder(13))->get();

        $this->assertNotEmpty($tags);
        $this->assertCount(2, $tags);

        $firstTag = $tags[0];
        $this->assertInstanceOf(Tag::class, $firstTag);
        $this->assertEquals(1, $firstTag->getId());
        $this->assertEquals("Public Event", $firstTag->getName());

        $secondTag = $tags[1];
        $this->assertEquals(3, $secondTag->getId());
        $this->assertEquals("Family Friendly", $secondTag->getName());
    }

    public function testRequestTagsViaAppointment()
    {
        $appointment = new Appointment();
        $appointment->setId("13");

        $builder = $appointment->requestTags();
        $this->assertInstanceOf(AppointmentTagRequestBuilder::class, $builder);

        $tags = $builder->get();
        $this->assertCount(2, $tags);
    }

    public function testRequestTagsReturnsNullForNewAppointment()
    {
        $appointment = new Appointment();

        $builder = $appointment->requestTags();
        $this->assertNull($builder);
    }

    public function testGetTagsLazyLoads()
    {
        $appointment = new Appointment();
        $appointment->setId("13");

        $tags = $appointment->getTags();

        $this->assertNotNull($tags);
        $this->assertCount(2, $tags);
        $this->assertEquals("Public Event", $tags[0]->getName());
    }

    public function testSetTagsDirectly()
    {
        $appointment = new Appointment();

        $tag1 = Tag::createModelFromData(['id' => 10, 'name' => 'Test Tag']);
        $tag2 = Tag::createModelFromData(['id' => 20, 'name' => 'Another Tag']);

        $appointment->setTags([$tag1, $tag2]);

        $tags = $appointment->getTags();
        $this->assertCount(2, $tags);
        $this->assertEquals("Test Tag", $tags[0]->getName());
        $this->assertEquals("Another Tag", $tags[1]->getName());
    }

    public function testParseTagsFromAppointmentData()
    {
        $appointmentData = [
            "base" => [
                "id" => 13,
                "caption" => "Service",
                "startDate" => "2023-10-01T09:00:00Z",
                "endDate" => "2023-10-01T10:30:00Z",
            ],
            "tags" => [
                ["id" => 1, "name" => "Public Event"],
                ["id" => 3, "name" => "Family Friendly"]
            ]
        ];

        $appointment = Appointment::createModelFromData($appointmentData);

        $this->assertEquals(13, $appointment->getId());
        $this->assertEquals("Service", $appointment->getCaption());

        $tags = $appointment->getTags();
        $this->assertCount(2, $tags);
        $this->assertInstanceOf(Tag::class, $tags[0]);
        $this->assertEquals("Public Event", $tags[0]->getName());
        $this->assertEquals("Family Friendly", $tags[1]->getName());
    }
}