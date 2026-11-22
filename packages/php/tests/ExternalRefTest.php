<?php

declare(strict_types=1);

namespace Imzala\Tests;

use Imzala\Client\Model\ApiV1DemandsIdExternalRefPatch200ResponseData;
use Imzala\ErrorCodes;
use Imzala\ImzalaClient;
use Imzala\ImzalaException;
use Imzala\ImzalaRateLimitException;
use Imzala\Tests\Support\LocalHttpServer;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * API 1.18.0 tracking number (external_ref), checked on the wire against a
 * local HTTP server: PATCH path and body, the list filter, the create body and
 * that the PATCH is never retried.
 */
final class ExternalRefTest extends TestCase
{
    private const DEMAND = '11111111-1111-4111-8111-111111111111';
    private const REF = 'SIP-2026-00042';

    /** @var list<LocalHttpServer> */
    private array $servers = [];

    protected function tearDown(): void
    {
        foreach ($this->servers as $server) {
            $server->stop();
        }
        $this->servers = [];
    }

    /** @param list<array{status:int, body:mixed, headers?:array<string,string>}> $replies */
    private function server(array $replies): LocalHttpServer
    {
        $server = new LocalHttpServer($replies);
        $this->servers[] = $server;
        return $server;
    }

    private static function client(LocalHttpServer $server): ImzalaClient
    {
        return new ImzalaClient('imz_test', $server->baseUrl, 5.0, 2, 1);
    }

    /** @return array{status:int, body:mixed} */
    private static function ok(mixed $data, int $status = 200): array
    {
        return ['status' => $status, 'body' => ['success' => true, 'data' => $data]];
    }

    public function testUpdateExternalRefPatchesOnlyExternalRef(): void
    {
        $srv = $this->server([self::ok(['id' => self::DEMAND, 'external_ref' => self::REF])]);
        $result = self::client($srv)->demands()->updateExternalRef(self::DEMAND, self::REF);
        $this->assertInstanceOf(ApiV1DemandsIdExternalRefPatch200ResponseData::class, $result);
        $this->assertSame(self::REF, $result->getExternalRef());
        $req = $srv->requests()[0];
        $this->assertSame('PATCH', $req['method']);
        $this->assertSame('/api/v1/demands/' . self::DEMAND . '/external-ref', $req['uri']);
        $this->assertSame(['external_ref' => self::REF], json_decode($req['body'], true));
    }

    public function testNullClearsTheValue(): void
    {
        $srv = $this->server([self::ok(['id' => self::DEMAND, 'external_ref' => null])]);
        self::client($srv)->demands()->updateExternalRef(self::DEMAND, null);
        $this->assertSame(['external_ref' => null], json_decode($srv->requests()[0]['body'], true));
    }

    /** @return iterable<string, array{string}> */
    public static function codes(): iterable
    {
        yield 'invalid' => ['EXTERNAL_REF_INVALID'];
        yield 'too long' => ['EXTERNAL_REF_TOO_LONG'];
    }

    #[DataProvider('codes')]
    public function testRaisesTheCodedError(string $code): void
    {
        $srv = $this->server([['status' => 400, 'body' => ['success' => false, 'error' => 'x', 'code' => $code]]]);
        try {
            self::client($srv)->demands()->updateExternalRef(self::DEMAND, self::REF);
            $this->fail('expected ImzalaException');
        } catch (ImzalaException $e) {
            $this->assertSame($code, $e->getErrorCode());
        }
        $this->assertCount(1, $srv->requests());
    }

    #[DataProvider('codes')]
    public function testErrorCodesAreCatalogued(string $code): void
    {
        $text = ErrorCodes::describe($code);
        $this->assertIsString($text);
        $this->assertStringContainsString('Takip numarası', $text);
        $this->assertStringNotContainsString('—', $text);
    }

    public function testListSendsTheFilterOnlyWhenSet(): void
    {
        $empty = self::ok(['demands' => [], 'pagination' => ['page' => 1, 'limit' => 20, 'total' => 0]]);
        $srv = $this->server([$empty, $empty]);
        self::client($srv)->demands()->list(externalRef: self::REF);
        self::client($srv)->demands()->list();
        parse_str((string) parse_url($srv->requests()[0]['uri'], PHP_URL_QUERY), $first);
        parse_str((string) parse_url($srv->requests()[1]['uri'], PHP_URL_QUERY), $second);
        $this->assertSame(self::REF, $first['external_ref'] ?? null);
        $this->assertArrayNotHasKey('external_ref', $second);
    }

    public function testListKeepsEveryOtherFilterInItsOwnSlot(): void
    {
        $empty = self::ok(['demands' => [], 'pagination' => ['page' => 3, 'limit' => 50, 'total' => 0]]);
        $srv = $this->server([$empty]);
        self::client($srv)->demands()->list(status: 'PENDING', templateId: 't1', page: 3, limit: 50, archived: 'exclude', externalRef: self::REF);
        parse_str((string) parse_url($srv->requests()[0]['uri'], PHP_URL_QUERY), $q);
        $this->assertSame('PENDING', $q['status'] ?? null);
        $this->assertSame('t1', $q['template_id'] ?? null);
        $this->assertSame('3', $q['page'] ?? null);
        $this->assertSame('50', $q['limit'] ?? null);
        $this->assertSame('exclude', $q['archived'] ?? null);
        $this->assertSame(self::REF, $q['external_ref'] ?? null);
    }

    public function testCreateSendsExternalRefInTheBody(): void
    {
        $srv = $this->server([self::ok(['id' => self::DEMAND, 'external_ref' => self::REF], 201)]);
        self::client($srv)->demands()->create(['template_id' => 't1', 'party_mapping' => [], 'external_ref' => self::REF]);
        $this->assertSame(self::REF, json_decode($srv->requests()[0]['body'], true)['external_ref'] ?? null);
    }

    public function testRateLimitedPatchIsNotRetried(): void
    {
        $srv = $this->server([
            [
                'status' => 429,
                'body' => ['success' => false, 'error' => 'Çok fazla istek', 'code' => 'RATE_LIMIT_EXCEEDED'],
                'headers' => ['Retry-After' => '0'],
            ],
            self::ok([]),
        ]);
        try {
            self::client($srv)->demands()->updateExternalRef(self::DEMAND, self::REF);
            $this->fail('expected ImzalaRateLimitException');
        } catch (ImzalaRateLimitException) {
        }
        $this->assertCount(1, $srv->requests());
    }
}
