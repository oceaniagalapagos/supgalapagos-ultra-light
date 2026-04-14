<?php
namespace CentralBooking\Implementation\GUI;

use CentralBooking\Data\Services\OperatorService;

final class OperatorSelect
{
    private OperatorService $service;

    public function __construct(private string $name = 'operator')
    {
        $this->service = new OperatorService();
    }

    public function create(bool $multiple = false)
    {
        $operators = $this->service->findAll();

        $selectComponent = $multiple ? git_multiselect_field(['name' => $this->name]) : git_select_field(['name' => $this->name]);

        $selectComponent->addOption('Seleccione...', '');

        foreach ($operators as $operator) {
            $selectComponent->addOption(
                $operator->getUser()->user_login,
                $operator->getUser()->ID
            );
        }

        return $selectComponent;
    }
}