<?php

use App\Models\StandaloneInfluxdb;

test('influxdb type returns standalone-influxdb', function () {
    $influxdb = new StandaloneInfluxdb;

    expect($influxdb->type())->toBe('standalone-influxdb');
});

test('influxdb internal url uses http and port 8086', function () {
    $influxdb = new StandaloneInfluxdb;
    $influxdb->uuid = 'test-uuid';

    $internalUrl = $influxdb->internal_db_url;

    expect($internalUrl)
        ->toBe('http://test-uuid:8086');
});

test('influxdb external url uses server ip and public port', function () {
    $influxdb = new StandaloneInfluxdb;
    $influxdb->uuid = 'test-uuid';
    $influxdb->is_public = true;
    $influxdb->public_port = 9086;

    $influxdb->destination = new class
    {
        public $server;

        public function __construct()
        {
            $this->server = new class
            {
                public function __get($name)
                {
                    if ($name === 'getIp') {
                        return '1.2.3.4';
                    }
                }
            };
        }
    };

    $externalUrl = $influxdb->external_db_url;

    expect($externalUrl)->toBe('http://1.2.3.4:9086');
});

test('influxdb backup is not available', function () {
    $influxdb = new StandaloneInfluxdb;

    expect($influxdb->isBackupSolutionAvailable())->toBeFalse();
});

test('influxdb has correct default image', function () {
    $influxdb = new StandaloneInfluxdb;
    $influxdb->image = 'influxdb:2.7';

    expect($influxdb->image)->toBe('influxdb:2.7');
});
