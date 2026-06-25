<?php

return [
    'host' => env('MQTT_HOST', 'eqiww.cloud.shiftr.io'),
    'port' => env('MQTT_PORT', 1883),
    'username' => env('MQTT_USERNAME', 'eqiww'),
    'password' => env('MQTT_PASSWORD', 'sandinyaapa'),
    'client_id' => env('MQTT_CLIENT_ID', 'laravel_client'),

    'topics' => [
        'sensor_suhu'     => env('MQTT_TOPIC_SENSOR_SUHU', 'eqiww/sensor/suhu'),
        'sensor_humid'    => env('MQTT_TOPIC_SENSOR_HUMID', 'eqiww/sensor/kelembapan'),
        'device_status'   => env('MQTT_TOPIC_DEVICE_STATUS', 'eqiww/device/status'),
        'servo_status'    => env('MQTT_TOPIC_SERVO_STATUS', 'eqiww/servo/status'),
        'lcd_message'     => env('MQTT_TOPIC_LCD_MESSAGE', 'eqiww/lcd/message'),
        'servo_control'   => env('MQTT_TOPIC_SERVO_CONTROL', 'eqiww/servo/control'),
    ],
];
