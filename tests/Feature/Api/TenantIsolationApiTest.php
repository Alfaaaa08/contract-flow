<?php

use App\Models\Client;
use App\Models\Contract;
use App\Models\ContractType;
use App\Models\Tenant;
use Tymon\JWTAuth\Facades\JWTAuth;

/**
 * Creates a client, a contract type and some contracts for the given tenant.
 */
function seedTenantContracts(Tenant $tenant, int $count, string $prefix): array {
    tenancy()->initialize($tenant);

    $client = Client::factory()->create(['name' => "{$prefix} Client", 'tenant_id' => $tenant->id]);
    $type   = ContractType::factory()->create(['tenant_id' => $tenant->id]);

    $contracts = Contract::factory()->count($count)->sequence(
        fn ($sequence) => ['name' => "{$prefix} contract {$sequence->index}"]
    )->create([
        'client_id'        => $client->id,
        'contract_type_id' => $type->id,
        'tenant_id'        => $tenant->id,
    ]);

    return ['client' => $client, 'type' => $type, 'contracts' => $contracts];
}

function validContractPayload(int $clientId, int $typeId): array {
    return [
        'name'             => 'New contract',
        'client_id'        => $clientId,
        'contract_type_id' => $typeId,
        'value'            => 1000,
        'start_date'       => now()->addDay()->toDateString(),
        'end_date'         => now()->addYear()->toDateString(),
    ];
}

beforeEach(function () {
    $this->tenantA = createTenant('tenant-a');
    $this->tenantB = createTenant('tenant-b');

    $this->dataA = seedTenantContracts($this->tenantA, 2, 'A');
    $this->dataB = seedTenantContracts($this->tenantB, 3, 'B');

    $this->userA = createUserWithToken($this->tenantA, 'a@tenant-a.test');
});

it('lists only the contracts of the authenticated user tenant', function () {
    $response = $this->getJson('/api/v1/contracts', $this->userA['headers'])->assertOk();

    expect($response->json('meta.total'))->toBe(2);
    expect(collect($response->json('data'))->pluck('name')->every(fn ($name) => str_starts_with($name, 'A ')))->toBeTrue();
});

it('shows a contract of the same tenant', function () {
    $contract = $this->dataA['contracts']->first();

    $this->getJson("/api/v1/contracts/{$contract->id}", $this->userA['headers'])
        ->assertOk()
        ->assertJsonPath('data.id', $contract->id);
});

it('returns 404 when reading, updating or deleting another tenant contract', function () {
    $foreign = $this->dataB['contracts']->first();
    $payload = validContractPayload($this->dataA['client']->id, $this->dataA['type']->id);

    $this->getJson("/api/v1/contracts/{$foreign->id}", $this->userA['headers'])->assertNotFound();
    $this->putJson("/api/v1/contracts/{$foreign->id}", $payload, $this->userA['headers'])->assertNotFound();
    $this->deleteJson("/api/v1/contracts/{$foreign->id}", [], $this->userA['headers'])->assertNotFound();

    $stored = Contract::withoutGlobalScope('tenant')->find($foreign->id);
    expect($stored)->not->toBeNull();
    expect($stored->name)->toBe($foreign->name);
});

it('creates a contract inside the authenticated user tenant', function () {
    $payload = validContractPayload($this->dataA['client']->id, $this->dataA['type']->id);

    $this->postJson('/api/v1/contracts', $payload, $this->userA['headers'])->assertCreated();

    $created = Contract::withoutGlobalScope('tenant')->where('name', 'New contract')->first();
    expect($created->tenant_id)->toBe('tenant-a');
});

it('rejects a contract that points to another tenant client or type', function () {
    $foreignClient = validContractPayload($this->dataB['client']->id, $this->dataA['type']->id);
    $foreignType   = validContractPayload($this->dataA['client']->id, $this->dataB['type']->id);

    $this->postJson('/api/v1/contracts', $foreignClient, $this->userA['headers'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('client_id');

    $this->postJson('/api/v1/contracts', $foreignType, $this->userA['headers'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('contract_type_id');
});

it('does not bulk delete another tenant contracts', function () {
    $foreignIds = $this->dataB['contracts']->pluck('id')->all();

    $this->deleteJson('/api/v1/contracts/bulk', ['ids' => $foreignIds], $this->userA['headers'])
        ->assertUnprocessable();

    expect(Contract::withoutGlobalScope('tenant')->whereIn('id', $foreignIds)->count())->toBe(3);
});

it('only counts the authenticated user tenant in stats', function () {
    $this->getJson('/api/v1/contracts/stats', $this->userA['headers'])
        ->assertOk()
        ->assertJsonPath('total', 2);
});

it('rejects a token issued for a different tenant than the user', function () {
    $token = JWTAuth::claims(['tenant_id' => 'tenant-b'])->fromUser($this->userA['user']);

    $this->getJson('/api/v1/contracts', [
        'Authorization' => "Bearer {$token}",
        'Accept'        => 'application/json',
    ])->assertForbidden();
});

it('answers 401, not 404, to requests without a token', function () {
    $contract = $this->dataA['contracts']->first();

    $this->getJson("/api/v1/contracts/{$contract->id}")->assertUnauthorized();
});

it('returns no rows when no tenant is initialized', function () {
    tenancy()->end();

    expect(Contract::count())->toBe(0);
    expect(Client::count())->toBe(0);
    expect(ContractType::count())->toBe(0);
    expect(Contract::withoutGlobalScope('tenant')->count())->toBe(5);
});
