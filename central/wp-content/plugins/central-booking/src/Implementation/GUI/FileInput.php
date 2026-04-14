<?php
namespace CentralBooking\Implementation\GUI;

use CentralBooking\Admin\Setting\SettingsKeys;

final class FileInput
{
    public function __construct(private string $name = 'file')
    {
    }

    public function create()
    {
        $input = git_input_field(['name' => $this->name, 'type' => 'file']);
        $input->attributes->set(
            'accept',
            join(
                ',',
                git_get_setting(SettingsKeys::GENERAL_FILE_EXTENSION, [])
            )
        );
        return $input;
    }
}
