<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Ios_devices_model::class, function (Faker\Generator $faker) {
    $devices = [
        ['class' => 'iPhone', 'family' => 'iPhone16,2', 'product' => 'iPhone16,2', 'fw' => '22D72'],
        ['class' => 'iPhone', 'family' => 'iPhone15,2', 'product' => 'iPhone15,2', 'fw' => '21E236'],
        ['class' => 'iPad', 'family' => 'iPad14,1', 'product' => 'iPad14,1', 'fw' => '21E236'],
        ['class' => 'iPad', 'family' => 'iPad13,18', 'product' => 'iPad13,18', 'fw' => '21E236'],
        ['class' => 'Apple Watch', 'family' => 'Watch6,14', 'product' => 'Watch6,14', 'fw' => '21T576'],
    ];
    $d = $faker->randomElement($devices);
    $sw = $faker->randomElement(['17.5.1', '18.1', '18.2', '18.3']);

    return [
        'prefpath' => '/Users/demo/Library/Preferences/com.apple.iTunes.plist',
        'build_version' => $d['fw'],
        'connected' => $faker->boolean(30) ? 'True' : 'False',
        'device_class' => $d['class'],
        'family_id' => $d['family'],
        'firmware_version' => $d['fw'],
        'firmware_version_string' => $sw,
        'software_version' => $sw,
        'ios_id' => strtoupper($faker->bothify('????????-????-????-????-????????????')),
        'product_type' => $d['product'],
        'region_info' => $faker->randomElement(['LL/A', 'B/A', 'ZP/A']),
        'serial' => strtoupper($faker->bothify('F2L????????')),
        'use_count' => $faker->numberBetween(1, 40),
        'imei' => $d['class'] === 'iPhone' ? $faker->numerify('35##############') : '',
        'meid' => $d['class'] === 'iPhone' ? strtoupper($faker->bothify('A############')) : '',
    ];
});
