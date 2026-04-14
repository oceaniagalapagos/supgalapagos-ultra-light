<?php
namespace CentralBooking\Implementation\GUI;

final class DateTripInput
{
    public function __construct(private string $name = 'date_trip')
    {
    }

    public function create()
    {
        $input = git_input_field(['name' => $this->name, 'type' => 'date']);
        $date_min = git_date_trip_min();
        $input->attributes->set('min', $date_min->format('Y-m-d'));
        return $input;
    }
}
