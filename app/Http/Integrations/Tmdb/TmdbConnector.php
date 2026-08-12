<?php

namespace App\Http\Integrations\Tmdb;

use Saloon\Http\Connector;

class TmdbConnector extends Connector
{
    public function resolveBaseUrl(): string
    {
        return config('services.tmdb.base_url');
    }

    protected function defaultHeaders(): array
    {
        return [
            'Authorization' => 'Bearer ' . config('services.tmdb.token'),
            'Accept'        => 'application/json',
        ];
    }

    public function defaultConfig(): array
    {
        return [
            'timeout' => 10,
            'retry'   => [
                'max_retries' => 2,
                'multiplier'  => 2,
            ],
        ];
    }

    /**
     * User content preferences (language, region, include_adult) arrive as query
     * params from the frontend and are forwarded to every TMDB request. Per-request
     * query values override these defaults.
     */
    protected function defaultQuery(): array
    {
        $request = request();
        $query = [];

        if ($request->filled('language')) {
            $query['language'] = $request->query('language');
        }

        if ($request->filled('region')) {
            $query['region'] = $request->query('region');
        }

        if ($request->has('include_adult')) {
            $query['include_adult'] = $request->boolean('include_adult') ? 'true' : 'false';
        }

        return $query;
    }
}
