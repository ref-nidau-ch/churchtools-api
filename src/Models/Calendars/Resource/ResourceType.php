<?php

namespace CTApi\Models\Calendars\Resource;

use CTApi\Models\AbstractModel;
use CTApi\Traits\Model\FillWithData;

class ResourceType extends AbstractModel
{
    use FillWithData;

    protected ?string $name = null;
    protected ?string $namePlural = null;
    protected ?string $nameTranslated = null;
    protected ?string $namePluralTranslated = null;
    protected ?string $sortKey = null;
    protected ?string $campusId = null;

    /**
     * @param string|null $id
     * @return ResourceType
     */
    public function setId(?string $id): ResourceType
    {
        $this->id = $id;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getName(): ?string
    {
        return $this->name;
    }

    /**
     * @param string|null $name
     * @return ResourceType
     */
    public function setName(?string $name): ResourceType
    {
        $this->name = $name;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getNamePlural(): ?string
    {
        return $this->namePlural;
    }

    /**
     * @param string|null $namePlural
     * @return ResourceType
     */
    public function setNamePlural(?string $namePlural): ResourceType
    {
        $this->namePlural = $namePlural;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getNameTranslated(): ?string
    {
        return $this->nameTranslated;
    }

    /**
     * @param string|null $nameTranslated
     * @return ResourceType
     */
    public function setNameTranslated(?string $nameTranslated): ResourceType
    {
        $this->nameTranslated = $nameTranslated;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getNamePluralTranslated(): ?string
    {
        return $this->namePluralTranslated;
    }

    /**
     * @param string|null $namePluralTranslated
     * @return ResourceType
     */
    public function setNamePluralTranslated(?string $namePluralTranslated): ResourceType
    {
        $this->namePluralTranslated = $namePluralTranslated;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getSortKey(): ?string
    {
        return $this->sortKey;
    }

    /**
     * @param string|null $sortKey
     * @return ResourceType
     */
    public function setSortKey(?string $sortKey): ResourceType
    {
        $this->sortKey = $sortKey;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getCampusId(): ?string
    {
        return $this->campusId;
    }

    /**
     * @param string|null $campusId
     * @return ResourceType
     */
    public function setCampusId(?string $campusId): ResourceType
    {
        $this->campusId = $campusId;
        return $this;
    }
}
