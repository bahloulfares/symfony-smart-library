<?php

namespace Symfony\Config\Ai\Store\PineconeConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SetupOptionsConfig 
{
    private $dimension;
    private $metric;
    private $cloud;
    private $region;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function dimension($value): static
    {
        $this->_usedProperties['dimension'] = true;
        $this->dimension = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|'cosine'|'euclidean'|'dotproduct' $value
     * @return $this
     */
    public function metric($value): static
    {
        $this->_usedProperties['metric'] = true;
        $this->metric = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function cloud($value): static
    {
        $this->_usedProperties['cloud'] = true;
        $this->cloud = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function region($value): static
    {
        $this->_usedProperties['region'] = true;
        $this->region = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('dimension', $config)) {
            $this->_usedProperties['dimension'] = true;
            $this->dimension = $config['dimension'];
            unset($config['dimension']);
        }

        if (array_key_exists('metric', $config)) {
            $this->_usedProperties['metric'] = true;
            $this->metric = $config['metric'];
            unset($config['metric']);
        }

        if (array_key_exists('cloud', $config)) {
            $this->_usedProperties['cloud'] = true;
            $this->cloud = $config['cloud'];
            unset($config['cloud']);
        }

        if (array_key_exists('region', $config)) {
            $this->_usedProperties['region'] = true;
            $this->region = $config['region'];
            unset($config['region']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['dimension'])) {
            $output['dimension'] = $this->dimension;
        }
        if (isset($this->_usedProperties['metric'])) {
            $output['metric'] = $this->metric;
        }
        if (isset($this->_usedProperties['cloud'])) {
            $output['cloud'] = $this->cloud;
        }
        if (isset($this->_usedProperties['region'])) {
            $output['region'] = $this->region;
        }

        return $output;
    }

}
