<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Override;

class Project extends Model
{
    protected $fillable = [
        'name',
        'client_name',
        'description',
        'budget',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }
    public function workEntries(): HasMany
    {
        return $this->hasMany(WorkEntry::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function laborCost(): float
    {
        return $this->workEntries->sum(fn($entry) => $entry->cost());
    }

    public function expensesTotal(): float
    {
        return $this->expenses->sum('amount');
    }

    public function totalCost(): float
    {
        return $this->laborCost() + $this->expensesTotal();
    }

    public function remaining(): float
    {
        return $this->budget - $this->totalCost();
    }

    public function usedPercent(): ?float
    {
        if ($this->budget <= 0) {
            return null;
        }

        return $this->totalCost() / $this->budget * 100;
    }

    public function workerSummary()
{
    return $this->workEntries
        ->groupBy('worker_id')
        ->map(fn ($entries) => [
            'worker' => $entries->first()->worker,
            'hours' => $entries->sum('hours'),
            'cost' => $entries->sum(fn ($e) => $e->cost()),
        ])
        ->sortBy(fn ($row) => $row['worker']->name);
}
}
