<?php

declare(strict_types = 1);

namespace TypeSchema\Model;

use PSX\Schema\Attribute\DerivedType;
use PSX\Schema\Attribute\Description;
use PSX\Schema\Attribute\Discriminator;

#[Description('The abstract base type for all property definitions within a struct or collection.')]
#[Discriminator('type')]
#[DerivedType(AnyPropertyType::class, 'any')]
#[DerivedType(ArrayPropertyType::class, 'array')]
#[DerivedType(BooleanPropertyType::class, 'boolean')]
#[DerivedType(GenericPropertyType::class, 'generic')]
#[DerivedType(IntegerPropertyType::class, 'integer')]
#[DerivedType(MapPropertyType::class, 'map')]
#[DerivedType(NumberPropertyType::class, 'number')]
#[DerivedType(ReferencePropertyType::class, 'reference')]
#[DerivedType(StringPropertyType::class, 'string')]
abstract class PropertyType implements \JsonSerializable, \PSX\Record\RecordableInterface
{
    #[Description('Indicates whether this property is deprecated and should no longer be used.')]
    protected ?bool $deprecated = null;
    #[Description('Documentation explaining the purpose and usage of this property.')]
    protected ?string $description = null;
    #[Description('Indicates whether this property accepts a null value.')]
    protected ?bool $nullable = null;
    #[Description('The discriminator value used to identify the specific property type.')]
    protected ?string $type = null;
    public function setDeprecated(?bool $deprecated): void
    {
        $this->deprecated = $deprecated;
    }
    public function getDeprecated(): ?bool
    {
        return $this->deprecated;
    }
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }
    public function getDescription(): ?string
    {
        return $this->description;
    }
    public function setNullable(?bool $nullable): void
    {
        $this->nullable = $nullable;
    }
    public function getNullable(): ?bool
    {
        return $this->nullable;
    }
    public function setType(?string $type): void
    {
        $this->type = $type;
    }
    public function getType(): ?string
    {
        return $this->type;
    }
    /**
     * @return \PSX\Record\RecordInterface<mixed>
     */
    public function toRecord(): \PSX\Record\RecordInterface
    {
        /** @var \PSX\Record\Record<mixed> $record */
        $record = new \PSX\Record\Record();
        $record->put('deprecated', $this->deprecated);
        $record->put('description', $this->description);
        $record->put('nullable', $this->nullable);
        $record->put('type', $this->type);
        return $record;
    }
    public function jsonSerialize(): object
    {
        return (object) $this->toRecord()->getAll();
    }
}

