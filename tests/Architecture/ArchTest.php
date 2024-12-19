<?php

arch('A pasta app/enums deve aceitar somente emums')
    ->expect('App\Enums')
    ->toBeEnums();

arch('A pasta app/interfaces deve aceitar somente interfaces')
    ->expect('App\Interfaces')
    ->toBeInterfaces();

arch('Não deve haver uso de dump em produção')
    ->expect('App')
    ->not->toUse(['dd', 'dump', 'die']);