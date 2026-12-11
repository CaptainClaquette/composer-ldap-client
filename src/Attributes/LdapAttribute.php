<?php

namespace hakuryo\ldap\Attributes;

use Attribute;

#[Attribute(Attribute::TARGET_PROPERTY)]
final class LdapAttribute
{
    public readonly array $names;

    public function __construct(string $name, string ...$fallbacks)
    {
        $this->names = [$name, ...$fallbacks];
    }
}