<?php

use PHPUnit\Framework\TestCase;

/**
 * Class SureFormsIntegrationTest
 *
 * @covers MC4WP_SureForms_Integration
 */
class SureFormsIntegrationTest extends TestCase
{
    /**
     * @param array $options
     * @return MC4WP_SureForms_Integration&\PHPUnit\Framework\MockObject\MockObject
     */
    private function create_integration(array $options = [])
    {
        return $this->getMockBuilder(MC4WP_SureForms_Integration::class)
            ->setConstructorArgs(['sureforms', $options])
            ->onlyMethods(['subscribe', 'get_log'])
            ->getMock();
    }

    /**
     * @param string $slug
     * @param string $label
     * @return string
     */
    private function field_name($slug, $label = 'Some label')
    {
        return 'srfm-input-ab12cd34-lbl-' . rtrim(base64_encode($label), '=') . '-' . $slug;
    }

    public function test_subscribes_when_checkbox_was_checked()
    {
        $integration = $this->create_integration();
        $integration->expects($this->once())
            ->method('subscribe')
            ->with(['EMAIL' => 'ada@example.com', 'FNAME' => 'Ada', 'LNAME' => 'Lovelace', 'PHONE' => '123'], 7)
            ->willReturn(true);

        self::assertTrue($integration->process(1, 7, [
            'form-id'                       => '7',
            $this->field_name('first-name') => 'Ada',
            $this->field_name('last-name')  => 'Lovelace',
            $this->field_name('email')      => 'ada@example.com',
            $this->field_name('mc4wp-phone') => '123',
            '_mc4wp_subscribe_sureforms'    => '1',
        ]));
    }

    public function test_does_not_subscribe_when_checkbox_was_not_checked()
    {
        $integration = $this->create_integration();
        $integration->expects($this->never())->method('subscribe');

        $fields = [$this->field_name('email') => 'ada@example.com'];
        self::assertFalse($integration->process(1, 7, $fields));
        self::assertFalse($integration->process(1, 7, $fields + ['_mc4wp_subscribe_sureforms' => '0']));
    }

    public function test_subscribes_without_checkbox_when_implicit()
    {
        $integration = $this->create_integration(['implicit' => 1]);
        $integration->expects($this->once())
            ->method('subscribe')
            ->with(['EMAIL' => 'ada@example.com'], 7)
            ->willReturn(true);

        self::assertTrue($integration->process(0, 7, [$this->field_name('email') => 'ada@example.com']));
    }

    public function test_finds_email_when_fields_have_no_slug()
    {
        $integration = $this->create_integration(['implicit' => 1]);
        $integration->expects($this->once())
            ->method('subscribe')
            ->with(['EMAIL' => 'ada@example.com'], 7)
            ->willReturn(true);

        self::assertTrue($integration->process(1, 7, [
            $this->field_name('', 'Email')   => 'ada@example.com',
            $this->field_name('', 'Message') => 'Hello',
        ]));
    }

    public function test_logs_warning_when_there_is_no_email()
    {
        $log = $this->getMockBuilder(stdClass::class)->addMethods(['warning'])->getMock();
        $log->expects($this->once())->method('warning');

        $integration = $this->create_integration(['implicit' => 1]);
        $integration->method('get_log')->willReturn($log);
        $integration->expects($this->never())->method('subscribe');

        self::assertFalse($integration->process(1, 7, [$this->field_name('message') => 'Hello']));
    }

    public function test_get_lists_uses_the_submitted_form_data()
    {
        $integration = $this->create_integration(['implicit' => 1, 'lists' => ['a', 'b']]);
        $lists       = null;
        $integration->method('subscribe')->willReturnCallback(function () use ($integration, &$lists) {
            $lists = $integration->get_lists();
            return true;
        });

        $integration->process(1, 7, [
            $this->field_name('email') => 'ada@example.com',
            '_mc4wp_lists'             => 'b,not-selected',
        ]);

        self::assertSame(['b'], $lists);
        self::assertSame(['a', 'b'], $integration->get_lists());
    }
}
