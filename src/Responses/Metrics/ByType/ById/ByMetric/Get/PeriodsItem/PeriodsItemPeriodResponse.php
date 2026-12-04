<?php

declare(strict_types=1);

namespace ElifeSDK\Responses\Metrics\ByType\ById\ByMetric\Get\PeriodsItem;

final class PeriodsItemPeriodResponse extends \SDKGenerator\Runtime\OneOf
{
    protected const array TYPES = ['string', 'string'];
    protected const array BRANCH_SCHEMAS = [
        [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[0-9]{4}-[0-9]{2}$',
            ],
        ],
        [
            'kind' => 'string',
            'rules' => [
                'pattern' => '^[0-9]{4}-[0-9]{2}-[0-9]{2}$',
            ],
        ],
    ];
    protected const array SCHEMA_DEFINITIONS = [];
}
