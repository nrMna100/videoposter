<?php

namespace App\Orchid\Screens\Property;

use App\Models\Property;
use Orchid\Screen\Screen;

class PropertyEditScreen extends Screen
{
    public $property;

    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(Property $property): iterable
    {
        return [
            'property' => $property
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string
    {
        return 'PropertyEditScreen';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable
    {
        return [];
    }
}
