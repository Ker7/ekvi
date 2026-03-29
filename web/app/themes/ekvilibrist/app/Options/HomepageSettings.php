<?php

namespace App\Options;

use Log1x\AcfComposer\Builder;
use Log1x\AcfComposer\Options as Field;

class HomepageSettings extends Field
{
    public $name = 'Homepage Settings';

    public $title = 'Homepage Settings | Options';

    public function fields(): array
    {
        $fields = Builder::make('homepage_settings');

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
