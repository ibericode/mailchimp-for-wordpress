<?php

defined('ABSPATH') || exit;

/** @var MC4WP_Integration $integration */
/** @var array $opts */

$body_config = [
    'element' => 'mc4wp_integrations[' . $integration->slug . '][enabled]',
    'value'   => '1',
    'hide'    => false,
];

?>
<table class="form-table">
    <tbody class="integration-toggled-settings" data-showif="<?php echo esc_attr(json_encode($body_config)); ?>">
        <tr valign="top">
            <th scope="row"><?php echo esc_html__('Subscribe when booking is confirmed?', 'mailchimp-for-wp'); ?></th>
            <td class="nowrap">
                <label>
                    <input type="radio" name="mc4wp_integrations[<?php echo esc_attr($integration->slug); ?>][subscribe_on_confirmation]" value="1" <?php checked($opts['subscribe_on_confirmation'], 1); ?> />&rlm;
                    <?php echo esc_html__('Yes', 'mailchimp-for-wp'); ?> <?php echo '<em>' . esc_html__('(recommended)', 'mailchimp-for-wp') . '</em>'; ?>
                </label> &nbsp;
                <label>
                    <input type="radio" name="mc4wp_integrations[<?php echo esc_attr($integration->slug); ?>][subscribe_on_confirmation]" value="0" <?php checked($opts['subscribe_on_confirmation'], 0); ?> />&rlm;
                    <?php echo esc_html__('No', 'mailchimp-for-wp'); ?>
                </label>
                <p class="description">
                    <?php echo esc_html__('Select "yes" to wait with subscribing until the booking is approved, for example after the payment has been received or an admin approved the booking.', 'mailchimp-for-wp'); ?>
                    <br />
                    <?php echo esc_html__('Select "no" to subscribe right away, even if the booking is never paid or approved.', 'mailchimp-for-wp'); ?>
                </p>
            </td>
        </tr>
    </tbody>
</table>
