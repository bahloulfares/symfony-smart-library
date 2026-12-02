<?php

namespace Symfony\Config\Ai\Store;

require_once __DIR__.\DIRECTORY_SEPARATOR.'RedisConfig'.\DIRECTORY_SEPARATOR.'SetupOptionsConfig.php';

use Symfony\Component\Config\Loader\ParamConfigurator;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;

/**
 * This class is automatically generated to help in creating a config.
 */
class RedisConfig 
{
    private $connectionParameters;
    private $client;
    private $indexName;
    private $keyPrefix;
    private $distance;
    private $setupOptions;
    private $_usedProperties = [];

    /**
     * see https://github.com/phpredis/phpredis?tab=readme-ov-file#example-1
     * @default null
     * @param ParamConfigurator|mixed $value
     *
     * @return $this
     */
    public function connectionParameters(mixed $value): static
    {
        $this->_usedProperties['connectionParameters'] = true;
        $this->connectionParameters = $value;

        return $this;
    }

    /**
     * a service id of a Redis client
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function client($value): static
    {
        $this->_usedProperties['client'] = true;
        $this->client = $value;

        return $this;
    }

    /**
     * @default null
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function indexName($value): static
    {
        $this->_usedProperties['indexName'] = true;
        $this->indexName = $value;

        return $this;
    }

    /**
     * @default 'vector:'
     * @param ParamConfigurator|mixed $value
     * @return $this
     */
    public function keyPrefix($value): static
    {
        $this->_usedProperties['keyPrefix'] = true;
        $this->keyPrefix = $value;

        return $this;
    }

    /**
     * Distance metric to use for vector similarity search
     * @default 'COSINE'
     * @param ParamConfigurator|'COSINE'|'L2'|'IP' $value
     * @return $this
     */
    public function distance($value): static
    {
        $this->_usedProperties['distance'] = true;
        $this->distance = $value;

        return $this;
    }

    public function setupOptions(array $value = []): \Symfony\Config\Ai\Store\RedisConfig\SetupOptionsConfig
    {
        if (null === $this->setupOptions) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\RedisConfig\SetupOptionsConfig($value);
        } elseif (0 < \func_num_args()) {
            throw new InvalidConfigurationException('The node created by "setupOptions()" has already been initialized. You cannot pass values the second time you call setupOptions().');
        }

        return $this->setupOptions;
    }

    public function __construct(array $config = [])
    {
        if (array_key_exists('connection_parameters', $config)) {
            $this->_usedProperties['connectionParameters'] = true;
            $this->connectionParameters = $config['connection_parameters'];
            unset($config['connection_parameters']);
        }

        if (array_key_exists('client', $config)) {
            $this->_usedProperties['client'] = true;
            $this->client = $config['client'];
            unset($config['client']);
        }

        if (array_key_exists('index_name', $config)) {
            $this->_usedProperties['indexName'] = true;
            $this->indexName = $config['index_name'];
            unset($config['index_name']);
        }

        if (array_key_exists('key_prefix', $config)) {
            $this->_usedProperties['keyPrefix'] = true;
            $this->keyPrefix = $config['key_prefix'];
            unset($config['key_prefix']);
        }

        if (array_key_exists('distance', $config)) {
            $this->_usedProperties['distance'] = true;
            $this->distance = $config['distance'];
            unset($config['distance']);
        }

        if (array_key_exists('setup_options', $config)) {
            $this->_usedProperties['setupOptions'] = true;
            $this->setupOptions = new \Symfony\Config\Ai\Store\RedisConfig\SetupOptionsConfig($config['setup_options']);
            unset($config['setup_options']);
        }

        if ($config) {
            throw new InvalidConfigurationException(sprintf('The following keys are not supported by "%s": ', __CLASS__).implode(', ', array_keys($config)));
        }
    }

    public function toArray(): array
    {
        $output = [];
        if (isset($this->_usedProperties['connectionParameters'])) {
            $output['connection_parameters'] = $this->connectionParameters;
        }
        if (isset($this->_usedProperties['client'])) {
            $output['client'] = $this->client;
        }
        if (isset($this->_usedProperties['indexName'])) {
            $output['index_name'] = $this->indexName;
        }
        if (isset($this->_usedProperties['keyPrefix'])) {
            $output['key_prefix'] = $this->keyPrefix;
        }
        if (isset($this->_usedProperties['distance'])) {
            $output['distance'] = $this->distance;
        }
        if (isset($this->_usedProperties['setupOptions'])) {
            $output['setup_options'] = $this->setupOptions->toArray();
        }

        return $output;
    }

}
