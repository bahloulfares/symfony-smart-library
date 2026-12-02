<?php

namespace Symfony\Config\Ai\Store\S3vectorsConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SetupOptionsConfig 
{
    private $dimension;
    private $distanceMetric;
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
     * @param ParamConfigurator|'cosine'|'euclidean' $value
     * @return $this
     */
    public function distanceMetric($value): static
    {
        $this->_usedProperties['distanceMetric'] = true;
        $this->distanceMetric = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('dimension', $config)) {
            $this->_usedProperties['dimension'] = true;
            $this->dimension = $config['dimension'];
            unset($config['dimension']);
        }

        if (array_key_exists('distance_metric', $config)) {
            $this->_usedProperties['distanceMetric'] = true;
            $this->distanceMetric = $config['distance_metric'];
            unset($config['distance_metric']);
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
        if (isset($this->_usedProperties['distanceMetric'])) {
            $output['distance_metric'] = $this->distanceMetric;
        }

        return $output;
    }

}
