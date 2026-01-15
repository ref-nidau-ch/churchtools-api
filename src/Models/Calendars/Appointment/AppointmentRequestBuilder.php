<?php

namespace CTApi\Models\Calendars\Appointment;

use CTApi\Traits\Request\OrderByCondition;
use CTApi\Traits\Request\Pagination;
use CTApi\Traits\Request\WhereCondition;

class AppointmentRequestBuilder
{
    use WhereCondition;
    use OrderByCondition;
    use Pagination;

    private bool $includeTags = false;

    public function __construct(
        private array $calendarIds
    ) {
    }

    public function includeTags(bool $includeTags = true): AppointmentRequestBuilder
    {
        $this->includeTags = $includeTags;
        return $this;
    }

    public function get(): array
    {
        $options = [
            "query" => ["calendar_ids" => $this->calendarIds]
        ];
        if ($this->includeTags) {
            $options["query"]["include[]"] = "tags";
        }
        $this->addWhereConditionsToOption($options);
        $data = $this->collectDataFromPages("/api/calendars/appointments", $options);
        $this->orderRawData($data);

        return Appointment::createModelsFromArray($data);
    }
}
