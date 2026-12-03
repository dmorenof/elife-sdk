<?php

declare(strict_types=1);

namespace ElifeSDK\Enums\People\ById\Get\AllOfResponse\EmailAddressesItem;

enum EmailAddressesItemAccessEnum: string
{
    case Public_ = 'public';
    case Restricted = 'restricted';
}
