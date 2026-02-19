<?php

/*
    |--------------------------------------------------------------------------
    | Queue Types
    |--------------------------------------------------------------------------
    |

    */

return [

    'vanilla' => [
        'name'             => 'Vanilla',
        'item_consume'     => false,
        'character_submit' => false,
        'image_upload'     => false,
    ],
    'item_submit' //this name is a bit misleading but i don't want to just do "item" or something
              => [
        'name'             => 'Item Submission',
        'item_consume'     => false,
        'character_submit' => false,
        'image_upload'     => true,
    ],
];
