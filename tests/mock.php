<?php
// phpcs:ignoreFile

define('ABSPATH', '/');
define('HOUR_IN_SECONDS', 3600);
define('MC4WP_PLUGIN_DIR', dirname(__DIR__));

class WP_Post
{
    public $ID;
    public $post_type;
    public $post_title;
    public $post_content;
    public $post_status;
}


/** @ignore */
function _deprecated_function($a, $b, $c = null)
{
}

/** @ignore */
function add_filter($hook, $callback, $prio = 10, $arguments = 1)
{
}

/** @ignore */
function add_action($hook, $callback, $prio = 10, $arguments = 1)
{
}

/** @ignore */
function get_option($option, $default = null)
{
    return $default;
}

/** @ignore */
function absint($v)
{
    return $v;
}

/** @ignore */
function update_option($a, $b, $c)
{
    return true;
}

/** @ignore */
function apply_filters($hook, $value, $a = null, $b = null, $c = null)
{
    return $value;
}

/** @ignore */
function is_user_logged_in()
{
    return false;
}

/** @ignore */
function stripslashes_deep($data)
{
    return $data;
}

/** @ignore */
function wp_unslash($data) { 
    return $data; 
}

/** @ignore */
function map_deep($value, $callback)
{
    if (is_array($value)) {
        foreach ($value as $index => $item) {
            $value[$index] = map_deep($item, $callback);
        }
    } elseif (is_object($value)) {
        foreach (get_object_vars($value) as $property_name => $property_value) {
            $value->{$property_name} = map_deep($property_value, $callback);
        }
    } else {
        $value = call_user_func($callback, $value);
    }

    return $value;
}

/** @ignore */
function sanitize_text_field($value)
{
    return $value;
}

/** @ignore */
function esc_url_raw($url)
{
    return $url;
}

/** @ignore */
function esc_html($value)
{
    return htmlspecialchars($value);
}

function esc_attr($value)
{
    return htmlspecialchars($value, ENT_QUOTES);
}

/** @ignore */
function wp_allowed_protocols()
{
    return ['http', 'https', 'mailto', 'tel'];
}

/** @ignore */
function wp_kses_uri_attributes()
{
    return ['action', 'formaction', 'href', 'src', 'poster'];
}

/** @ignore */
function __return_empty_string()
{
    return '';
}


/** @ignore */
function get_post_meta($id, $meta_key = '', $single = true)
{
    return false;
}

/** @ignore */
function get_bloginfo($key)
{
    return $GLOBALS['mc4wp_test_bloginfo'][$key] ?? '';
}

/** @ignore */
function get_home_url($blog_id = null, $path = '', $scheme = null)
{
    return $GLOBALS['mc4wp_test_home_url'] ?? 'https://example.com';
}

/** @ignore */
function wp_parse_url($url, $component = -1)
{
    return parse_url($url, $component);
}

/** @ignore */
function is_multisite()
{
    return ! empty($GLOBALS['mc4wp_test_multisite']);
}

/** @ignore */
function get_current_blog_id()
{
    return $GLOBALS['mc4wp_test_blog_id'] ?? 1;
}

/** @ignore */
function sanitize_title($title)
{
    $title = strtolower(trim($title));
    $title = preg_replace('/[^a-z0-9\s-]/', '', $title);
    return trim(preg_replace('/[\s-]+/', '-', $title), '-');
}

/** @ignore */
function __($string, $text_domain = '')
{
    return $string;
}

function esc_html__($string, $text_domain)
{
    return $string;
}

/** @ignore */
function get_post($id)
{
    global $expected_post;

    if (isset($expected_post)) {
        $expected_post->ID = $id;
        return $expected_post;
    }

    return false;
}

/** @ignore */
function mock_post(array $props): WP_Post
{
    $post = new WP_Post();
    $props = array_merge(
        [
            'ID' => 1,
            'post_type' => 'mc4wp-form',
            'post_title' => 'Form Title',
            'post_content' => '',
            'post_status' => 'publish',
        ],
        $props
    );
    foreach ($props as $key => $value) {
        $post->$key = $value;
    }

    return $post;
}

/** @ignore */
function unmock_post()
{
    global $expected_post;
    unset($expected_post);
}

