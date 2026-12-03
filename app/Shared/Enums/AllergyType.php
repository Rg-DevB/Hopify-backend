<?php

namespace App\Shared\Enums;

enum AllergyType: string
{
    case Medication = 'medication';
    case Food = 'food';
    case Environmental = 'environmental';
    case Latex = 'latex';
    case Other = 'other';
}
