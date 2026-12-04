<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use SDKGenerator\Runtime\Security\SecurityCredentials;
use UdaSDK\Api\Backoffice\V1\CreateToken;
use UdaSDK\Api\Integration\V3\Valuation\Simple as Valuation;
use UdaSDK\Configuration;
use UdaSDK\GetParams\Api\Integration\V3\Valuation\Simple as ValuationParams;
use UdaSDK\PulseAPISDK;

// 1. Access token from your consumer id and secret (valid about one hour).
$configuration = new Configuration();
$configuration->securityCredentials = new SecurityCredentials([
    'ConsumerId' => getenv('UDA_CONSUMER_ID') ?: '',
    'ConsumerSecret' => getenv('UDA_CONSUMER_SECRET') ?: '',
]);
PulseAPISDK::configure($configuration);
$token = CreateToken::post();

// 2. Value an asset with it.
$configuration->securityCredentials = new SecurityCredentials(['BearerToken' => (string) $token->access_token]);
PulseAPISDK::configure($configuration);

$params = new ValuationParams();
$params->address = 'CALLE HUESCA 27, MADRID';
$params->area = 100;
$params->rooms = 3;
$valuation = Valuation::get($params);

echo json_encode($valuation), "\n";
