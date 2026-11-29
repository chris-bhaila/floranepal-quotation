<?php

namespace App\Enums;

enum QuoteInquiryStatus: string
{
    case Pending = 'pending';
    case Contacted = 'contacted';
    case Canceled = 'canceled';
}
