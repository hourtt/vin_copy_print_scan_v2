<?php

namespace App\Enums;

enum CatalogContinuationFailure
{
    case UnavailableSnapshot;
    case InvalidScope;
}
