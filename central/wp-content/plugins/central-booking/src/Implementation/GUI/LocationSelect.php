<?php
namespace CentralBooking\Implementation\GUI;

use CentralBooking\Data\Services\LocationService;

final class LocationSelect
{
    private array $locations;

    public function __construct(private string $name = 'location')
    {
        $repository = new LocationService();
        $this->locations = $repository->find(orderBy: 'name')?->getItems() ?? [];
    }

    public function create(bool $multiple = false)
    {
        $selectComponent = $multiple ? git_multiselect_field(['name' => $this->name]) : git_select_field(['name' => $this->name]);

        $selectComponent->addOption('Seleccione...', '');

        foreach ($this->locations as $service) {
            $selectComponent->addOption(
                $service->name,
                $service->id
            );
        }

        return $selectComponent;
    }
}