<?php

namespace App\Data;

final readonly class PayerData
{
    public function __construct(
        public string $name,
        public string $inn,
        public string $kpp,
        public string $address,
        public string $email,
        public bool $isFictional,
        public string $note,
    ) {}
}
