<?php

namespace Tests\Feature;

use App\Filament\Resources\Materials\Pages\ListMaterials;
use App\Models\Material;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class MaterialPreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_modal_uses_private_preview_and_students_cannot_fetch_it(): void
    {
        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('local');
        Storage::disk('local')->put('materials/example.pdf', '%PDF-1.7 demo');
        $manager = User::factory()->create(['status' => 'active']);
        $manager->assignRole('manager');
        $material = new Material;
        $material->forceFill(['name' => 'Private PDF', 'path' => 'materials/example.pdf', 'kind' => 'pdf', 'mime_type' => 'application/pdf', 'size_bytes' => 13, 'created_by' => $manager->id])->saveQuietly();
        $this->actingAs($manager);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $page = Livewire::test(ListMaterials::class)->mountTableAction('preview', $material);
        $this->assertStringContainsString('academy-pdf-preview', $page->instance()->getMountedAction()->getModalContent()->render());
        $this->get('/api/v1/materials/'.$material->id.'/preview')->assertOk();
        $student = User::factory()->create(['status' => 'active']);
        $student->assignRole('student');
        $this->actingAs($student)->get('/api/v1/materials/'.$material->id.'/preview')->assertForbidden();
    }
}