/** @ignore */
function mock_get_post(array $props)
{
    global $expected_post;
    $expected_post = mock_post($props);
}

/** @ignore */
function wp_verify_nonce($nonce, $action)
{
    return true;
}

/** @ignore */
function is_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function get_locale(): string
{
    return 'en_US';
}

/**
 * Straight copy from WP source
 *
 * @ignore
 */
function shortcode_parse_atts($text)
{
    $atts = [];
    $pattern = '/([\w-]+)\s*=\s*"([^"]*)"(?:\s|$)|([\w-]+)\s*=\s*\'([^\']*)\'(?:\s|$)|([\w-]+)\s*=\s*([^\s\'"]+)(?:\s|$)|"([^"]*)"(?:\s|$)|(\S+)(?:\s|$)/';
    $text = preg_replace("/[\x{00a0}\x{200b}]+/u", " ", $text);
    if (preg_match_all($pattern, $text, $match, PREG_SET_ORDER)) {
        foreach ($match as $m) {
            if (!empty($m[1])) {
                $atts[strtolower($m[1])] = stripcslashes($m[2]);
            } elseif (!empty($m[3])) {
                $atts[strtolower($m[3])] = stripcslashes($m[4]);
            } elseif (!empty($m[5])) {
                $atts[strtolower($m[5])] = stripcslashes($m[6]);
            } elseif (isset($m[7]) && strlen($m[7])) {
                $atts[] = stripcslashes($m[7]);
            } elseif (isset($m[8])) {
                $atts[] = stripcslashes($m[8]);
            }
        }

        // Reject any unclosed HTML elements
        foreach ($atts as &$value) {
            if (false !== strpos($value, '<')) {
                if (1 !== preg_match('/^[^<]*+(?:<[^>]*+>[^<]*+)*+$/', $value)) {
                    $value = '';
                }
            }
        }
    } else {
        $atts = ltrim($text);
    }
    return $atts;
}

/**
 * @ignore
 * @var int|false
 */
$mock_wp_next_scheduled = false;

/** @ignore */
function wp_next_scheduled($hook, $args = [])
{
    global $mock_wp_next_scheduled;
    return $mock_wp_next_scheduled;
}

/**
 * @ignore
 * @var array
 */
$mock_scheduled_events = [];

/** @ignore */
function wp_schedule_single_event($timestamp, $hook, $args = [])
{
    global $mock_scheduled_events;
    $mock_scheduled_events[] = [
        'timestamp' => $timestamp,
        'hook'      => $hook,
        'args'      => $args,
    ];

    return true;
}

/**
 * @ignore
 * @var bool
 */
$mock_current_user_can = true;

/** @ignore */
function current_user_can($capability)
{
    global $mock_current_user_can;
    return $mock_current_user_can;
}

/**
 * @ignore
 * @var array
 */
$mock_user_meta = [];

/** @ignore */
function get_user_meta($user_id, $key = '', $single = false)
{
    global $mock_user_meta;
    $meta_key = $user_id . ':' . $key;
    if (isset($mock_user_meta[$meta_key])) {
        return $mock_user_meta[$meta_key];
    }
    return false;
}

/** @ignore */
function update_user_meta($user_id, $meta_key, $meta_value)
{
    global $mock_user_meta;
    $mock_user_meta[$user_id . ':' . $meta_key] = $meta_value;
    return true;
}

/** @ignore */
function wp_get_current_user()
{
    $user     = new stdClass();
    $user->ID = 1;
    return $user;
}

/** @ignore */
function wp_nonce_field($action, $name, $referer = true, $display = true)
{
    $field = '<input type="hidden" name="' . $name . '" value="nonce" />';
    if ($display) {
        echo $field;
    }
    return $field;
}

/** @ignore */
function wp_kses($content, $allowed_html, $allowed_protocols = [])
{
    return $content;
}

/** @ignore */
function wp_strip_all_tags($html)
{
    return strip_tags($html);
}

/** @ignore */
function wp_hash($data, $scheme = 'auth')
{
    return hash_hmac('md5', $data, 'mock-salt-' . $scheme);
}

/** @ignore */
function wp_rand($min, $max)
{
    return rand($min, $max);
}

/** @ignore */
function plugin_basename($file)
{
    return basename($file);
}
