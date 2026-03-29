<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class PortfolioFields extends Field
{
    public function fields(): array
    {
        $fields = Builder::make('portfolio_fields', [
            'title' => __('Portfolio Project Details', 'ekvi'),
        ]);

        $fields
            ->setLocation('post_type', '==', 'portfolio');

        $fields
            ->addGallery('gallery', [
                'label' => __('Gallery', 'ekvi'),
                'instructions' => __('Upload project photos. Drag to reorder.', 'ekvi'),
                'return_format' => 'id',
                'library' => 'all',
                'min' => 1,
            ])
            ->addDatePicker('shoot_date', [
                'label' => __('Shoot Date', 'ekvi'),
                'display_format' => 'd.m.Y',
                'return_format' => 'Y-m-d',
            ])
            ->addText('location', [
                'label' => __('Location', 'ekvi'),
            ])
            ->addTextarea('short_description', [
                'label' => __('Short Description', 'ekvi'),
                'instructions' => __('Shown on archive/grid cards.', 'ekvi'),
                'rows' => 3,
            ])
            ->addTrueFalse('featured', [
                'label' => __('Featured', 'ekvi'),
                'instructions' => __('Show on homepage.', 'ekvi'),
                'default_value' => 0,
                'ui' => 1,
            ]);

        return $fields->build();
    }
}
