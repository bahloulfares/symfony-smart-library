<?php

namespace Symfony\Config\Ai\Store\SurrealdbConfig;

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class SetupOptionsConfig 
{
    private $forceDatabaseCreation;
    private $_usedProperties = [];

    /**
     * Create the namespace and database as well, SurrealDB 3 no longer creates them on first use.
     * @default null
     * @param ParamConfigurator|bool $value
     * @return $this
     */
    public function forceDatabaseCreation($value): static
    {
        $this->_usedProperties['forceDatabaseCreation'] = true;
        $this->forceDatabaseCreation = $value;

        return $this;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('force_database_creation', $config)) {
            $this->_usedProperties['forceDatabaseCreation'] = true;
            $this->forceDatabaseCreation = $config['force_database_creation'];
            unset($config['force_database_creation']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['forceDatabaseCreation'])) {
            $output['force_database_creation'] = $this->forceDatabaseCreation;
        }

        return $output;
    }

}
