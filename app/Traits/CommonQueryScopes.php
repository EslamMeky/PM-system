<?php
namespace App\Traits;

trait CommonQueryScopes {
    public function scopeFilterByStatus($q, $status) {
        return $status ? $q->where('status', $status) : $q;
    }

    public function scopeSearchByTitle($q, $term) {
        return $term ? $q->where('title', 'like', "%{$term}%") : $q;
    }
}
