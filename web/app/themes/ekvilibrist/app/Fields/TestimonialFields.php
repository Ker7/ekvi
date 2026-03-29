<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class TestimonialFields extends Field
{
    public function fields(): array
    {
        $fields = Builder::make('testimonial_fields', [
            'title' => __('Testimonial Details', 'ekvi'),
        ]);

        $fields
            ->setLocation('post_type', '==', 'testimonial');

        $fields
            ->addText('client_name', [
                'label' => __('Client Name', 'ekvi'),
                'required' => 1,
            ])
            ->addTextarea('testimonial_text', [
                'label' => __('Testimonial', 'ekvi'),
                'required' => 1,
                'rows' => 4,
            ])
            ->addTaxonomy('session_type', [
                'label' => __('Session Type', 'ekvi'),
                'taxonomy' => 'portfolio_category',
                'field_type' => 'select',
                'return_format' => 'object',
                'allow_null' => 1,
            ])
            ->addImage('client_photo', [
                'label' => __('Client Photo', 'ekvi'),
                'instructions' => __('Optional.', 'ekvi'),
                'return_format' => 'id',
            ])
            ->addTrueFalse('featured', [
                'label' => __('Featured', 'ekvi'),
                'default_value' => 0,
                'ui' => 1,
            ]);

        return $fields->build();
    }
}
