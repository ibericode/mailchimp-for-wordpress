<?php

defined('ABSPATH') || exit;

/**
 * Class MC4WP_SureForms_Integration
 *
 * @ignore
 */
class MC4WP_SureForms_Integration extends MC4WP_Integration
{
    /**
     * @var string
     */
    public $name = 'SureForms';

    /**
     * @var string
     */
    public $description = 'Subscribes people from SureForms forms.';

    /**
     * @var array|null Data of the submission that is being processed
     */
    private $form_data;

    /**
     * Add hooks
     */
    public function add_hooks()
    {
        if (! $this->options['implicit']) {
            add_action('srfm_after_field_content', [ $this, 'output_checkbox' ]);
        }

        add_action('srfm_submission_accepted', [ $this, 'process' ], 10, 3);
    }

    /**
     * Subscribe from an accepted SureForms submission
     *
     * @param int   $entry_id
     * @param int   $form_id
     * @param array $form_data
     * @return bool
     */
    public function process($entry_id, $form_id, $form_data)
    {
        $this->form_data = $form_data;
        $result          = $this->triggered() && $this->subscribe_from_sureforms($form_id);
        $this->form_data = null;

        return $result;
    }

    /**
     * @param int $form_id
     * @return bool
     */
    private function subscribe_from_sureforms($form_id)
    {
        $parser = new MC4WP_Field_Guesser($this->get_fields());
        $data   = $parser->combine([ 'guessed', 'namespaced' ]);

        // do nothing if no email was found
        if (empty($data['EMAIL'])) {
            $this->get_log()->warning(sprintf('%s > Unable to find EMAIL field.', $this->name));
            return false;
        }

        return $this->subscribe($data, $form_id);
    }

    /**
     * Get the submitted fields, keyed by their field slug.
     *
     * SureForms names its fields "srfm-{type}-{block id}-lbl-{encoded label}-{slug}".
     *
     * @return array
     */
    private function get_fields()
    {
        $fields = [];
        foreach ($this->get_data() as $key => $value) {
            if (preg_match('/-lbl-[^-]*-(.*)$/', $key, $matches)) {
                // the slug can be empty, use the full name then
                $fields[ $matches[1] !== '' ? $matches[1] : $key ] = $value;
            }
        }
        return $fields;
    }

    /**
     * @return array
     */
    public function get_data()
    {
        return $this->form_data ?? parent::get_data();
    }

    /**
     * The hook that tells us about accepted submissions was added in SureForms 2.12.9
     *
     * @return bool
     */
    public function is_installed()
    {
        return defined('SRFM_VER') && version_compare(SRFM_VER, '2.12.9', '>=');
    }

    /**
     * @param int $form_id
     * @return string
     */
    public function get_object_link($form_id)
    {
        $url = get_edit_post_link($form_id);
        if (! $url) {
            return '';
        }

        return sprintf('<a href="%s">%s</a>', esc_url($url), esc_html(get_the_title($form_id)));
    }
}
