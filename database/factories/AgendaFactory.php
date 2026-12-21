<?php

namespace Database\Factories;

use App\Models\Agenda;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Agenda>
 */
class AgendaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'nama_kegiatan' => fake()->sentence(4),
            'jenis_kegiatan' => fake()->randomElement(array_keys(Agenda::JENIS_KEGIATAN)),
            'tanggal' => fake()->dateTimeBetween('now', '+3 months')->format('Y-m-d'),
            'waktu' => fake()->randomElement(['08:00 - 10:00 WIB', '09:00 - 12:00 WIB', '13:00 - 15:00 WIB']),
            'lokasi' => fake()->address(),
            'deskripsi' => fake()->optional()->paragraph(),
            'status' => 'menunggu',
        ];
    }

    /** Status: Menunggu persetujuan. */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'menunggu',
        ]);
    }

    /** Status: Diterima / disetujui. */
    public function accepted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'diterima',
            'otorisator_id' => User::factory(['role' => 'otorisator']),
            'otorisator_action_at' => now(),
        ]);
    }

    /** Status: Ditolak oleh otorisator. */
    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'ditolak',
            'otorisator_id' => User::factory(['role' => 'otorisator']),
            'alasan_penolakan' => fake()->sentence(),
            'otorisator_action_at' => now(),
        ]);
    }

    /** Status: Dibatalkan oleh User. */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'dibatalkan',
            'alasan_pembatalan' => fake()->optional()->sentence(),
            'cancelled_at' => now(),
        ]);
    }

    /** Status: Selesai dengan hasil lengkap. */
    public function completed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'selesai',
            'otorisator_id' => User::factory(['role' => 'otorisator']),
            'otorisator_action_at' => now()->subDays(3),
            'anggaran' => fake()->numberBetween(100000, 5000000),
            'keterangan_hasil' => fake()->paragraph(),
            'dokumentasi_files' => [],
            'completed_at' => now(),
        ]);
    }
}
