<?php

declare(strict_types=1);

namespace ServerSMTP;

final class Resources
{
    public function __construct(private readonly Client $client, private readonly string $prefix) {}

    public function list(array $query = []): Response
    {
        $qs = http_build_query(array_filter($query, static fn ($v) => $v !== null && $v !== ''));
        return $this->client->request('GET', $this->prefix . ($qs === '' ? '' : '?' . $qs));
    }

    public function get(string $id): Response
    {
        return $this->client->request('GET', $this->prefix . '/' . rawurlencode($id));
    }

    /** @param array<string, mixed> $body */
    public function create(array $body): Response
    {
        return $this->client->request('POST', $this->prefix, $body);
    }

    /** @param array<string, mixed> $body */
    public function update(string $id, array $body): Response
    {
        return $this->client->request('PATCH', $this->prefix . '/' . rawurlencode($id), $body);
    }

    public function delete(string $id): Response
    {
        return $this->client->request('DELETE', $this->prefix . '/' . rawurlencode($id));
    }

    /** @param array<string, mixed>|null $body */
    public function action(string $id, string $suffix, ?array $body = null): Response
    {
        return $this->client->request('POST', $this->prefix . '/' . rawurlencode($id) . '/' . ltrim($suffix, '/'), $body ?? []);
    }
}
