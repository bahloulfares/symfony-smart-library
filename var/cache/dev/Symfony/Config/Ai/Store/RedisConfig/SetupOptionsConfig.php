<?php

namespace Symfony\Config\Ai\Store\RedisConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SetupOptionsConfig 
{
    private $vectorSize;
    private $_usedProperties = [];

    /**
     * @default null
     * @param ParamConfigurator|int $value
     * @return $this
     */
    public function vectorSize($value): static
    {
        $this->_usedProperties['vectorSize'] = true;
        $this->vectorSize = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('vector_size', $config)) {
            $this->_usedProperties['vectorSize'] = true;
            $this->vectorSize = $config['vector_size'];
            unset($config['vector_size']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['vectorSize'])) {
            $output['vector_size'] = $this->vectorSize;
        }

        return $output;
    }

}
