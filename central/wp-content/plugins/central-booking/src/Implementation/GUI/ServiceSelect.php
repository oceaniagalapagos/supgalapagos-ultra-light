<?php
namespace CentralBooking\Implementation\GUI;

use CentralBooking\Data\Services\ServiceService;

final class ServiceSelect
{
    private array $services;

    public function __construct(private readonly string $name = 'service')
    {
        $repository = new ServiceService();
        $this->services = $repository->find(orderBy: 'name')?->getItems() ?? [];
    }

    public function create(bool $multiple = false)
    {
        $selectComponent = $multiple ? git_multiselect_field(['name' => $this->name]) : git_select_field(['name' => $this->name]);

        $selectComponent->addOption('Seleccione...');

        foreach ($this->services as $service) {
            $selectComponent->addOption(
                $service->name,
                $service->id
            );
        }

        return $selectComponent;
    }
}