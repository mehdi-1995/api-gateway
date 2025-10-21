<?php

namespace App\Services;

use App\Models\Service;
use Illuminate\Support\Collection;

class LoadBalancer
{
    const STRATEGY_ROUND_ROBIN = 'round_robin';
    const STRATEGY_LEAST_CONNECTIONS = 'least_connections';
    const STRATEGY_WEIGHTED = 'weighted';

    protected $strategy;

    public function __construct($strategy = self::STRATEGY_ROUND_ROBIN)
    {
        $this->strategy = $strategy;
    }

    public function selectInstance(Service $service): ?string
    {
        $instances = $service->getActiveInstances();

        if ($instances->isEmpty()) {
            return null;
        }

        return match ($this->strategy) {
            self::STRATEGY_LEAST_CONNECTIONS => $this->leastConnectionsStrategy($instances),
            self::STRATEGY_WEIGHTED => $this->weightedStrategy($instances),
            default => $this->roundRobinStrategy($service, $instances),
        };
    }

    protected function roundRobinStrategy(Service $service, Collection $instances): string
    {
        $lastIndex = cache()->get("service_{$service->id}_last_index", -1);
        $newIndex = ($lastIndex + 1) % $instances->count();

        cache()->put("service_{$service->id}_last_index", $newIndex, 60);

        return $instances[$newIndex]->url;
    }

    protected function leastConnectionsStrategy(Collection $instances): string
    {
        return $instances->sortBy('current_connections')->first()->url;
    }

    protected function weightedStrategy(Collection $instances): string
    {
        $totalWeight = $instances->sum('weight');
        $random = mt_rand(1, $totalWeight);
        $current = 0;

        foreach ($instances as $instance) {
            $current += $instance->weight;
            if ($random <= $current) {
                return $instance->url;
            }
        }

        return $instances->first()->url;
    }
}
