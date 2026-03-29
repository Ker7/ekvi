<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class ServicesFields extends Field
{
    public function fields(): array
    {
        $fields = Builder::make('services_fields', [
            'title' => __('Services Page', 'ekvi'),
        ]);

        $fields
            ->setLocation('page_template', '==', 'template-services');

        $fields
            ->addRepeater('services', [
                'label' => __('Services', 'ekvi'),
                'layout' => 'block',
            ])
                ->addText('service_title', [
                    'label' => __('Title', 'ekvi'),
                    'required' => 1,
                ])
                ->addTextarea('service_description', [
                    'label' => __('Description', 'ekvi'),
                    'rows' => 3,
                ])
                ->addNumber('service_price_from', [
                    'label' => __('Price From (€)', 'ekvi'),
                    'prepend' => '€',
                ])
                ->addRepeater('service_includes', [
                    'label' => __('Includes', 'ekvi'),
                    'layout' => 'table',
                ])
                    ->addText('item', [
                        'label' => __('Item', 'ekvi'),
                    ])
                ->endRepeater()
                ->addPostObject('linked_product', [
                    'label' => __('Linked WooCommerce Product', 'ekvi'),
                    'post_type' => ['product'],
                    'return_format' => 'id',
                    'allow_null' => 1,
                ])
            ->endRepeater();

        return $fields->build();
    }
}
