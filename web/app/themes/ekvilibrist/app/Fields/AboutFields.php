<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class AboutFields extends Field
{
    public function fields(): array
    {
        $fields = Builder::make('about_fields', [
            'title' => __('About Page', 'ekvi'),
        ]);

        $fields
            ->setLocation('page_template', '==', 'template-about');

        $fields
            ->addWysiwyg('bio_text', [
                'label' => __('Bio', 'ekvi'),
                'tabs' => 'visual',
            ])
            ->addImage('profile_photo', [
                'label' => __('Profile Photo', 'ekvi'),
                'return_format' => 'id',
            ])
            ->addNumber('experience_years', [
                'label' => __('Years of Experience', 'ekvi'),
            ])
            ->addRepeater('equipment', [
                'label' => __('Equipment', 'ekvi'),
                'layout' => 'table',
            ])
                ->addText('camera_body', [
                    'label' => __('Camera Body', 'ekvi'),
                ])
                ->addText('lens', [
                    'label' => __('Lens', 'ekvi'),
                ])
            ->endRepeater();

        return $fields->build();
    }
}
