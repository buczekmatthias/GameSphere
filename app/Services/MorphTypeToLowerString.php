<?php

namespace App\Services;

use App\Enum\DiscussableType;
use App\Enum\ReportableType;

final class MorphTypeToLowerString
{
    public static function getTransformedString(string $type, string $enum): ReportableType|DiscussableType
    {
        return $enum::from(strtolower(class_basename($type)));
    }
}
