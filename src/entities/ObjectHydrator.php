<?php

namespace hakuryo\ldap\entities;

use hakuryo\ldap\Attributes\LdapAttribute;
use ReflectionClass;
use ReflectionNamedType;
use ReflectionProperty;
use stdClass;

final class ObjectHydrator
{
    public static function hydrate(stdClass $entry, string $className): object
    {
        $reflection = new ReflectionClass($className);
        $object = $reflection->newInstanceWithoutConstructor();
        $attributes = array_change_key_case(get_object_vars($entry), CASE_LOWER);

        foreach ($reflection->getProperties() as $property) {
            if ($property->isStatic() || $property->isReadOnly()) {
                continue;
            }

            foreach (self::getLdapAttributeNames($property) as $ldapName) {
                if (!array_key_exists($ldapName, $attributes)) {
                    continue;
                }
                $value = self::normalizeValue($attributes[$ldapName], $property);
                $property->setValue($object, $value);
                break;
            }
        }
        return $object;
    }

    private static function getLdapAttributeNames(ReflectionProperty $property): array
    {
        $attributes = $property->getAttributes(
            LdapAttribute::class
        );

        if (!empty($attributes)) {
            return array_map('strtolower', $attributes[0]->newInstance()->names);
        }

        return [strtolower($property->getName())];
    }

    private static function normalizeValue(mixed $value, ReflectionProperty $property): mixed
    {
        $type = $property->getType();

        if ($type instanceof ReflectionNamedType
            && $type->getName() === 'array'
            && !is_array($value)
        ) {
            return [$value];
        }

        return $value;
    }
}