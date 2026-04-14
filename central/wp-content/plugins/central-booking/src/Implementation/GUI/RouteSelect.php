<?php
namespace CentralBooking\Implementation\GUI;

final class RouteSelect
{
    public function __construct(private readonly string $name = 'route')
    {
    }

    public function create(bool $multiple = false)
    {
        $routes = git_routes(['order_by' => 'name_origin']);

        $selectComponent = $multiple ? git_multiselect_field(['name' => $this->name]) : git_select_field(['name' => $this->name]);

        $selectComponent->addOption('Seleccione...');

        foreach ($routes as $route) {
            $selectComponent->addOption(
                "{$route->getOrigin()->name} » {$route->getDestiny()->name} | {$route->getDepartureTime()->format()}",
                $route->id
            );
        }

        return $selectComponent;
    }
}