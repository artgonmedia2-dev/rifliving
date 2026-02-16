<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\ListingController as BaseListingController;
use Illuminate\Http\Request;

class ListingController extends BaseListingController
{
    // Inherits all logic from base, but now uses v1 standard v1 responses through inheritance of traits if applicable
    // Or we can explicitly override if we need v1 specific formatting
}
