<?php

declare(strict_types=1);

namespace Zeny\Tests\Laravel;

use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Testing\TestResponse;
use LogicException;
use Symfony\Component\HttpFoundation\Response;
use Zeny\Laravel\Middleware\VerifyShopifyWebhook;

final class VerifyShopifyWebhookTest extends LaravelTestCase
{
    private const BODY = '{"id":820982911946154508,"name":"#1001","total_price":"150000.00","currency":"IDR"}';

    /** @param  Router  $router */
    protected function defineRoutes($router): void
    {
        $router->post('/shopify', fn (Request $request): array => ['name' => VerifyShopifyWebhook::order($request)['name']])->middleware('zeny.shopify');
        $router->post('/unguarded', fn (Request $request): array => VerifyShopifyWebhook::order($request));
    }

    private function sign(string $body, string $secret = 'shpss_secret'): string
    {
        return base64_encode(hash_hmac('sha256', $body, $secret, true));
    }

    /** @return TestResponse<Response> */
    private function deliver(string $body, ?string $signature): TestResponse
    {
        $server = ['CONTENT_TYPE' => 'application/json'] + ($signature === null ? [] : ['HTTP_X_SHOPIFY_HMAC_SHA256' => $signature]);

        return $this->call('POST', '/shopify', [], [], [], $server, $body);
    }

    protected function setUp(): void
    {
        parent::setUp();
        config(['zeny.shopify_webhook_secret' => 'shpss_secret']);
    }

    public function test_a_signed_request_reaches_the_route_with_the_order(): void
    {
        $this->deliver(self::BODY, $this->sign(self::BODY))->assertOk()->assertJsonPath('name', '#1001');
    }

    public function test_a_wrong_signature_gets_401(): void
    {
        $this->deliver(self::BODY, $this->sign(self::BODY, 'other'))->assertStatus(401);
    }

    public function test_a_wrong_signature_names_the_code(): void
    {
        $this->deliver(self::BODY, $this->sign(self::BODY, 'other'))->assertJsonPath('error.code', 'signature_mismatch');
    }

    public function test_a_missing_header_gets_401(): void
    {
        $this->deliver(self::BODY, null)->assertStatus(401);
    }

    public function test_a_missing_secret_is_thrown_never_accepted(): void
    {
        config(['zeny.shopify_webhook_secret' => null]);
        $this->withoutExceptionHandling();
        $this->expectException(\InvalidArgumentException::class);

        $this->deliver(self::BODY, $this->sign(self::BODY));
    }

    public function test_reading_the_order_outside_the_middleware_throws(): void
    {
        $this->withoutExceptionHandling();
        $this->expectException(LogicException::class);

        $this->call('POST', '/unguarded');
    }
}
