<?php

/**
 * Run by FrenetTest\NoDeprecationTest in a PHP process of its own, so nothing was compiled before the handler below:
 * every E_DEPRECATED, E_USER_DEPRECATED, notice or warning becomes an exception, from the autoloader's files (php-di's
 * src/functions.php) to every class of src/ and a real quote, whose answer goes through EventDispatcher::dispatch()
 * to RequestResultLogger. Prints one JSON line.
 */

declare(strict_types = 1);

set_error_handler(function (int $severity, string $message, string $file, int $line): bool {
    throw new \ErrorException($message, 0, $severity, $file, $line);
});

$root = dirname(__DIR__, 4);
require $root . '/vendor/autoload.php';

$loaded = 0;
$it = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root . '/src', \FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    $relative = substr($file->getPathname(), strlen($root . '/src/'));
    if ($file->getExtension() !== 'php' || strpos($relative, 'app/') === 0) {
        continue;
    }
    $class = 'Frenet\\' . str_replace('/', '\\', substr($relative, 0, -4));
    if (!class_exists($class) && !interface_exists($class) && !trait_exists($class)) {
        throw new \RuntimeException("{$class} did not load from {$relative}");
    }
    $loaded++;
}

$log = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'frenet-no-deprecation-' . getmypid() . '.log';
is_file($log) && unlink($log);

$api = \Frenet\ApiFactory::create('test-token');
$api->config()->debugger()->isEnabled(true);
$api->config()->debugger()->setFilePath(dirname($log))->setFilename(basename($log));

$sent = [];
$stack = \GuzzleHttp\HandlerStack::create(new \GuzzleHttp\Handler\MockHandler([
    new \GuzzleHttp\Psr7\Response(200, [], (string) json_encode(['ShippingSevicesArray' => [[
        'ServiceCode' => '03220', 'ServiceDescription' => 'SEDEX', 'Carrier' => 'Correios',
        'ShippingPrice' => '25.50', 'DeliveryTime' => '3', 'Error' => false,
    ]]])),
]));
$stack->push(\GuzzleHttp\Middleware::history($sent));
\Frenet\Framework\DI\ContainerRepository::getInstance()->set(
    \GuzzleHttp\ClientInterface::class,
    \DI\factory(function () use ($stack) {
        return new \GuzzleHttp\Client(['handler' => $stack]);
    })
);

$result = $api->shipping()->quote()
    ->setSellerPostcode('01001-000')
    ->setRecipientPostcode('20040002')
    ->setShipmentInvoiceValue(100.0)
    ->addShippingItem('SKU-1', 1, 0.5, 10.0, 10.0, 10.0, 'Accessories')
    ->execute();

$services = [];
foreach ($result->getShippingServices() as $service) {
    $services[] = [$service->getServiceCode(), $service->getShippingPrice()];
}

$logged = is_file($log) ? (string) file_get_contents($log) : '';
is_file($log) && unlink($log);

echo json_encode([
    'loaded' => $loaded,
    'services' => $services,
    'requests' => count($sent),
    'path' => $sent ? $sent[0]['request']->getUri()->getPath() : null,
    'dispatched' => strpos($logged, 'SKU-1') !== false,
    'token_logged' => strpos($logged, 'test-token') !== false,
    'php_di' => \Composer\InstalledVersions::getPrettyVersion('php-di/php-di'),
    'tiagosampaio' => class_exists('TiagoSampaio\\DataObject') || interface_exists('TiagoSampaio\\EventObserver\\EventInterface'),
]), "\n";
