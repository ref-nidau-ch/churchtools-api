<?php

namespace CTApi\Models\Calendars\Appointment;

use CTApi\CTClient;
use CTApi\Models\Common\Tag\Tag;
use CTApi\Utils\CTResponseUtil;

class AppointmentTagRequestBuilder
{
    public function __construct(
        private int $appointmentId
    ) {
    }

    public function get(): array
    {
        $client = CTClient::getClient();
        $response = $client->get('/api/tags/appointment/'.$this->appointmentId);
        $data = CTResponseUtil::dataAsArray($response);
        return Tag::createModelsFromArray($data);
    }
}