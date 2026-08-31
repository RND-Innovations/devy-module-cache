<?php

return [

    'cache' => [

        'order' => 1,
        'label' => 'Cache',
        'info' => 'Turn On/Off caching on your website.',

        'fields' => [

            '_cache' => [
                'type' => 'separator',
                'icon' => 'database',
                'label' => 'Site Cache',
                'text' => 'Control HTML page caching for your website.',
                'stores_value' => false,
            ],

            'cache' => [
                'path' => 'site.cache',
                'type' => 'checkbox',
                'label' => 'Enable Page Cache',
                'hint' => 'When enabled, generated HTML pages may be cached to improve website performance.',
                'default' => true,
            ],

        ],

    ],

];