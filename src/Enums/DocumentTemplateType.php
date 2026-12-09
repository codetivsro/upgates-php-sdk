<?php

declare(strict_types=1);

namespace Codetiv\Upgates\Sdk\Enums;

enum DocumentTemplateType: string
{
    case Order = 'order';
    case Invoice = 'invoice';
    case CreditNote = 'creditNote';
    case Receipt = 'receipt';
    case Custom = 'custom';
}
