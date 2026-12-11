<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Devtools_model::class, function (Faker\Generator $faker) {
    $xcode = $faker->randomElement(['15.4', '16.0', '16.2', '16.3']);
    $installed = $faker->boolean(60);

    return [
        'cli_tools' => $installed ? $faker->randomElement(['15.3.0.0.1.1708646388', '16.0.0.0.1.1724870826']) : '',
        'dashcode_version' => '',
        'devtools_path' => $installed ? '/Applications/Xcode.app' : '',
        'devtools_version' => $installed ? $xcode : '',
        'instruments_version' => $installed ? $xcode : '',
        'interface_builder_version' => $installed ? $xcode : '',
        'ios_sdks' => $installed ? $faker->randomElement(['17.5', '18.0', '18.2']) : '',
        'ios_simulator_sdks' => $installed ? $faker->randomElement(['17.5', '18.0', '18.2']) : '',
        'macos_sdks' => $installed ? $faker->randomElement(['14.5', '15.0', '15.2']) : '',
        'tvos_sdks' => $installed ? $faker->randomElement(['17.5', '18.0']) : '',
        'tvos_simulator_sdks' => $installed ? $faker->randomElement(['17.5', '18.0']) : '',
        'watchos_sdks' => $installed ? $faker->randomElement(['10.5', '11.0']) : '',
        'watchos_simulator_sdks' => $installed ? $faker->randomElement(['10.5', '11.0']) : '',
        'xcode_version' => $installed ? $xcode : '',
        'xquartz' => $faker->boolean(20) ? '2.8.5' : '',
        'ipados_sdks' => $installed ? $faker->randomElement(['17.5', '18.0', '18.2']) : '',
        'ipados_simulator_sdks' => $installed ? $faker->randomElement(['17.5', '18.0', '18.2']) : '',
    ];
});
