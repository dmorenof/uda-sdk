<?php
declare(strict_types=1);

namespace SdkTests;

use SDKGenerator\Runtime\Security\SecurityCredentials;
use GuzzleHttp\Client as Guzzle;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use UdaSDK\Api\Backoffice\V1\CreateToken;
use UdaSDK\Api\Integration\V2\Cadastral\Reference;
use UdaSDK\Api\Integration\V2\Comparables\Search\Basic as Comparables;
use UdaSDK\Api\Integration\V3\Valuation\Simple as Valuation;
use UdaSDK\Configuration;
use UdaSDK\DTOs\CadastralOutput;
use UdaSDK\DTOs\ComparableBasic;
use UdaSDK\DTOs\TokenResponse;
use UdaSDK\DTOs\ValuationResult;
use UdaSDK\GetParams\Api\Integration\V2\Cadastral\Reference as ReferenceParams;
use UdaSDK\GetParams\Api\Integration\V2\Comparables\Search\Basic as ComparablesParams;
use UdaSDK\GetParams\Api\Integration\V3\Valuation\Simple as ValuationParams;
use UdaSDK\Enums\Api\Integration\V3\Valuation\Simple\Get\Query\PriceBasisEnum;
use UdaSDK\PulseAPISDK;

/** Offline: requests go to a Guzzle mock, so the URL, headers and decoded answers are checked without the live service. */
final class OperationsTest extends TestCase
{
    /** @var list<RequestInterface> */
    private array $sent = [];

    /** @param list<Response> $responses */
    private function configure(array $responses, array $credentials): void
    {
        $this->sent = [];
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::mapRequest(function (RequestInterface $request): RequestInterface {
            $this->sent[] = $request;
            return $request;
        }));
        $configuration = new Configuration();
        $configuration->httpClient = new Guzzle(['handler' => $stack, 'http_errors' => false]);
        $configuration->securityCredentials = new SecurityCredentials($credentials);
        PulseAPISDK::configure($configuration);
    }

    private static function json(array $body): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], json_encode($body, JSON_THROW_ON_ERROR));
    }

    public function testTokenIsRequestedWithConsumerCredentials(): void
    {
        $this->configure([self::json(['access_token' => 'a', 'refresh_token' => 'r', 'token_type' => 'Bearer', 'expires_in' => 3600])], ['ConsumerId' => 'id-1', 'ConsumerSecret' => 'secret-1']);

        $token = CreateToken::post();

        self::assertInstanceOf(TokenResponse::class, $token);
        self::assertSame('a', $token->access_token);
        self::assertSame(3600, $token->expires_in);
        self::assertSame('POST', $this->sent[0]->getMethod());
        self::assertSame('https://api.urbandataanalytics.com/api/backoffice/v1/create-token', (string) $this->sent[0]->getUri());
        self::assertSame('id-1', $this->sent[0]->getHeaderLine('x-consumer-id'));
        self::assertSame('secret-1', $this->sent[0]->getHeaderLine('x-consumer-secret'));
    }

    public function testValuationSendsQueryAndBearerToken(): void
    {
        $this->configure([self::json(['method' => 'ECO', 'avm_value' => 250000.5, 'avm_value_pm2' => 2500, 'comparables' => [], 'asset' => [], 'execution_ts' => 1.5, 'version' => '3'])], ['BearerToken' => 'tok']);

        $params = new ValuationParams();
        $params->lat = 40.458202;
        $params->lon = -3.69779;
        $params->area = 100;
        $params->price_basis = PriceBasisEnum::Closing;
        $valuation = Valuation::get($params);

        self::assertInstanceOf(ValuationResult::class, $valuation);
        self::assertSame(250000.5, $valuation->avm_value);
        self::assertSame('Bearer tok', $this->sent[0]->getHeaderLine('Authorization'));
        parse_str($this->sent[0]->getUri()->getQuery(), $query);
        ksort($query);
        self::assertSame(['area' => '100', 'lat' => '40.458202', 'lon' => '-3.69779', 'price_basis' => 'closing'], $query);
        self::assertSame('/api/integration/v3/valuation/simple', $this->sent[0]->getUri()->getPath());
    }

    public function testCadastralReferenceDecodesNullableFields(): void
    {
        $this->configure([self::json(['cadastral_reference' => '1687710VK4718F0081FH', 'valuation_sale' => null, 'id_address_' => 12])], ['APIKeyHeader' => 'master-key']);

        $params = new ReferenceParams();
        $params->reference = '1687710VK4718F0081FH';
        $cadastre = Reference::get($params);

        self::assertInstanceOf(CadastralOutput::class, $cadastre);
        self::assertSame('1687710VK4718F0081FH', $cadastre->cadastral_reference);
        self::assertNull($cadastre->valuation_sale);
        self::assertSame('master-key', $this->sent[0]->getHeaderLine('Authorization'));
    }

    public function testComparablesAreATypedCollection(): void
    {
        $this->configure([self::json([
            'query_params' => [], 'query_asset' => null, 'message' => 'ok', 'code' => 200,
            'pagination' => ['num_results' => 1, 'page_current' => 1, 'total_count' => 1, 'page_count' => 1],
            'results' => [['id' => 'A-1', 'last_price' => 199000, 'n_rooms' => 3, 'location' => ['type' => 'Point', 'coordinates' => [-3.7, 40.4]]]],
        ])], ['BearerToken' => 'tok']);

        $params = new ComparablesParams();
        $params->lat = 40.4;
        $params->lon = -3.7;
        $result = Comparables::get($params);

        self::assertNotNull($result->results);
        self::assertCount(1, $result->results);
        $first = $result->results[0];
        self::assertInstanceOf(ComparableBasic::class, $first);
        self::assertSame(3, $first->n_rooms);
        self::assertSame(1, $result->pagination?->total_count);
    }
}
