<?php

namespace App\Fields;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Field;

class HomepageFields extends Field
{
    public function fields(): array
    {
        $fields = Builder::make('homepage_fields', [
            'title' => __('Homepage Settings', 'ekvi'),
        ]);

        $fields
            ->setLocation('page_template', '==', 'template-home');

        $fields
            ->addImage('hero_image', [
                'label' => __('Hero Image', 'ekvi'),
                'return_format' => 'id',
            ])
            ->addText('hero_heading', [
                'label' => __('Hero Heading', 'ekvi'),
            ])
            ->addText('hero_subheading', [
                'label' => __('Hero Subheading', 'ekvi'),
            ])
            ->addText('hero_cta_text', [
                'label' => __('CTA Button Text', 'ekvi'),
            ])
            ->addUrl('hero_cta_link', [
                'label' => __('CTA Button Link', 'ekvi'),
            ])
            ->addWysiwyg('about_intro', [
                'label' => __('About Intro', 'ekvi'),
                'instructions' => __('Short about blurb for homepage.', 'ekvi'),
                'media_upload' => 0,
                'tabs' => 'visual',
            ])
            ->addImage('about_photo', [
                'label' => __('About Photo', 'ekvi'),
                'return_format' => 'id',
            ]);

        return $fields->build();
    }
}
