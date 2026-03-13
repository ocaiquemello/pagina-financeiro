<?php

namespace Tests\Feature;

use App\Domain\Wallet\Services\WalletService;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    public function testUserCanDepositMoney()
    {
        $user = User::factory()->create(['balance' => 0]);
        $this->actingAs($user);

        $response = $this->postJson('/api/wallet/deposit', [
            'amount' => 100.00,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('new_balance', '100.00');

        $this->assertEquals('100.00', $user->fresh()->balance);
    }

    public function testUserCanTransferMoney()
    {
        $sender = User::factory()->create(['balance' => 100]);
        $receiver = User::factory()->create(['balance' => 0]);
        $this->actingAs($sender);

        $response = $this->postJson('/api/wallet/transfer', [
            'receiver_email' => $receiver->email,
            'amount' => 40.00,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('new_balance', '60.00');

        $this->assertEquals('60.00', $sender->fresh()->balance);
        $this->assertEquals('40.00', $receiver->fresh()->balance);
    }

    public function testUserCannotTransferWithInsufficientFunds()
    {
        $sender = User::factory()->create(['balance' => 30]);
        $receiver = User::factory()->create(['balance' => 0]);
        $this->actingAs($sender);

        $response = $this->postJson('/api/wallet/transfer', [
            'receiver_email' => $receiver->email,
            'amount' => 50.00,
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('error', 'Insufficient funds.');

        $this->assertEquals('30.00', $sender->fresh()->balance);
    }

    public function testUserCanReverseATransfer()
    {
        $sender = User::factory()->create(['balance' => 100]);
        $receiver = User::factory()->create(['balance' => 0]);
        $this->actingAs($sender);

        // Make transfer through service to ensure consistent state
        $walletService = app(WalletService::class);
        $transaction = $walletService->transfer($sender->id, $receiver->id, 50.00);

        $this->assertEquals('50.00', $sender->fresh()->balance);
        $this->assertEquals('50.00', $receiver->fresh()->balance);

        $response = $this->postJson("/api/wallet/reverse/{$transaction->id}");

        $response->assertStatus(200);
        $this->assertEquals('100.00', $sender->fresh()->balance);
        $this->assertEquals('0.00', $receiver->fresh()->balance);
        $this->assertEquals('reversed', $transaction->fresh()->status);
    }

    public function testDepositClearsDebt()
    {
        $user = User::factory()->create(['balance' => -20]);
        $this->actingAs($user);

        $response = $this->postJson('/api/wallet/deposit', [
            'amount' => 50.00,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('new_balance', '30.00');

        $this->assertEquals('30.00', $user->fresh()->balance);
    }
}
