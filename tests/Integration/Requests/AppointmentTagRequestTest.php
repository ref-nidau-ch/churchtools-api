<?php

namespace CTApi\Test\Integration\Requests;

use CTApi\Models\Calendars\Appointment\AppointmentTagRequestBuilder;
use CTApi\Models\Calendars\Calendar\CalendarRequest;
use CTApi\Models\Common\Tag\Tag;
use CTApi\Test\Integration\IntegrationTestData;
use CTApi\Test\Integration\TestCaseAuthenticated;

class AppointmentTagRequestTest extends TestCaseAuthenticated
{
    private int $calendarId;
    private int $appointmentId;
    private string $appointmentFrom;
    private string $appointmentTo;
    private int $anyTagId;
    private string $anyTagName;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calendarId = IntegrationTestData::getFilterAsInt("get_appointment_tags", "calendar_id");
        $this->appointmentId = IntegrationTestData::getFilterAsInt("get_appointment_tags", "appointment_id");
        $this->appointmentFrom = IntegrationTestData::getFilter("get_appointment_tags", "from");
        $this->appointmentTo = IntegrationTestData::getFilter("get_appointment_tags", "to");

        $this->anyTagId = IntegrationTestData::getResultAsInt("get_appointment_tags", "any_tag.id");
        $this->anyTagName = IntegrationTestData::getResult("get_appointment_tags", "any_tag.name");
    }

    public function testRequestTagsViaBuilder()
    {
        $tags = (new AppointmentTagRequestBuilder($this->appointmentId))->get();

        $this->assertNotNull($tags);

        $foundTag = null;
        foreach ($tags as $tag) {
            if ($tag->getId() == $this->anyTagId) {
                $foundTag = $tag;
            }
        }

        $this->assertNotNull($foundTag, "Could not find expected tag with id " . $this->anyTagId);
        $this->assertInstanceOf(Tag::class, $foundTag);
        $this->assertEquals($this->anyTagName, $foundTag->getName());
    }

    public function testRequestTagsViaAppointment()
    {
        $appointments = CalendarRequest::forCalendar($this->calendarId)
            ->where("from", $this->appointmentFrom)
            ->where("to", $this->appointmentTo)
            ->get();

        $appointment = null;
        foreach ($appointments as $a) {
            if ($a->getId() == $this->appointmentId) {
                $appointment = $a;
                break;
            }
        }

        $this->assertNotNull($appointment, "Could not find appointment with id " . $this->appointmentId);

        $tags = $appointment->requestTags()?->get();
        $this->assertNotNull($tags);

        $foundTag = null;
        foreach ($tags as $tag) {
            if ($tag->getId() == $this->anyTagId) {
                $foundTag = $tag;
            }
        }

        $this->assertNotNull($foundTag, "Could not find expected tag.");
        $this->assertEquals($this->anyTagName, $foundTag->getName());
    }
}