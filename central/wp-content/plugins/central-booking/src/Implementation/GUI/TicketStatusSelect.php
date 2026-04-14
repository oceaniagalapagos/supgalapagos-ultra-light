<?php
namespace CentralBooking\Implementation\GUI;

use CentralBooking\Data\Constants\TicketStatus;

final class TicketStatusSelect
{
    public function __construct(private string $name = 'status')
    {
    }

    public function create(bool $multiple = false)
    {
        $selectComponent = $multiple ? git_multiselect_field(['name' => $this->name]) : git_select_field(['name' => $this->name]);

        $selectComponent->addOption(
            'Seleccione...',
            ''
        );

        $valuesToSkip = [TicketStatus::NONE, TicketStatus::PERORDER];

        foreach (TicketStatus::cases() as $status) {
            if (in_array($status, $valuesToSkip, true)) {
                continue;
            }

            $selectComponent->addOption(
                $status->label(),
                $status->slug()
            );
        }

        return $selectComponent;
    }
}